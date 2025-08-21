<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useNotifications } from '../../../composables/useNotifications';

const props = defineProps({
    quiz: Object,
    attempt: Object,
});

const { showSuccess, showError } = useNotifications();
const markingAnswer = ref(null);
const markingScores = ref({});

const markAnswer = async (answerId, marks) => {
    markingAnswer.value = answerId;
    
    try {
        await axios.post(`/quizzes/${props.quiz.id}/attempts/${props.attempt.id}/mark`, {
            answer_id: answerId,
            awarded_marks: marks
        });
        
        showSuccess('Answer marked successfully!');
        router.reload();
    } catch (error) {
        showError('Failed to mark answer. Please try again.');
    } finally {
        markingAnswer.value = null;
    }
};

const getScoreColor = (percentage) => {
    if (percentage >= 80) return 'text-success';
    if (percentage >= 60) return 'text-warning';
    return 'text-danger';
};
</script>

<template>
    <Head :title="`Attempt Details - ${quiz.title}`" />

    <div class="min-vh-100" style="background: #f8fafc;">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm border-bottom">
            <div class="container-fluid px-4">
                <Link href="/dashboard" class="navbar-brand d-flex align-items-center">
                    <img src="/quizzy_logo.png" alt="Quizzy" height="32" class="me-2 bg-white rounded p-1">
                    <span class="text-primary fw-bold fs-5">Question-wise Analysis</span>
                </Link>
                <div class="navbar-nav ms-auto d-flex flex-row gap-2">
                    <Link href="/" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-globe me-1"></i>View Site
                    </Link>
                    <button @click="router.post('/logout')" class="btn btn-primary btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </button>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="container-fluid px-4 py-4">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1 text-dark">{{ quiz.title }} - Analysis</h1>
                    <p class="text-muted mb-0">{{ attempt.guest?.name }} ({{ attempt.guest?.email }})</p>
                </div>
                <Link :href="`/quizzes/${quiz.id}`" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Quiz
                </Link>
            </div>

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h4 :class="getScoreColor((attempt.score / attempt.total_marks) * 100)">
                                {{ attempt.score }}/{{ attempt.total_marks }}
                            </h4>
                            <small class="text-muted">Total Score</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h4 :class="getScoreColor((attempt.score / attempt.total_marks) * 100)">
                                {{ Math.round((attempt.score / attempt.total_marks) * 100) }}%
                            </h4>
                            <small class="text-muted">Percentage</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h4 class="text-success">{{ attempt.correct_answers }}/{{ attempt.total_questions }}</h4>
                            <small class="text-muted">Correct Answers</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h4 class="text-info">{{ attempt.attempted_questions }}/{{ attempt.total_questions }}</h4>
                            <small class="text-muted">Attempted</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Question-wise Analysis -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0">Question-wise Analysis</h5>
                </div>
                <div class="card-body p-0">
                    <div v-for="(answer, index) in attempt.answers" :key="answer.id" class="border-bottom">
                        <div class="p-4">
                            <!-- Question Header -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="badge bg-primary me-2">Q{{ index + 1 }}</span>
                                        <span class="badge bg-light text-dark me-2">{{ answer.question.type.replace('_', ' ') }}</span>
                                        <span class="badge bg-success">{{ answer.question.marks || 1 }} marks</span>
                                    </div>
                                    <h6 class="mb-0">{{ answer.question.question_text }}</h6>
                                </div>
                                <div class="text-end">
                                    <span v-if="answer.question.type === 'descriptive'" 
                                          :class="['badge fs-6', answer.awarded_marks > 0 ? 'bg-success' : 'bg-secondary']">
                                        {{ answer.awarded_marks || 0 }}/{{ answer.question.marks }} marks
                                    </span>
                                    <span v-else 
                                          :class="['badge fs-6', answer.is_correct ? 'bg-success' : 'bg-danger']">
                                        {{ answer.is_correct ? 'Correct' : 'Incorrect' }}
                                    </span>
                                </div>
                            </div>

                            <!-- MCQ/True-False Analysis -->
                            <div v-if="answer.question.type === 'multiple_choice' || answer.question.type === 'true_false'">
                                <div class="row g-2">
                                    <div v-for="option in answer.question.options" :key="option.id" class="col-md-6">
                                        <div :class="[
                                            'p-3 rounded border',
                                            option.is_correct ? 'bg-success-subtle border-success' : 
                                            answer.option_id === option.id && !option.is_correct ? 'bg-danger-subtle border-danger' :
                                            'bg-light border-light'
                                        ]">
                                            <div class="d-flex align-items-center">
                                                <i v-if="answer.option_id === option.id" class="fas fa-check-circle me-2 text-primary"></i>
                                                <i v-if="option.is_correct" class="fas fa-star me-2 text-warning"></i>
                                                <span :class="[
                                                    option.is_correct ? 'text-success fw-semibold' : 
                                                    answer.option_id === option.id && !option.is_correct ? 'text-danger' : 
                                                    'text-muted'
                                                ]">
                                                    {{ option.option_text }}
                                                </span>
                                            </div>
                                            <div class="mt-1">
                                                <small v-if="option.is_correct" class="text-success">
                                                    <i class="fas fa-check me-1"></i>Correct Answer
                                                </small>
                                                <small v-else-if="answer.option_id === option.id" class="text-primary">
                                                    <i class="fas fa-user me-1"></i>User's Answer
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Descriptive Analysis -->
                            <div v-else-if="answer.question.type === 'descriptive'">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="card bg-light">
                                            <div class="card-header bg-transparent">
                                                <h6 class="mb-0">User's Answer:</h6>
                                            </div>
                                            <div class="card-body">
                                                <p class="mb-0">{{ answer.answer_text || 'No answer provided' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border-primary">
                                            <div class="card-header bg-primary text-white">
                                                <h6 class="mb-0">Manual Marking</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Award Marks (Max: {{ answer.question.marks }})</label>
                                                    <div class="input-group">
                                                        <input 
                                                            v-model="markingScores[answer.id]"
                                                            type="number" 
                                                            class="form-control" 
                                                            :min="0" 
                                                            :max="answer.question.marks"
                                                            :placeholder="answer.awarded_marks || 0"
                                                        >
                                                        <button 
                                                            @click="markAnswer(answer.id, markingScores[answer.id] || 0)"
                                                            :disabled="markingAnswer === answer.id"
                                                            class="btn btn-success"
                                                        >
                                                            <span v-if="markingAnswer === answer.id" class="spinner-border spinner-border-sm me-1"></span>
                                                            Save
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="text-center">
                                                    <small class="text-muted">Current: {{ answer.awarded_marks || 0 }} marks</small>
                                                </div>
                                            </div>
                                        </div>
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

<style scoped>
.badge.fs-6 {
    font-size: 0.875rem !important;
}
</style>