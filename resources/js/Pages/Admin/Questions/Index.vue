<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { useNotifications } from '../../../composables/useNotifications';
import { useNavigation } from '../../../composables/useNavigation';

defineProps({
    quiz: Object,
    questions: Array,
});

const { showConfirm } = useNotifications();
const { goBack } = useNavigation();

const deleteQuestion = async (question) => {
    const result = await showConfirm(
        'Delete Question',
        `Are you sure you want to delete this question? This action cannot be undone.`,
        'Yes, delete it!',
        'Cancel'
    );
    
    if (result.isConfirmed) {
        router.delete(`/quizzes/${question.quiz_id}/questions/${question.id}`);
    }
};
</script>

<template>
    <Head :title="`Questions - ${quiz.title}`" />

    <div class="min-vh-100" style="background: #f8fafc;">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm border-bottom">
            <div class="container-fluid px-4">
                <Link href="/dashboard" class="navbar-brand d-flex align-items-center">
                    <img src="/quizzy_logo.png" alt="Quizzy" height="32" class="me-2 bg-white rounded p-1">
                    <span class="text-primary fw-bold fs-5">Quiz Questions</span>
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
                    <h1 class="h3 mb-1 text-dark">{{ quiz.title }} - Questions</h1>
                    <p class="text-muted mb-0">Manage questions for this quiz</p>
                </div>
                <div class="d-flex gap-2">
                    <button @click="goBack" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </button>
                    <Link :href="`/quizzes/${quiz.id}/questions/create`" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Question
                    </Link>
                </div>
            </div>
            
            <!-- Questions List -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div v-if="questions.length" class="list-group list-group-flush">
                        <div v-for="(question, index) in questions" :key="question.id" class="list-group-item border-0 py-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="badge bg-primary me-2">Q{{ index + 1 }}</span>
                                        <span class="badge bg-light text-dark me-2">{{ question.type.replace('_', ' ') }}</span>
                                        <span class="badge bg-success">{{ question.marks || 1 }} marks</span>
                                    </div>
                                    <h6 class="mb-2 text-dark">{{ question.question_text }}</h6>
                                    
                                    <!-- Options for MCQ/True-False -->
                                    <div v-if="question.options && question.options.length" class="mt-2">
                                        <div class="row g-2">
                                            <div v-for="option in question.options" :key="option.id" class="col-md-6">
                                                <div :class="['p-2 rounded border', option.is_correct ? 'bg-success-subtle border-success' : 'bg-light']">
                                                    <small :class="option.is_correct ? 'text-success fw-semibold' : 'text-muted'">
                                                        <i v-if="option.is_correct" class="fas fa-check me-1"></i>
                                                        {{ option.option_text }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="btn-group btn-group-sm ms-3">
                                    <Link :href="`/quizzes/${quiz.id}/questions/${question.id}/edit`" class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </Link>
                                    <button @click="deleteQuestion(question)" class="btn btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted mb-2">No questions yet</h6>
                            <p class="text-muted mb-3">Add your first question to get started!</p>
                            <Link :href="`/quizzes/${quiz.id}/questions/create`" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add Your First Question
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.empty-state {
    padding: 2rem;
}

.list-group-item:hover {
    background-color: #f8f9fa;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
}
</style>