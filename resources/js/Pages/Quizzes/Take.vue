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

const { showError, showSuccess, handleFormError, showConfirm } = useNotifications();

const timeFormatted = computed(() => {
    const minutes = Math.floor(timeLeft.value / 60);
    const seconds = timeLeft.value % 60;
    return `${minutes}:${seconds.toString().padStart(2, '0')}`;
});

const answeredQuestions = computed(() => {
    return Object.keys(answers.value).length;
});

const loadQuiz = async () => {
    try {
        const response = await axios.get(`/api/quiz/${props.quizId}`);
        quiz.value = response.data;
        
        const statusResponse = await axios.get(`/api/quiz/${props.quizId}/status`);
        if (statusResponse.data.status === 'completed') {
            window.location.href = statusResponse.data.result_url;
        } else if (statusResponse.data.status === 'in_progress') {
            showRegistration.value = false;
            attemptId.value = statusResponse.data.attempt_id;
            startTime.value = statusResponse.data.started_at;
            startTimer();
            enableAntiCheat();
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
        enableAntiCheat();
    } catch (error) {
        if (error.response?.data?.errors) {
            registrationForm.setError(error.response.data.errors);
        } else {
            handleFormError(error);
        }
    }
};

const enableAntiCheat = () => {
    // Disable right click
    document.addEventListener('contextmenu', preventRightClick);
    
    // Disable keyboard shortcuts
    document.addEventListener('keydown', preventKeyboardShortcuts);
    
    // Disable text selection
    document.addEventListener('selectstart', preventSelection);
    
    // Disable drag
    document.addEventListener('dragstart', preventDrag);
    
    // Prevent browser/tab close
    window.addEventListener('beforeunload', handleBeforeUnload);
};

const preventRightClick = (e) => {
    e.preventDefault();
    showError('Right click is disabled during the quiz!');
};

const preventKeyboardShortcuts = (e) => {
    // Disable Ctrl+C, Ctrl+V, Ctrl+X, Ctrl+A, Ctrl+S
    if (e.ctrlKey && ['c', 'v', 'x', 'a', 's'].includes(e.key.toLowerCase())) {
        e.preventDefault();
        showError('Copy/Paste operations are disabled during the quiz!');
    }
    // Disable F12, Ctrl+Shift+I, Ctrl+U
    if (e.key === 'F12' || (e.ctrlKey && e.shiftKey && e.key === 'I') || (e.ctrlKey && e.key === 'u')) {
        e.preventDefault();
        showError('Developer tools are disabled during the quiz!');
    }
};

const preventSelection = (e) => {
    e.preventDefault();
};

const preventDrag = (e) => {
    e.preventDefault();
};

const handleBeforeUnload = (e) => {
    e.preventDefault();
    e.returnValue = 'Your quiz will be automatically submitted if you leave this page. Are you sure?';
    
    // Auto-submit quiz after a short delay
    setTimeout(() => {
        if (attemptId.value) {
            axios.post(`/api/quiz/${props.quizId}/submit`, {
                attempt_id: attemptId.value,
            }).then(response => {
                window.location.href = response.data.result_url;
            }).catch(() => {
                // Silent fail - quiz will be marked as incomplete
            });
        }
    }, 100);
    
    return 'Your quiz will be automatically submitted if you leave this page. Are you sure?';
};

const disableAntiCheat = () => {
    document.removeEventListener('contextmenu', preventRightClick);
    document.removeEventListener('keydown', preventKeyboardShortcuts);
    document.removeEventListener('selectstart', preventSelection);
    document.removeEventListener('dragstart', preventDrag);
    window.removeEventListener('beforeunload', handleBeforeUnload);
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

const goToQuestion = (index) => {
    currentQuestion.value = index;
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
    const unanswered = quiz.value.questions.length - answeredQuestions.value;
    
    if (unanswered > 0) {
        const result = await showConfirm(
            'Submit Quiz',
            `You have ${unanswered} unanswered questions. Are you sure you want to submit?`,
            'Yes, Submit',
            'Continue Quiz'
        );
        
        if (!result.isConfirmed) {
            return;
        }
    } else {
        const result = await showConfirm(
            'Submit Quiz',
            'Are you sure you want to submit your quiz? You cannot change your answers after submission.',
            'Submit Quiz',
            'Review Answers'
        );
        
        if (!result.isConfirmed) {
            return;
        }
    }
    
    try {
        const response = await axios.post(`/api/quiz/${props.quizId}/submit`, {
            attempt_id: attemptId.value,
        });
        
        disableAntiCheat();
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
    disableAntiCheat();
});
</script>

<template>
    <Head :title="quiz ? `Quiz: ${quiz.title}` : 'Quiz'" />

    <div class="min-vh-100 quiz-container" style="background: #f8fafc;">
        <div class="container-fluid py-4">
            <!-- Registration Form -->
            <div v-if="showRegistration" class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h3 class="mb-0">{{ quiz?.title || 'Quiz' }}</h3>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted mb-4">{{ quiz?.description }}</p>
                            
                            <form @submit.prevent="startQuiz">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <input v-model="registrationForm.name" type="text" :class="['form-control', { 'is-invalid': registrationForm.errors.name }]">
                                    <div v-if="registrationForm.errors.name" class="invalid-feedback d-block">{{ registrationForm.errors.name }}</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input v-model="registrationForm.email" type="email" :class="['form-control', { 'is-invalid': registrationForm.errors.email }]">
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
                <!-- Question Navigation Sidebar -->
                <div class="col-lg-3 mb-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                        <div class="card-header bg-white border-bottom">
                            <h6 class="mb-0 fw-semibold">Question Navigation</h6>
                        </div>
                        <div class="card-body p-3">
                            <div class="row g-2">
                                <div v-for="(question, index) in quiz.questions" :key="question.id" class="col-4">
                                    <button 
                                        @click="goToQuestion(index)"
                                        :class="[
                                            'btn btn-sm w-100',
                                            currentQuestion === index ? 'btn-primary' : 
                                            answers[question.id] ? 'btn-success' : 'btn-outline-secondary'
                                        ]"
                                    >
                                        {{ index + 1 }}
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mt-3 pt-3 border-top">
                                <div class="d-flex justify-content-between text-sm">
                                    <span class="text-muted">Answered:</span>
                                    <span class="fw-semibold">{{ answeredQuestions }}/{{ quiz.questions.length }}</span>
                                </div>
                                <div class="progress mt-2" style="height: 6px;">
                                    <div class="progress-bar bg-success" :style="`width: ${(answeredQuestions / quiz.questions.length) * 100}%`"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Quiz Area -->
                <div class="col-lg-9">
                    <!-- Timer -->
                    <div v-if="quiz.duration" class="alert alert-warning text-center mb-3">
                        <h5 class="mb-0">
                            <i class="fas fa-clock me-2"></i>Time Remaining: {{ timeFormatted }}
                        </h5>
                    </div>

                    <!-- Question Card -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                            <h5 class="mb-0">Question {{ currentQuestion + 1 }} of {{ quiz.questions.length }}</h5>
                            <span :class="['badge', answers[quiz.questions[currentQuestion]?.id] ? 'bg-success' : 'bg-secondary']">
                                {{ answers[quiz.questions[currentQuestion]?.id] ? 'Answered' : 'Not Answered' }}
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <div v-if="quiz.questions[currentQuestion]" class="question">
                                <h6 class="mb-4 fs-5">{{ quiz.questions[currentQuestion].question_text }}</h6>
                                
                                <!-- Multiple Choice / True False -->
                                <div v-if="quiz.questions[currentQuestion].type === 'multiple_choice' || quiz.questions[currentQuestion].type === 'true_false'" class="options">
                                    <div v-for="option in quiz.questions[currentQuestion].options" :key="option.id" 
                                         @click="saveAnswer(quiz.questions[currentQuestion].id, option.id)"
                                         class="form-check mb-3 p-3 border rounded option-row">
                                        <input 
                                            :id="`option_${option.id}`"
                                            :checked="answers[quiz.questions[currentQuestion].id]?.optionId === option.id"
                                            type="radio" 
                                            :name="`question_${quiz.questions[currentQuestion].id}`"
                                            class="form-check-input"
                                        >
                                        <label :for="`option_${option.id}`" class="form-check-label fs-6">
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
                                        rows="6" 
                                        placeholder="Write your answer here..."
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white d-flex justify-content-between py-3">
                            <button @click="prevQuestion" :disabled="currentQuestion === 0" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Previous
                            </button>
                            
                            <div class="d-flex gap-2">
                                <button v-if="currentQuestion < quiz.questions.length - 1" @click="nextQuestion" class="btn btn-primary">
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

<style scoped>
.quiz-container {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

.option-row {
    cursor: pointer;
    transition: all 0.2s ease;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

.option-row:hover {
    background-color: #f8f9fa;
    border-color: var(--bs-primary) !important;
}

.form-check-input:checked + .form-check-label {
    font-weight: 600;
}

.btn-sm {
    font-size: 0.875rem;
}

.text-sm {
    font-size: 0.875rem;
}

.question h6 {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}
</style>