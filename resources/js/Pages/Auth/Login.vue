<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useNotifications } from '../../composables/useNotifications';

const form = useForm({
    email: '',
    password: '',
    remember: false
});

const { showError } = useNotifications();

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
        onError: () => {
            showError('Invalid credentials. Please check your email and password.');
        }
    });
};
</script>

<template>
    <Head title="Login" />

    <div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: var(--bs-gradient);">
        <div class="card shadow-lg" style="width: 400px; border-radius: 12px;">
            <div class="card-header bg-white text-center border-0" style="border-radius: 12px 12px 0 0;">
                <img src="/quizzy_logo.png" alt="Quizzy" height="50" class="mb-3">
                <h4 class="mb-0 text-primary">Welcome Back</h4>
                <p class="text-muted small mb-0">Sign in to manage your quizzes</p>
            </div>
            <div class="card-body">
                <form @submit.prevent="submit">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            class="form-control"
                            :class="{ 'is-invalid': form.errors.email }"
                            required
                            autofocus
                        />
                        <div v-if="form.errors.email" class="invalid-feedback">
                            {{ form.errors.email }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            class="form-control"
                            :class="{ 'is-invalid': form.errors.password }"
                            required
                        />
                        <div v-if="form.errors.password" class="invalid-feedback">
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input
                            id="remember"
                            v-model="form.remember"
                            type="checkbox"
                            class="form-check-input"
                        />
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    <div class="d-grid">
                        <button
                            type="submit"
                            class="btn btn-primary"
                            :disabled="form.processing"
                        >
                            <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                            Sign In
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <p class="mb-0">Don't have an account? 
                            <Link href="/register" class="text-primary text-decoration-none">Sign Up</Link>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>