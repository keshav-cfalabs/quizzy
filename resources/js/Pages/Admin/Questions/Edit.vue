<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { useNotifications } from '../../../composables/useNotifications';

const props = defineProps({
    quiz: Object,
    question: Object,
    questionTypes: Object,
});

const form = useForm({
    question_text: props.question.question_text,
    type: props.question.type,
    marks: props.question.marks,
    options: props.question.options.length ? props.question.options.map(opt => ({
        text: opt.option_text,
        is_correct: opt.is_correct
    })) : []
});

const addOption = () => {
    form.options.push({ text: '', is_correct: false });
};

const removeOption = (index) => {
    if (form.options.length > 2) {
        form.options.splice(index, 1);
    }
};

watch(() => form.type, (newType) => {
    if (newType === 'true_false') {
        form.options = [
            { text: 'True', is_correct: form.options[0]?.is_correct || false },
            { text: 'False', is_correct: form.options[1]?.is_correct || false }
        ];
    } else if (newType === 'descriptive') {
        form.options = [];
    } else if (newType === 'multiple_choice' && form.options.length === 0) {
        form.options = [
            { text: '', is_correct: false },
            { text: '', is_correct: false }
        ];
    }
});

const setCorrectAnswer = (index) => {
    form.options.forEach((option, i) => {
        option.is_correct = i === index;
    });
};

const { showSuccess, showError } = useNotifications();

const submit = () => {
    form.put(`/admin/quizzes/${props.quiz.id}/questions/${props.question.id}`, {
        onSuccess: () => {
            showSuccess('Question updated successfully!');
        },
        onError: () => {
            showError('Failed to update question. Please check the form and try again.');
        }
    });
};
</script>

<template>
    <Head :title="`Edit Question - ${quiz.title}`" />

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
                                <h2 class="card-title mb-0">Edit Question</h2>
                                <small class="text-muted">{{ quiz.title }}</small>
                            </div>
                            <Link :href="`/admin/quizzes/${quiz.id}/questions`" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Questions
                            </Link>
                        </div>
                        <div class="card-body">
                            <form @submit.prevent="submit">
                                <div class="mb-3">
                                    <label class="form-label">Question Text</label>
                                    <textarea v-model="form.question_text" :class="['form-control', { 'is-invalid': form.errors.question_text }]" rows="3" required></textarea>
                                    <div v-if="form.errors.question_text" class="invalid-feedback d-block">{{ form.errors.question_text }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Question Type</label>
                                            <select v-model="form.type" :class="['form-select', { 'is-invalid': form.errors.type }]" required>
                                                <option v-for="(label, value) in questionTypes" :key="value" :value="value">
                                                    {{ label }}
                                                </option>
                                            </select>
                                            <div v-if="form.errors.type" class="invalid-feedback d-block">{{ form.errors.type }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Marks</label>
                                            <input v-model.number="form.marks" type="number" :class="['form-control', { 'is-invalid': form.errors.marks }]" min="1" required>
                                            <div v-if="form.errors.marks" class="invalid-feedback d-block">{{ form.errors.marks }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Options for Multiple Choice and True/False -->
                                <div v-if="form.type === 'multiple_choice' || form.type === 'true_false'" class="mb-3">
                                    <label class="form-label">Options</label>
                                    <small class="text-muted d-block mb-2">Select the correct answer by clicking the radio button</small>
                                    <div v-for="(option, index) in form.options" :key="index" class="mb-2">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <input 
                                                    :checked="option.is_correct" 
                                                    @change="setCorrectAnswer(index)" 
                                                    type="radio" 
                                                    name="correct_answer" 
                                                    class="form-check-input"
                                                >
                                            </div>
                                            <input v-model="option.text" type="text" class="form-control" :placeholder="`Option ${index + 1}`" :readonly="form.type === 'true_false'" required>
                                            <button v-if="form.type === 'multiple_choice' && form.options.length > 2" @click="removeOption(index)" type="button" class="btn btn-outline-danger">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button v-if="form.type === 'multiple_choice'" @click="addOption" type="button" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-plus me-2"></i>Add Option
                                    </button>
                                    <div v-if="form.errors.options" class="invalid-feedback d-block">{{ form.errors.options }}</div>
                                </div>

                                <!-- Descriptive Question Field -->
                                <div v-if="form.type === 'descriptive'" class="mb-3">
                                    <label class="form-label">Answer Field Preview</label>
                                    <textarea class="form-control" rows="4" placeholder="Students will see an empty text area like this to write their answer..." disabled></textarea>
                                    <small class="text-muted">This is how the answer field will appear to students taking the quiz.</small>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <Link :href="`/admin/quizzes/${quiz.id}/questions`" class="btn btn-secondary me-2">Cancel</Link>
                                    <button type="submit" class="btn btn-primary" :disabled="form.processing">
                                        <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                        Update Question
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