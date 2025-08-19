<script setup>
import { Head, Link, router } from '@inertiajs/vue3';

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <Head title="Admin Dashboard" />

    <div class="min-vh-100 bg-light">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="#">Admin Panel</a>
                <div class="navbar-nav ms-auto">
                    <button @click="logout" class="btn btn-outline-light">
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
                        <div class="card-header bg-white">
                            <h2 class="card-title mb-0">Dashboard</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <Link href="/admin/quizzes" class="text-decoration-none">
                                        <div class="card border-primary mb-3 h-100">
                                            <div class="card-header bg-primary text-white">
                                                <i class="fas fa-question-circle me-2"></i>Quizzes
                                            </div>
                                            <div class="card-body">
                                                <h4 class="card-title">Manage</h4>
                                                <p class="card-text">Create and manage quizzes</p>
                                            </div>
                                        </div>
                                    </Link>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-success mb-3">
                                        <div class="card-header bg-success text-white">
                                            <i class="fas fa-chart-line me-2"></i>Analytics
                                        </div>
                                        <div class="card-body">
                                            <h4 class="card-title">0</h4>
                                            <p class="card-text">Total Quiz Attempts</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-info mb-3">
                                        <div class="card-header bg-info text-white">
                                            <i class="fas fa-users me-2"></i>Users
                                        </div>
                                        <div class="card-body">
                                            <h4 class="card-title">1</h4>
                                            <p class="card-text">Total Admin Users</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="alert alert-success" role="alert">
                                        <h4 class="alert-heading">Welcome Admin!</h4>
                                        <p>You have successfully logged into the admin panel. All admin routes are now protected and require authentication.</p>
                                        <hr>
                                        <p class="mb-0">Use the navigation above to manage your application.</p>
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