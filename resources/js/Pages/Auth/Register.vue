<template>
    <Head title="Register - Quizzy" />

    <div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: var(--bs-gradient);">
        <div class="card shadow-lg" style="width: 400px; border-radius: 12px;">
            <div class="card-header bg-white text-center border-0" style="border-radius: 12px 12px 0 0;">
                <img src="/quizzy_logo.png" alt="Quizzy" height="50" class="mb-3 bg-white rounded p-1">
                <h4 class="mb-0 text-primary">Create Account</h4>
                <p class="text-muted small mb-0">Join Quizzy to create amazing quizzes</p>
            </div>
            <div class="card-body p-4">
                <form @submit.prevent="submit">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="form-control"
                            :class="{ 'is-invalid': form.errors.name }"
                            autofocus
                        />
                        <div v-if="form.errors.name" class="invalid-feedback">
                            {{ form.errors.name }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            class="form-control"
                            :class="{ 'is-invalid': form.errors.email }"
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
                        />
                        <div v-if="form.errors.password" class="invalid-feedback">
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            class="form-control"
                        />
                    </div>

                    <div class="d-grid mb-3">
                        <button
                            type="submit"
                            class="btn btn-primary"
                            :disabled="form.processing"
                        >
                            <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                            Create Account
                        </button>
                    </div>

                    <div class="text-center">
                        <p class="mb-0">Already have an account? 
                            <Link href="/login" class="text-primary text-decoration-none">Sign In</Link>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useNotifications } from '../../composables/useNotifications';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
});

const { showError } = useNotifications();

const submit = () => {
    form.post('/register', {
        onError: () => {
            showError('Registration failed. Please check your information and try again.');
        }
    });
};
</script>