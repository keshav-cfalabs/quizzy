<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

const props = defineProps({
    quizId: String,
    guestId: String,
});

const result = ref(null);
const loading = ref(true);
const error = ref(null);

const fetchResult = async () => {
    try {
        const response = await fetch(`/api/quiz/${props.quizId}/result/${props.guestId}`);
        
        if (!response.ok) {
            throw new Error('Result not found');
        }
        
        result.value = await response.json();
    } catch (err) {
        console.error('Error fetching result:', err);
        error.value = 'Failed to load quiz results. Please check your URL.';
    } finally {
        loading.value = false;
    }
};

const getGrade = (percentage) => {
    if (percentage >= 90) return { grade: 'A+', class: 'text-success' };
    if (percentage >= 80) return { grade: 'A', class: 'text-success' };
    if (percentage >= 70) return { grade: 'B', class: 'text-primary' };
    if (percentage >= 60) return { grade: 'C', class: 'text-warning' };
    if (percentage >= 50) return { grade: 'D', class: 'text-orange' };
    return { grade: 'F', class: 'text-danger' };
};

onMounted(() => {
    fetchResult();
});
</script>

<template>
    <Head title="Quiz Results" />

    <div class="min-vh-100 bg-light">
        <!-- Loading -->
        <div v-if="loading" class="d-flex justify-content-center align-items-center min-vh-100">
            <div class="text-center">
                <div class="spinner-border mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p>Loading your results...</p>
            </div>
        </div>

        <!-- Error -->
        <div v-else-if="error" class="d-flex justify-content-center align-items-center min-vh-100">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fas fa-exclamation-triangle fa-4x text-warning"></i>
                </div>
                <h3 class="text-danger">{{ error }}</h3>
                <Link href="/quizzes" class="btn btn-primary mt-3">
                    Back to Quizzes
                </Link>
            </div>
        </div>

        <!-- Results -->
        <div v-else-if="result" class="container mt-4">
            <!-- Header -->
            <div class="text-center mb-4">
                <h1 class="display-4 mb-3">Quiz Completed!</h1>
                <h2 class="text-primary">{{ result.quiz.title }}</h2>
            </div>

            <!-- Results Summary -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Score Card -->
                    <div class="card shadow-lg mb-4">
                        <div class="card-body text-center p-5">
                            <div class="mb-4">
                                <div 
                                    class="display-1 fw-bold mb-2"
                                    :class="getGrade(result.result.percentage).class"
                                >
                                    {{ result.result.percentage }}%
                                </div>
                                <div 
                                    class="h2"
                                    :class="getGrade(result.result.percentage).class"
                                >
                                    Grade: {{ getGrade(result.result.percentage).grade }}
                                </div>
                            </div>
                            
                            <div class="row text-center">
                                <div class="col-6 col-md-3">
                                    <div class="border-end">
                                        <div class="h3 text-primary mb-0">{{ result.result.score }}</div>
                                        <small class="text-muted">Score</small>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="border-end">
                                        <div class="h3 text-success mb-0">{{ result.result.correct_answers }}</div>
                                        <small class="text-muted">Correct</small>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="border-end">
                                        <div class="h3 text-warning mb-0">{{ result.result.attempted_questions }}</div>
                                        <small class="text-muted">Attempted</small>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div>
                                        <div class="h3 text-info mb-0">{{ result.result.total_questions }}</div>
                                        <small class="text-muted">Total</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Results -->
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i>Detailed Results
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Quiz:</strong> {{ result.quiz.title }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Completed:</strong> {{ new Date(result.result.completed_at).toLocaleString() }}
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <strong>Total Marks:</strong> {{ result.result.total_marks }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Marks Obtained:</strong> {{ result.result.score }}
                                </div>
                            </div>

                            <!-- Question-wise Results -->
                            <div v-if="result.answers && result.answers.length">
                                <h6 class="mb-3">Question-wise Results</h6>
                                <div class="accordion" id="answersAccordion">
                                    <div 
                                        v-for="(answer, index) in result.answers" 
                                        :key="answer.id"
                                        class="accordion-item"
                                    >
                                        <h2 class="accordion-header">
                                            <button 
                                                class="accordion-button collapsed d-flex justify-content-between align-items-center" 
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                :data-bs-target="`#answer${answer.id}`"
                                            >
                                                <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                                    <span>{{ index + 1 }}. {{ answer.question.question_text.substring(0, 80) }}{{ answer.question.question_text.length > 80 ? '...' : '' }}</span>
                                                    <span 
                                                        :class="answer.is_correct ? 'badge bg-success' : 'badge bg-danger'"
                                                    >
                                                        {{ answer.is_correct ? 'Correct' : 'Incorrect' }}
                                                    </span>
                                                </div>
                                            </button>
                                        </h2>
                                        <div 
                                            :id="`answer${answer.id}`" 
                                            class="accordion-collapse collapse"
                                            data-bs-parent="#answersAccordion"
                                        >
                                            <div class="accordion-body">
                                                <div class="mb-3">
                                                    <strong>Question:</strong>
                                                    <p class="mb-2">{{ answer.question.question_text }}</p>
                                                </div>
                                                
                                                <div v-if="answer.option" class="mb-3">
                                                    <strong>Your Answer:</strong>
                                                    <p 
                                                        class="mb-0 p-2 rounded"
                                                        :class="answer.is_correct ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis'"
                                                    >
                                                        {{ answer.option.option_text }}
                                                    </p>
                                                </div>

                                                <div v-if="answer.answer_text" class="mb-3">
                                                    <strong>Your Answer:</strong>
                                                    <p class="mb-0 p-2 bg-light rounded">{{ answer.answer_text }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="text-center mt-4 mb-5">
                        <Link href="/quizzes" class="btn btn-primary btn-lg me-3">
                            <i class="fas fa-list me-2"></i>Take Another Quiz
                        </Link>
                        <button @click="window.print()" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-print me-2"></i>Print Results
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-dark text-white text-center py-3">
            <div class="container">
                <p class="mb-0">&copy; 2024 Quiz App. Built with Laravel & Vue.js</p>
            </div>
        </footer>
    </div>
</template>