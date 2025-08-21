<script setup>
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    analytics: Object,
});

const getScoreColor = (percentage) => {
    if (percentage >= 80) return 'text-success';
    if (percentage >= 60) return 'text-warning';
    return 'text-danger';
};
</script>

<template>
    <Head title="Admin Dashboard" />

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
            <!-- Overview Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                            <h3>{{ analytics.total_quizzes }}</h3>
                            <p class="mb-0">Total Quizzes</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-play-circle fa-2x mb-2"></i>
                            <h3>{{ analytics.active_quizzes }}</h3>
                            <p class="mb-0">Active Quizzes</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <h3>{{ analytics.total_participants }}</h3>
                            <p class="mb-0">Total Participants</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-chart-line fa-2x mb-2"></i>
                            <h3>{{ analytics.average_score }}</h3>
                            <p class="mb-0">Average Score</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attempts Overview -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Quiz Attempts</h5>
                        </div>
                        <div class="card-body text-center">
                            <div class="row">
                                <div class="col-6">
                                    <h4 class="text-primary">{{ analytics.total_attempts }}</h4>
                                    <small>Total Attempts</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-success">{{ analytics.completed_attempts }}</h4>
                                    <small>Completed</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <Link href="/admin/quizzes/create" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Create New Quiz
                                </Link>
                                <Link href="/admin/quizzes" class="btn btn-outline-primary">
                                    <i class="fas fa-list me-2"></i>Manage Quizzes
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Attempts -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Quiz Attempts</h5>
                        </div>
                        <div class="card-body">
                            <div v-if="analytics.recent_attempts.length" class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Participant</th>
                                            <th>Quiz</th>
                                            <th>Score</th>
                                            <th>Percentage</th>
                                            <th>Completed At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="attempt in analytics.recent_attempts" :key="attempt.id">
                                            <td>
                                                <strong>{{ attempt.participant_name }}</strong><br>
                                                <small class="text-muted">{{ attempt.participant_email }}</small>
                                            </td>
                                            <td>{{ attempt.quiz_title }}</td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    {{ attempt.score }}/{{ attempt.total_marks }}
                                                </span>
                                            </td>
                                            <td>
                                                <span :class="getScoreColor(attempt.percentage)" class="fw-bold">
                                                    {{ attempt.percentage }}%
                                                </span>
                                            </td>
                                            <td>{{ new Date(attempt.completed_at).toLocaleString() }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else class="text-center py-4">
                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No quiz attempts yet</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quiz Performance -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Quiz Performance Overview</h5>
                        </div>
                        <div class="card-body">
                            <div v-if="analytics.quiz_stats.length" class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Quiz Title</th>
                                            <th>Status</th>
                                            <th>Total Attempts</th>
                                            <th>Completed</th>
                                            <th>Average Performance</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="quiz in analytics.quiz_stats" :key="quiz.id">
                                            <td>
                                                <Link :href="`/admin/quizzes/${quiz.id}`" class="text-decoration-none fw-bold">
                                                    {{ quiz.title }}
                                                </Link>
                                            </td>
                                            <td>
                                                <span :class="quiz.is_active ? 'badge bg-success' : 'badge bg-secondary'">
                                                    {{ quiz.is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>{{ quiz.total_attempts }}</td>
                                            <td>{{ quiz.completed_attempts }}</td>
                                            <td>
                                                <span v-if="quiz.completed_attempts > 0" :class="getScoreColor(quiz.average_percentage)" class="fw-bold">
                                                    {{ quiz.average_percentage }}%
                                                </span>
                                                <span v-else class="text-muted">No data</span>
                                            </td>
                                            <td>
                                                <Link :href="`/admin/quizzes/${quiz.id}`" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </Link>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else class="text-center py-4">
                                <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No quizzes created yet</p>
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