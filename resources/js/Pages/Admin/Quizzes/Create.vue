<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { useNotifications } from '../../../composables/useNotifications';

const form = useForm({
    title: '',
    description: '',
    duration: '',
    is_active: false    ,
});

const { showSuccess, showError } = useNotifications();

const submit = () => {
    form.post('/quizzes', {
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

    <div class="min-vh-100" style="background: #f8fafc;">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm border-bottom">
            <div class="container-fluid px-4">
                <Link href="/dashboard" class="navbar-brand d-flex align-items-center">
                    <img src="/quizzy_logo.png" alt="Quizzy" height="32" class="me-2 bg-white rounded p-1">
                    <span class="text-primary fw-bold fs-5">Create Quiz</span>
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
                    <h1 class="h3 mb-1 text-dark">Create New Quiz</h1>
                    <p class="text-muted mb-0">Set up your quiz details and configuration</p>
                </div>
                <Link href="/quizzes" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Quizzes
                </Link>
            </div>
            
            <!-- Form Card -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <form @submit.prevent="submit">
                                <div class="mb-4">
                                    <label for="title" class="form-label fw-semibold">Quiz Title</label>
                                    <input
                                        id="title"
                                        v-model="form.title"
                                        type="text"
                                        class="form-control form-control-lg"
                                        :class="{ 'is-invalid': form.errors.title }"
                                        placeholder="Enter quiz title"
                                    />
                                    <div v-if="form.errors.title" class="invalid-feedback">
                                        {{ form.errors.title }}
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="description" class="form-label fw-semibold">Description</label>
                                    <textarea
                                        id="description"
                                        v-model="form.description"
                                        class="form-control"
                                        :class="{ 'is-invalid': form.errors.description }"
                                        rows="4"
                                        placeholder="Describe what this quiz is about..."
                                    ></textarea>
                                    <div v-if="form.errors.description" class="invalid-feedback">
                                        {{ form.errors.description }}
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="duration" class="form-label fw-semibold">Duration (minutes)</label>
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

                                <div class="mb-4">
                                    <div class="form-check form-switch">
                                        <input
                                            id="is_active"
                                            v-model="form.is_active"
                                            type="checkbox"
                                            class="form-check-input"
                                            role="switch"
                                        />
                                        <label class="form-check-label fw-semibold" for="is_active">
                                            Make quiz active (visible to participants)
                                        </label>
                                    </div>
                                </div>

                                <div class="d-flex gap-3 justify-content-end">
                                    <Link href="/quizzes" class="btn btn-outline-secondary">
                                        Cancel
                                    </Link>
                                    <button
                                        type="submit"
                                        class="btn btn-primary"
                                        :disabled="form.processing"
                                    >
                                        <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                        <i v-else class="fas fa-save me-2"></i>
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

<style scoped>
.form-control:focus {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
}

.form-control-lg {
    font-size: 1.1rem;
    padding: 0.75rem 1rem;
}
</style>