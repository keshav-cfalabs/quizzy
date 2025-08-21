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
        'Are you sure you want to delete this question? This action cannot be undone.',
        'Yes, delete it!',
        'Cancel'
    );
    
    if (result.isConfirmed) {
        router.delete(`/admin/quizzes/${question.quiz_id}/questions/${question.id}`);
    }
};

const getTypeLabel = (type) => {
    const types = {
        'multiple_choice': 'Multiple Choice',
        'true_false': 'True/False',
        'descriptive': 'Descriptive'
    };
    return types[type] || type;
};
</script>

<template>
    <Head :title="`Questions - ${quiz.title}`" />

    <div class="min-vh-100 bg-light">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <Link href="/admin/dashboard" class="navbar-brand">Admin Panel</Link>
                <div class="navbar-nav ms-auto">
                    <button @click="router.post('/logout')" class="btn btn-outline-light">
                        Logout
                    </button>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="container mt-4">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="card-title mb-0">Questions</h2>
                                <small class="text-muted">{{ quiz.title }}</small>
                            </div>
                            <div>
                                <button @click="goBack" class="btn btn-outline-secondary me-2">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Quiz
                                </button>
                                <Link v-if="!quiz.is_active" :href="`/admin/quizzes/${quiz.id}/questions/create`" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Add Question
                                </Link>
                                <span v-else class="badge bg-warning">
                                    <i class="fas fa-lock me-1"></i>Quiz Active - Questions Locked
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div v-if="questions.length">
                                <div v-for="question in questions" :key="question.id" class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="card-title">{{ question.question_text }}</h6>
                                                <div class="mb-2">
                                                    <span class="badge bg-info me-2">{{ getTypeLabel(question.type) }}</span>
                                                    <span class="badge bg-success">{{ question.marks }} marks</span>
                                                </div>
                                                <div v-if="question.options.length" class="mt-2">
                                                    <small class="text-muted">Options:</small>
                                                    <ul class="list-unstyled ms-3">
                                                        <li v-for="option in question.options" :key="option.id" class="mb-1">
                                                            <i :class="option.is_correct ? 'fas fa-check text-success' : 'fas fa-times text-muted'" class="me-2"></i>
                                                            {{ option.option_text }}
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div v-if="!quiz.is_active" class="btn-group btn-group-sm">
                                                <Link :href="`/admin/quizzes/${quiz.id}/questions/${question.id}/edit`" class="btn btn-outline-secondary">
                                                    <i class="fas fa-edit"></i>
                                                </Link>
                                                <button @click="deleteQuestion(question)" class="btn btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                            <div v-else class="text-muted">
                                                <i class="fas fa-lock"></i> Locked
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-center py-4">
                                <p class="text-muted">No questions added yet.</p>
                                <Link v-if="!quiz.is_active" :href="`/admin/quizzes/${quiz.id}/questions/create`" class="btn btn-primary">
                                    Add Your First Question
                                </Link>
                                <div v-else class="alert alert-warning">
                                    <i class="fas fa-lock me-2"></i>
                                    Quiz is active. Questions cannot be added or modified.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>