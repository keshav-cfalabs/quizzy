<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { useNotifications } from '../../../composables/useNotifications';

const form = useForm({
    title: '',
    description: '',
    duration: '',
    is_active: true,
});

const { showSuccess, showError } = useNotifications();

const submit = () => {
    form.post('/admin/quizzes', {
        onSuccess: () => {
            showSuccess('Quiz created successfully!');
        },
        onError: () => {
            showError('Failed to create quiz. Please check the form and try again.');
        }
    });
};
</script>

<template>
    <Head title="Create Quiz" />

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
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h2 class="card-title mb-0">Create New Quiz</h2>
                            <Link href="/admin/quizzes" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back
                            </Link>
                        </div>
                        <div class="card-body">
                            <form @submit.prevent="submit">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Quiz Title</label>
                                    <input
                                        id="title"
                                        v-model="form.title"
                                        type="text"
                                        class="form-control"
                                        :class="{ 'is-invalid': form.errors.title }"
                                        required
                                    />
                                    <div v-if="form.errors.title" class="invalid-feedback">
                                        {{ form.errors.title }}
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea
                                        id="description"
                                        v-model="form.description"
                                        class="form-control"
                                        :class="{ 'is-invalid': form.errors.description }"
                                        rows="3"
                                    ></textarea>
                                    <div v-if="form.errors.description" class="invalid-feedback">
                                        {{ form.errors.description }}
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="duration" class="form-label">Duration (minutes)</label>
                                    <input
                                        id="duration"
                                        v-model="form.duration"
                                        type="number"
                                        class="form-control"
                                        :class="{ 'is-invalid': form.errors.duration }"
                                        placeholder="Leave empty for no time limit"
                                        min="1"
                                    />
                                    <div v-if="form.errors.duration" class="invalid-feedback">
                                        {{ form.errors.duration }}
                                    </div>
                                    <div class="form-text">Leave empty for unlimited time</div>
                                </div>

                                <div class="mb-3 form-check">
                                    <input
                                        id="is_active"
                                        v-model="form.is_active"
                                        type="checkbox"
                                        class="form-check-input"
                                    />
                                    <label class="form-check-label" for="is_active">
                                        Quiz is active (visible to guests)
                                    </label>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <Link href="/admin/quizzes" class="btn btn-secondary me-md-2">
                                        Cancel
                                    </Link>
                                    <button
                                        type="submit"
                                        class="btn btn-primary"
                                        :disabled="form.processing"
                                    >
                                        <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                        Create Quiz
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>