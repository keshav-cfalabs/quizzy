<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted, computed, onUnmounted } from 'vue';

const props = defineProps({
    quizId: String,
});

const quiz = ref(null);
const attempt = ref(null);
const currentQuestionIndex = ref(0);
const answers = ref({});
const loading = ref(true);
const submitting = ref(false);
const timeRemaining = ref(0);
const timer = ref(null);

const currentQuestion = computed(() => {
    if (!quiz.value || !quiz.value.questions) return null;
    return quiz.value.questions[currentQuestionIndex.value];
});

const progress = computed(() => {
    if (!quiz.value) return 0;
    return ((currentQuestionIndex.value + 1) / quiz.value.questions.length) * 100;
});

const formatTime = (seconds) => {
    const minutes = Math.floor(seconds / 60);
    const remainingSeconds = seconds % 60;
    return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
};

const startTimer = () => {
    if (!quiz.value.duration) return;
    
    timeRemaining.value = quiz.value.duration * 60;
    timer.value = setInterval(() => {
        timeRemaining.value--;
        if (timeRemaining.value <= 0) {
            submitQuiz();
        }
    }, 1000);
};

const initQuiz = async () => {
    try {
        // Fetch quiz details
        const quizResponse = await fetch(`/api/quiz/${props.quizId}`);
        if (!quizResponse.ok) throw new Error('Quiz not found');
        quiz.value = await quizResponse.json();

        // Start quiz attempt
        const attemptResponse = await fetch(`/api/quiz/${props.quizId}/start`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }
        });
        
        if (!attemptResponse.ok) throw new Error('Failed to start quiz');
        attempt.value = await attemptResponse.json();
        
        startTimer();
    } catch (error) {
        console.error('Error initializing quiz:', error);
        alert('Failed to load quiz. Please try again.');
    } finally {
        loading.value = false;
    }
};

const saveAnswer = async (questionId, optionId, answerText = null) => {
    if (!attempt.value) return;

    try {
        await fetch(`/api/quiz/${props.quizId}/answer`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            },
            body: JSON.stringify({
                attempt_id: attempt.value.attempt_id,
                question_id: questionId,
                option_id: optionId,
                answer_text: answerText
            })
        });
    } catch (error) {
        console.error('Error saving answer:', error);
    }
};

const selectOption = async (optionId) => {
    answers.value[currentQuestion.value.id] = optionId;
    await saveAnswer(currentQuestion.value.id, optionId);
};

const nextQuestion = () => {
    if (currentQuestionIndex.value < quiz.value.questions.length - 1) {
        currentQuestionIndex.value++;
    }
};

const previousQuestion = () => {
    if (currentQuestionIndex.value > 0) {
        currentQuestionIndex.value--;
    }
};

const goToQuestion = (index) => {
    currentQuestionIndex.value = index;
};

const submitQuiz = async () => {
    if (submitting.value) return;
    
    submitting.value = true;
    
    try {
        const response = await fetch(`/api/quiz/${props.quizId}/submit`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            },
            body: JSON.stringify({
                attempt_id: attempt.value.attempt_id
            })
        });
        
        if (!response.ok) throw new Error('Failed to submit quiz');
        
        const result = await response.json();
        window.location.href = result.result_url;
    } catch (error) {
        console.error('Error submitting quiz:', error);
        alert('Failed to submit quiz. Please try again.');
    } finally {
        submitting.value = false;
    }
};

onMounted(() => {
    initQuiz();
});

onUnmounted(() => {
    if (timer.value) {
        clearInterval(timer.value);
    }
});
</script>

<template>
    <Head :title="quiz ? `Taking: ${quiz.title}` : 'Loading Quiz...'" />

    <div class="min-vh-100 bg-light">
        <!-- Loading -->
        <div v-if="loading" class="d-flex justify-content-center align-items-center min-vh-100">
            <div class="text-center">
                <div class="spinner-border mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p>Loading quiz...</p>
            </div>
        </div>

        <!-- Quiz Interface -->
        <div v-else-if="quiz" class="container-fluid">
            <!-- Header -->
            <div class="bg-primary text-white py-3 sticky-top">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h5 class="mb-0">{{ quiz.title }}</h5>
                        </div>
                        <div class="col-md-4">
                            <div class="progress">
                                <div class="progress-bar" :style="`width: ${progress}%`"></div>
                            </div>
                            <small class="d-block text-center mt-1">
                                Question {{ currentQuestionIndex + 1 }} of {{ quiz.questions.length }}
                            </small>
                        </div>
                        <div class="col-md-4 text-end">
                            <div v-if="timeRemaining > 0" class="d-inline-flex align-items-center">
                                <i class="fas fa-clock me-2"></i>
                                <span class="fw-bold">{{ formatTime(timeRemaining) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Question Content -->
            <div class="container mt-4">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card shadow">
                            <div class="card-body p-4">
                                <div v-if="currentQuestion">
                                    <h4 class="mb-4">{{ currentQuestion.question_text }}</h4>
                                    
                                    <!-- Multiple Choice -->
                                    <div v-if="currentQuestion.type === 'multiple_choice'" class="mb-4">
                                        <div 
                                            v-for="option in currentQuestion.options" 
                                            :key="option.id"
                                            class="form-check mb-3"
                                        >
                                            <input
                                                :id="`option_${option.id}`"
                                                type="radio"
                                                :name="`question_${currentQuestion.id}`"
                                                :value="option.id"
                                                :checked="answers[currentQuestion.id] === option.id"
                                                @change="selectOption(option.id)"
                                                class="form-check-input"
                                            />
                                            <label :for="`option_${option.id}`" class="form-check-label">
                                                {{ option.option_text }}
                                            </label>
                                        </div>
                                    </div>

                                    <!-- True/False -->
                                    <div v-else-if="currentQuestion.type === 'true_false'" class="mb-4">
                                        <div class="form-check mb-3">
                                            <input
                                                id="true_option"
                                                type="radio"
                                                :name="`question_${currentQuestion.id}`"
                                                :value="currentQuestion.options[0]?.id"
                                                :checked="answers[currentQuestion.id] === currentQuestion.options[0]?.id"
                                                @change="selectOption(currentQuestion.options[0]?.id)"
                                                class="form-check-input"
                                            />
                                            <label for="true_option" class="form-check-label">True</label>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input
                                                id="false_option"
                                                type="radio"
                                                :name="`question_${currentQuestion.id}`"
                                                :value="currentQuestion.options[1]?.id"
                                                :checked="answers[currentQuestion.id] === currentQuestion.options[1]?.id"
                                                @change="selectOption(currentQuestion.options[1]?.id)"
                                                class="form-check-input"
                                            />
                                            <label for="false_option" class="form-check-label">False</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Navigation -->
                            <div class="card-footer bg-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <button 
                                        @click="previousQuestion"
                                        :disabled="currentQuestionIndex === 0"
                                        class="btn btn-outline-secondary"
                                    >
                                        <i class="fas fa-arrow-left me-2"></i>Previous
                                    </button>
                                    
                                    <div class="btn-group">
                                        <button 
                                            v-for="(question, index) in quiz.questions"
                                            :key="question.id"
                                            @click="goToQuestion(index)"
                                            :class="[
                                                'btn btn-sm',
                                                index === currentQuestionIndex ? 'btn-primary' : 
                                                answers[question.id] ? 'btn-success' : 'btn-outline-secondary'
                                            ]"
                                        >
                                            {{ index + 1 }}
                                        </button>
                                    </div>
                                    
                                    <div>
                                        <button 
                                            v-if="currentQuestionIndex < quiz.questions.length - 1"
                                            @click="nextQuestion"
                                            class="btn btn-primary"
                                        >
                                            Next<i class="fas fa-arrow-right ms-2"></i>
                                        </button>
                                        <button 
                                            v-else
                                            @click="submitQuiz"
                                            :disabled="submitting"
                                            class="btn btn-success"
                                        >
                                            <span v-if="submitting" class="spinner-border spinner-border-sm me-2"></span>
                                            Submit Quiz
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>