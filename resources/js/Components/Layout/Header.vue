<template>
    <header class="header-main">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <Link href="/" class="navbar-brand d-flex align-items-center">
                    <img src="/quizzy_logo.png" alt="Quizzy" height="40" class="me-2 bg-white rounded p-1">
                    <span class="brand-text">Quizzy</span>
                </Link>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <Link href="/" class="nav-link">Home</Link>
                        </li>
                        <li class="nav-item">
                            <Link href="/quizzes" class="nav-link">Quizzes</Link>
                        </li>
                        <li class="nav-item">
                            <Link href="/about" class="nav-link">About</Link>
                        </li>
                        <li class="nav-item">
                            <Link href="/contact" class="nav-link">Contact</Link>
                        </li>
                    </ul>
                    
                    <div class="navbar-nav" v-if="!$page.props.auth.user">
                        <Link href="/login" class="btn btn-outline-primary me-2">Login</Link>
                        <Link href="/register" class="btn btn-primary">Sign Up</Link>
                    </div>
                    
                    <div class="navbar-nav" v-else>
                        <Link href="/dashboard" class="btn btn-primary">Dashboard</Link>
                    </div>
                </div>
            </div>
        </nav>
    </header>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<style scoped>
.header-main {
    position: sticky;
    top: 0;
    z-index: 1000;
}

.brand-text {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--bs-primary);
}

.nav-link {
    font-weight: 500;
    transition: color 0.3s ease;
}

.nav-link:hover {
    color: var(--bs-primary) !important;
}
</style>