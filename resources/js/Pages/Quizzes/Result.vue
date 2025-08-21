<script setup>
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const props = defineProps({
    quizId: [String, Number],
    guestId: String,
});

const result = ref(null);
const loading = ref(true);

const loadResult = async () => {
    try {
        const response = await axios.get(`/api/quiz/${props.quizId}/result/${props.guestId}`);
        result.value = response.data;
    } catch (error) {
        console.error('Error loading result:', error);
    } finally {
        loading.value = false;
    }
};

const getScoreColor = (percentage) => {
    if (percentage >= 80) return 'text-success';
    if (percentage >= 60) return 'text-warning';
    return 'text-danger';
};

onMounted(() => {
    loadResult();
});
</script>

<template>

    <Head :title="result ? `Results: ${result.quiz.title}` : 'Quiz Results'" />

    <div class="min-vh-100 bg-light">
        <div class="container py-4">
            <div v-if="loading" class="text-center">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            <div v-else-if="result" class="row justify-content-center">
                <div class="col-md-8">
                    <!-- Result Header -->
                    <div class="card shadow mb-4">
                        <div class="card-header bg-primary text-white text-center">
                            <h3 class="mb-0">Quiz Completed!</h3>
                        </div>
                        <div class="card-body text-center">
                            <h4>{{ result.quiz.title }}</h4>
                            <p class="text-muted">{{ result.guest?.name }} ({{ result.guest?.email }})</p>

                            <!-- Score Display -->
                            <div class="row mt-4">
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h5 class="card-title">Score</h5>
                                            <h3 :class="getScoreColor(result.result.percentage)">
                                                {{ result.result.score }}/{{ result.result.total_marks }}
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h5 class="card-title">Percentage</h5>
                                            <h3 :class="getScoreColor(result.result.percentage)">
                                                {{ result.result.percentage }}%
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h5 class="card-title">Correct</h5>
                                            <h3 class="text-success">
                                                {{ result.result.correct_answers }}/{{ result.result.total_questions }}
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h5 class="card-title">Attempted</h5>
                                            <h3 class="text-info">
                                                {{ result.result.attempted_questions }}/{{ result.result.total_questions
                                                }}
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Thank You Message -->
                    <div class="card shadow">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5>Thank you for completing the quiz!</h5>
                            <p class="text-muted">Your responses have been recorded successfully.</p>
                        </div>
                    </div>

                    <!-- Completion Info -->
                    <div class="text-center mt-4">
                        <p class="text-muted">
                            Completed on {{ new Date(result.result.completed_at).toLocaleString() }}
                        </p>
                    </div>
                </div>
            </div>

            <div v-else class="text-center">
                <div class="alert alert-danger">
                    <h4>Results Not Found</h4>
                    <p>The quiz results could not be loaded. Please contact the administrator.</p>
                </div>
            </div>
        </div>
    </div>
</template>