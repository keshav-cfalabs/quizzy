<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted, computed } from 'vue';
import axios from 'axios';
import { useNotifications } from '../../composables/useNotifications';

const props = defineProps({
    quizId: [String, Number],
});

const quiz = ref(null);
const currentQuestion = ref(0);
const timeLeft = ref(0);
const timer = ref(null);
const attemptId = ref(null);
const guestId = ref(null);
const showRegistration = ref(true);
const answers = ref({});
const startTime = ref(null);

const registrationForm = useForm({
    name: '',
    email: '',
});

const { showError, showSuccess, handleFormError } = useNotifications();

const timeFormatted = computed(() => {
    const minutes = Math.floor(timeLeft.value / 60);
    const seconds = timeLeft.value % 60;
    return `${minutes}:${seconds.toString().padStart(2, '0')}`;
});

const loadQuiz = async () => {
    try {
        const response = await axios.get(`/api/quiz/${props.quizId}`);
        quiz.value = response.data;
        
        // Check if user already has a session
        const statusResponse = await axios.get(`/api/quiz/${props.quizId}/status`);
        if (statusResponse.data.status === 'completed') {
            window.location.href = statusResponse.data.result_url;
        } else if (statusResponse.data.status === 'in_progress') {
            showRegistration.value = false;
            attemptId.value = statusResponse.data.attempt_id;
            startTime.value = statusResponse.data.started_at;
            startTimer();
        }
    } catch (error) {
        showError('Failed to load quiz. Please refresh the page and try again.');
    }
};

const startQuiz = async () => {
    try {
        const response = await axios.post(`/api/quiz/${props.quizId}/start`, {
            name: registrationForm.name,
            email: registrationForm.email,
        });
        
        if (response.data.completed) {
            window.location.href = response.data.result_url;
            return;
        }
        
        attemptId.value = response.data.attempt_id;
        guestId.value = response.data.guest_session_id;
        startTime.value = response.data.started_at;
        showRegistration.value = false;
        startTimer();
    } catch (error) {
        if (error.response?.data?.errors) {
            registrationForm.setError(error.response.data.errors);
        } else {
            handleFormError(error);
        }
    }
};

const startTimer = () => {
    if (quiz.value?.duration && startTime.value) {
        const calculateTimeLeft = () => {
            const now = new Date();
            const start = new Date(startTime.value);
            const elapsed = Math.floor((now - start) / 1000);
            const totalTime = quiz.value.duration * 60;
            return Math.max(0, totalTime - elapsed);
        };
        
        timeLeft.value = calculateTimeLeft();
        
        if (timeLeft.value <= 0) {
            submitQuiz();
            return;
        }
        
        timer.value = setInterval(() => {
            timeLeft.value = calculateTimeLeft();
            if (timeLeft.value <= 0) {
                submitQuiz();
            }
        }, 1000);
    }
};

const saveAnswer = async (questionId, optionId = null, answerText = null) => {
    try {
        await axios.post(`/api/quiz/${props.quizId}/answer`, {
            attempt_id: attemptId.value,
            question_id: questionId,
            option_id: optionId,
            answer_text: answerText,
        });
        
        answers.value[questionId] = { optionId, answerText };
    } catch (error) {
        showError('Failed to save answer. Please try again.');
    }
};

const nextQuestion = () => {
    if (currentQuestion.value < quiz.value.questions.length - 1) {
        currentQuestion.value++;
    }
};

const prevQuestion = () => {
    if (currentQuestion.value > 0) {
        currentQuestion.value--;
    }
};

const submitQuiz = async () => {
    try {
        const response = await axios.post(`/api/quiz/${props.quizId}/submit`, {
            attempt_id: attemptId.value,
        });
        
        window.location.href = response.data.result_url;
    } catch (error) {
        showError('Failed to submit quiz. Please try again.');
    }
};

onMounted(() => {
    loadQuiz();
});

onUnmounted(() => {
    if (timer.value) {
        clearInterval(timer.value);
    }
});
</script>

<template>
    <Head :title="quiz ? `Quiz: ${quiz.title}` : 'Quiz'" />

    <div class="min-vh-100 bg-light">
        <div class="container py-4">
            <!-- Registration Form -->
            <div v-if="showRegistration" class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white text-center">
                            <h3 class="mb-0">{{ quiz?.title || 'Quiz' }}</h3>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-4">{{ quiz?.description }}</p>
                            
                            <form @submit.prevent="startQuiz">
                                <div class="mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input v-model="registrationForm.name" type="text" :class="['form-control', { 'is-invalid': registrationForm.errors.name }]" required>
                                    <div v-if="registrationForm.errors.name" class="invalid-feedback d-block">{{ registrationForm.errors.name }}</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Email (must be @cfalabs.com)</label>
                                    <input v-model="registrationForm.email" type="email" :class="['form-control', { 'is-invalid': registrationForm.errors.email }]" required>
                                    <div v-if="registrationForm.errors.email" class="invalid-feedback d-block">{{ registrationForm.errors.email }}</div>
                                </div>
                                
                                <div v-if="quiz" class="alert alert-info">
                                    <strong>Quiz Info:</strong><br>
                                    Questions: {{ quiz.questions?.length || 0 }}<br>
                                    Duration: {{ quiz.duration ? `${quiz.duration} minutes` : 'Unlimited' }}
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100" :disabled="registrationForm.processing">
                                    <span v-if="registrationForm.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    Start Quiz
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quiz Interface -->
            <div v-else-if="quiz" class="row">
                <div class="col-12">
                    <!-- Timer -->
                    <div v-if="quiz.duration" class="alert alert-warning text-center mb-3">
                        <h5 class="mb-0">
                            <i class="fas fa-clock me-2"></i>Time Remaining: {{ timeFormatted }}
                        </h5>
                    </div>

                    <!-- Question Card -->
                    <div class="card shadow">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Question {{ currentQuestion + 1 }} of {{ quiz.questions.length }}</h5>
                            <div class="progress" style="width: 200px;">
                                <div class="progress-bar" :style="`width: ${((currentQuestion + 1) / quiz.questions.length) * 100}%`"></div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div v-if="quiz.questions[currentQuestion]" class="question">
                                <h6 class="mb-4">{{ quiz.questions[currentQuestion].question_text }}</h6>
                                
                                <!-- Multiple Choice / True False -->
                                <div v-if="quiz.questions[currentQuestion].type === 'multiple_choice' || quiz.questions[currentQuestion].type === 'true_false'" class="options">
                                    <div v-for="option in quiz.questions[currentQuestion].options" :key="option.id" class="form-check mb-2">
                                        <input 
                                            :id="`option_${option.id}`"
                                            :checked="answers[quiz.questions[currentQuestion].id]?.optionId === option.id"
                                            @change="saveAnswer(quiz.questions[currentQuestion].id, option.id)"
                                            type="radio" 
                                            :name="`question_${quiz.questions[currentQuestion].id}`"
                                            class="form-check-input"
                                        >
                                        <label :for="`option_${option.id}`" class="form-check-label">
                                            {{ option.option_text }}
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Descriptive -->
                                <div v-else-if="quiz.questions[currentQuestion].type === 'descriptive'" class="descriptive">
                                    <textarea 
                                        :value="answers[quiz.questions[currentQuestion].id]?.answerText || ''"
                                        @input="saveAnswer(quiz.questions[currentQuestion].id, null, $event.target.value)"
                                        class="form-control" 
                                        rows="5" 
                                        placeholder="Write your answer here..."
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <button @click="prevQuestion" :disabled="currentQuestion === 0" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Previous
                            </button>
                            
                            <div>
                                <button v-if="currentQuestion < quiz.questions.length - 1" @click="nextQuestion" class="btn btn-primary me-2">
                                    Next<i class="fas fa-arrow-right ms-2"></i>
                                </button>
                                <button v-else @click="submitQuiz" class="btn btn-success">
                                    <i class="fas fa-check me-2"></i>Submit Quiz
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>