<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import axios from 'axios';
import { useNotifications } from '../../../composables/useNotifications';
import { useNavigation } from '../../../composables/useNavigation';

const props = defineProps({
    quiz: Object,
    attempt: Object,
});

const { showSuccess, showError } = useNotifications();
const { goBack } = useNavigation();

const percentage = computed(() => {
    if (!props.attempt.total_marks || props.attempt.total_marks === 0) return 0;
    return Math.round((props.attempt.score / props.attempt.total_marks) * 100);
});

const duration = computed(() => {
    if (!props.attempt.completed_at || !props.attempt.started_at) return 'N/A';
    const start = new Date(props.attempt.started_at);
    const end = new Date(props.attempt.completed_at);
    const diffMs = end - start;
    const diffMins = Math.round(diffMs / 60000);
    return `${diffMins} minutes`;
});

const getScoreColor = (percentage) => {
    if (percentage >= 80) return 'text-success';
    if (percentage >= 60) return 'text-warning';
    return 'text-danger';
};

const updateMarks = async (answer) => {
    // Frontend validation
    const marks = answer.awarded_marks || 0;
    const maxMarks = answer.question.marks;
    
    if (marks < 0) {
        showError('Marks cannot be negative.');
        return;
    }
    
    if (marks > maxMarks) {
        showError(`Marks cannot exceed ${maxMarks} for this question.`);
        answer.awarded_marks = maxMarks;
        return;
    }
    
    try {
        await axios.post(`/admin/quizzes/${props.quiz.id}/attempts/${props.attempt.id}/mark`, {
            answer_id: answer.id,
            awarded_marks: marks
        });
        
        showSuccess('Marks updated successfully!');
        // Refresh the page to update totals
        router.reload();
    } catch (error) {
        console.error('Error updating marks:', error);
        
        if (error.response?.data?.errors?.awarded_marks) {
            showError(error.response.data.errors.awarded_marks[0]);
        } else {
            showError('Error updating marks. Please try again.');
        }
    }
};

const validateMarks = (answer) => {
    const marks = answer.awarded_marks;
    const maxMarks = answer.question.marks;
    
    if (marks > maxMarks) {
        answer.awarded_marks = maxMarks;
    }
    
    if (marks < 0) {
        answer.awarded_marks = 0;
    }
};
</script>

<template>
    <Head :title="`Attempt Details - ${attempt.guest?.name || 'Unknown'}`" />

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
                    <!-- Header -->
                    <div class="card shadow mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-0">Attempt Details</h3>
                                <small class="text-muted">{{ quiz.title }}</small>
                            </div>
                            <button @click="goBack" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Quiz
                            </button>
                        </div>
                        <div class="card-body">
                            <!-- Participant Info -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5>Participant Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Name:</strong></td>
                                            <td>{{ attempt.guest?.name || 'Unknown' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Email:</strong></td>
                                            <td>{{ attempt.guest?.email || 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Started At:</strong></td>
                                            <td>{{ new Date(attempt.started_at).toLocaleString() }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Completed At:</strong></td>
                                            <td>{{ attempt.completed_at ? new Date(attempt.completed_at).toLocaleString() : 'In Progress' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Duration:</strong></td>
                                            <td>{{ duration }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h5>Performance Summary</h5>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="card bg-light text-center">
                                                <div class="card-body">
                                                    <h4 :class="getScoreColor(percentage)">{{ attempt.score }}/{{ attempt.total_marks }}</h4>
                                                    <small>Total Score</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card bg-light text-center">
                                                <div class="card-body">
                                                    <h4 :class="getScoreColor(percentage)">{{ percentage }}%</h4>
                                                    <small>Percentage</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 mt-2">
                                            <div class="card bg-light text-center">
                                                <div class="card-body">
                                                    <h4 class="text-success">{{ attempt.correct_answers }}/{{ attempt.total_questions }}</h4>
                                                    <small>Correct Answers</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 mt-2">
                                            <div class="card bg-light text-center">
                                                <div class="card-body">
                                                    <h4 class="text-info">{{ attempt.attempted_questions }}/{{ attempt.total_questions }}</h4>
                                                    <small>Attempted</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Question-wise Analysis -->
                    <div class="card shadow">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Question-wise Analysis</h5>
                        </div>
                        <div class="card-body">
                            <div v-for="(answer, index) in attempt.answers" :key="answer.id" class="mb-4">
                                <div class="card border" :class="answer.is_correct ? 'border-success' : 'border-danger'">
                                    <div class="card-header d-flex justify-content-between align-items-center" :class="answer.is_correct ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10'">
                                        <h6 class="mb-0">Question {{ index + 1 }}</h6>
                                        <div>
                                            <span :class="answer.is_correct ? 'badge bg-success' : 'badge bg-danger'">
                                                {{ answer.is_correct ? 'Correct' : 'Incorrect' }}
                                            </span>
                                            <span class="badge bg-primary ms-2">{{ answer.question.marks || 1 }} marks</span>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="mb-3">{{ answer.question.question_text }}</h6>
                                        
                                        <!-- Multiple Choice / True False -->
                                        <div v-if="answer.question.type === 'multiple_choice' || answer.question.type === 'true_false'">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <strong>Available Options:</strong>
                                                    <div class="mt-2">
                                                        <div v-for="option in answer.question.options" :key="option.id" class="form-check">
                                                            <input 
                                                                type="radio" 
                                                                class="form-check-input" 
                                                                :checked="answer.option_id === option.id"
                                                                disabled
                                                            >
                                                            <label class="form-check-label" :class="{
                                                                'text-success fw-bold': option.is_correct,
                                                                'text-danger': answer.option_id === option.id && !option.is_correct
                                                            }">
                                                                {{ option.option_text }}
                                                                <span v-if="option.is_correct" class="badge bg-success ms-2">Correct Answer</span>
                                                                <span v-if="answer.option_id === option.id && !option.is_correct" class="badge bg-danger ms-2">Selected</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Participant's Answer:</strong>
                                                    <div class="mt-2">
                                                        <div v-if="answer.option_id" class="alert" :class="answer.is_correct ? 'alert-success' : 'alert-danger'">
                                                            {{ answer.question.options.find(opt => opt.id === answer.option_id)?.option_text || 'Unknown' }}
                                                        </div>
                                                        <div v-else class="alert alert-warning">
                                                            No answer selected
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Descriptive -->
                                        <div v-else-if="answer.question.type === 'descriptive'">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <strong>Participant's Answer:</strong>
                                                    <div class="mt-2">
                                                        <div class="card bg-light">
                                                            <div class="card-body">
                                                                <p class="mb-0">{{ answer.answer_text || 'No answer provided' }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Manual Marking:</strong>
                                                    <div class="mt-2">
                                                        <div class="input-group">
                                                            <input 
                                                                v-model.number="answer.awarded_marks" 
                                                                type="number" 
                                                                class="form-control" 
                                                                :max="answer.question.marks"
                                                                min="0"
                                                                step="0.5"
                                                                :placeholder="`Max: ${answer.question.marks}`"
                                                                @input="validateMarks(answer)"
                                                            >
                                                            <span class="input-group-text">/ {{ answer.question.marks }}</span>
                                                            <button @click="updateMarks(answer)" class="btn btn-primary btn-sm">
                                                                <i class="fas fa-save"></i>
                                                            </button>
                                                        </div>
                                                        <small class="text-muted">Enter marks (0 to {{ answer.question.marks }})</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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