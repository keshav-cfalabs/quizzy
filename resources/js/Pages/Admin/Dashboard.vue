<script setup>
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    analytics: Object,
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="min-vh-100" style="background: #f8fafc;">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm border-bottom">
            <div class="container-fluid px-4">
                <Link href="/dashboard" class="navbar-brand d-flex align-items-center">
                    <img src="/quizzy_logo.png" alt="Quizzy" height="32" class="me-2 bg-white rounded p-1">
                    <span class="text-primary fw-bold fs-5">Dashboard</span>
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
                    <h1 class="h3 mb-1 text-dark">Welcome back!</h1>
                    <p class="text-muted mb-0">Here's what's happening with your quizzes today.</p>
                </div>
                <Link href="/quizzes/create" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Create Quiz
                </Link>
            </div>
            
            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stat-icon bg-primary">
                                        <i class="fas fa-clipboard-list"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="stat-number">{{ analytics?.total_quizzes || 0 }}</div>
                                    <div class="stat-label">Total Quizzes</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stat-icon bg-success">
                                        <i class="fas fa-play-circle"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="stat-number">{{ analytics?.active_quizzes || 0 }}</div>
                                    <div class="stat-label">Active Quizzes</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stat-icon bg-info">
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="stat-number">{{ analytics?.total_participants || 0 }}</div>
                                    <div class="stat-label">Total Participants</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="stat-icon bg-warning">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="stat-number">{{ analytics?.total_attempts || 0 }}</div>
                                    <div class="stat-label">Total Attempts</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Quizzes -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-dark">Your Quizzes</h5>
                        <Link href="/quizzes" class="btn btn-outline-primary btn-sm">
                            View All
                        </Link>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div v-if="analytics?.quiz_stats?.length" class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 fw-semibold">Quiz</th>
                                    <th class="border-0 fw-semibold">Questions</th>
                                    <th class="border-0 fw-semibold">Attempts</th>
                                    <th class="border-0 fw-semibold">Status</th>
                                    <th class="border-0 fw-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="quiz in analytics.quiz_stats" :key="quiz.id">
                                    <td class="py-3">
                                        <div>
                                            <div class="fw-semibold text-dark">{{ quiz.title }}</div>
                                            <div class="text-muted small">{{ quiz.description || 'No description' }}</div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark">{{ quiz.questions_count || 0 }}</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark">{{ quiz.total_attempts || 0 }}</span>
                                    </td>
                                    <td class="py-3">
                                        <span :class="quiz.is_active ? 'badge bg-success-subtle text-success' : 'badge bg-secondary-subtle text-secondary'">
                                            {{ quiz.is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <div class="btn-group btn-group-sm">
                                            <Link :href="`/quizzes/${quiz.id}`" class="btn btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </Link>
                                            <Link :href="`/quizzes/${quiz.id}/edit`" class="btn btn-outline-secondary">
                                                <i class="fas fa-edit"></i>
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div v-else class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted mb-2">No quizzes yet</h6>
                            <p class="text-muted mb-3">Create your first quiz to get started!</p>
                            <Link href="/quizzes/create" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Create Your First Quiz
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
}

.stat-number {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
    line-height: 1;
}

.stat-label {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 500;
}

.card {
    transition: all 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.empty-state {
    padding: 2rem;
}

.table th {
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
}
</style>