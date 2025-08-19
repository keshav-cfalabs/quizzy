<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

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

    <div class="min-vh-100 bg-light">
        <!-- Header -->
        <header class="bg-primary text-white py-4">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h1 class="display-4">Quiz App</h1>
                        <p class="lead">Test your knowledge with our interactive quizzes</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <div class="container mt-4">
            <div class="row">
                <div class="col-12">
                    <h2 class="mb-4">Available Quizzes</h2>
                    
                    <!-- Loading -->
                    <div v-if="loading" class="text-center py-4">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <!-- Quiz Cards -->
                    <div v-else-if="quizzes.length" class="row">
                        <div v-for="quiz in quizzes" :key="quiz.id" class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">{{ quiz.title }}</h5>
                                    <p class="card-text flex-grow-1">{{ quiz.description || 'No description available' }}</p>
                                    
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <small class="text-muted">
                                                <i class="fas fa-question-circle me-1"></i>
                                                {{ quiz.questions_count }} questions
                                            </small>
                                            <small class="text-muted" v-if="quiz.duration">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ quiz.duration }} min
                                            </small>
                                        </div>
                                        
                                        <Link :href="`/quiz/${quiz.id}`" class="btn btn-primary w-100">
                                            Start Quiz
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- No Quizzes -->
                    <div v-else class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-question-circle fa-4x text-muted"></i>
                        </div>
                        <h3 class="text-muted">No quizzes available</h3>
                        <p class="text-muted">Check back later for new quizzes!</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-dark text-white text-center py-3 mt-5">
            <div class="container">
                <p class="mb-0">&copy; 2024 Quiz App. Built with Laravel & Vue.js</p>
            </div>
        </footer>
    </div>
</template>