<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { useNotifications } from '../../../composables/useNotifications';

defineProps({
    quizzes: Object,
});

const { showConfirm } = useNotifications();

const deleteQuiz = async (quiz) => {
    const result = await showConfirm(
        'Delete Quiz',
        `Are you sure you want to delete "${quiz.title}"? This action cannot be undone.`,
        'Yes, delete it!',
        'Cancel'
    );
    
    if (result.isConfirmed) {
        router.delete(`/admin/quizzes/${quiz.id}`);
    }
};
</script>

<template>
    <Head title="Manage Quizzes" />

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
                            <h2 class="card-title mb-0">Manage Quizzes</h2>
                            <Link href="/admin/quizzes/create" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Create Quiz
                            </Link>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive" v-if="quizzes.data.length">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Questions</th>
                                            <th>Attempts</th>
                                            <th>Duration</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="quiz in quizzes.data" :key="quiz.id">
                                            <td>
                                                <Link :href="`/admin/quizzes/${quiz.id}`" class="fw-bold text-decoration-none">
                                                    {{ quiz.title }}
                                                </Link>
                                            </td>
                                            <td>{{ quiz.questions_count || 0 }}</td>
                                            <td>{{ quiz.attempts_count || 0 }}</td>
                                            <td>{{ quiz.duration ? `${quiz.duration} min` : 'No limit' }}</td>
                                            <td>
                                                <span :class="quiz.is_active ? 'badge bg-success' : 'badge bg-secondary'">
                                                    {{ quiz.is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <Link :href="`/admin/quizzes/${quiz.id}`" class="btn btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </Link>
                                                    <Link :href="`/admin/quizzes/${quiz.id}/edit`" class="btn btn-outline-secondary">
                                                        <i class="fas fa-edit"></i>
                                                    </Link>
                                                    <button @click="deleteQuiz(quiz)" class="btn btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else class="text-center py-4">
                                <p class="text-muted">No quizzes created yet.</p>
                                <Link href="/admin/quizzes/create" class="btn btn-primary">
                                    Create Your First Quiz
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>