<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import AppLayout from '../../Components/Layout/AppLayout.vue';

const quizzes = ref([]);
const loading = ref(true);

const fetchQuizzes = async () => {
    try {
        const response = await fetch('/api/quizzes');
        quizzes.value = await response.json();
    } catch (error) {
        console.error('Error fetching quizzes:', error);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchQuizzes();
});
</script>

<template>
    <Head title="Available Quizzes" />
    
    <AppLayout>
        <div class="container py-4">
            <div class="text-center mb-4">
                <h1 class="h2 fw-bold">Available Quizzes</h1>
                <p class="text-muted">Test your knowledge with our interactive quizzes</p>
            </div>
            
            <!-- Loading -->
            <div v-if="loading" class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Loading quizzes...</p>
            </div>

            <!-- Quiz Cards -->
            <div v-else-if="quizzes.length" class="row g-4">
                <div v-for="quiz in quizzes" :key="quiz.id" class="col-md-6 col-lg-4">
                    <div class="card h-100 quiz-card">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-primary">{{ quiz.title }}</h5>
                            <p class="card-text flex-grow-1">{{ quiz.description || 'Test your knowledge with this interactive quiz' }}</p>
                            <div class="quiz-meta mb-3">
                                <div class="d-flex justify-content-between text-muted small">
                                    <span><i class="fas fa-question-circle me-1"></i>{{ quiz.questions_count || 0 }} questions</span>
                                    <span><i class="fas fa-clock me-1"></i>{{ quiz.duration ? `${quiz.duration} min` : 'No limit' }}</span>
                                </div>
                            </div>
                            <Link :href="`/quiz/${quiz.id}`" class="btn btn-primary">
                                <i class="fas fa-play me-2"></i>Start Quiz
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- No Quizzes -->
            <div v-else class="text-center py-4">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <h4 class="text-muted mb-2">No Quizzes Available</h4>
                <p class="text-muted mb-3">Check back later for new quizzes!</p>
                <Link href="/" class="btn btn-primary">Back to Home</Link>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.quiz-card {
    transition: all 0.3s ease;
    border: none;
}

.quiz-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.quiz-meta {
    border-top: 1px solid #e9ecef;
    padding-top: 1rem;
}
</style>