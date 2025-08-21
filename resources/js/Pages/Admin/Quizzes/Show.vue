<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { useNotifications } from '../../../composables/useNotifications';
import { useNavigation } from '../../../composables/useNavigation';

const props = defineProps({
    quiz: Object,
});

const { showConfirm, showSuccess, showError } = useNotifications();
const { goBack } = useNavigation();

const toggleQuizStatus = async () => {
    if (!props.quiz.is_active) {
        const result = await showConfirm(
            'Activate Quiz',
            'Once you activate this quiz, participants can start taking it and you will not be able to modify the questions. Are you sure you want to continue?',
            'Yes, activate it!',
            'Cancel'
        );
        
        if (!result.isConfirmed) return;
    }
    
    router.put(`/admin/quizzes/${props.quiz.id}`, {
        ...props.quiz,
        is_active: !props.quiz.is_active
    });
};

const quizUrl = computed(() => {
    if (typeof window !== 'undefined') {
        return `${window.location.origin}/quiz/${props.quiz.id}`;
    }
    return '';
});

const deleteQuiz = async (quiz) => {
    const result = await showConfirm(
        'Delete Quiz',
        `Are you sure you want to delete "${quiz.title}"? This action cannot be undone.`,
        'Yes, delete it!',
        'Cancel'
    );
    
    if (result.isConfirmed) {
        router.delete(`/admin/quizzes/${quiz.id}`);
    }
};

const copyLink = () => {
    if (quizUrl.value) {
        navigator.clipboard.writeText(quizUrl.value).then(() => {
            showSuccess('Quiz link copied to clipboard!');
        }).catch(() => {
            showError('Failed to copy link to clipboard');
        });
    }
};

const getPercentage = (attempt) => {
    if (!attempt.total_marks || attempt.total_marks === 0) return 0;
    return Math.round((attempt.score / attempt.total_marks) * 100);
};

const getDuration = (startTime, endTime) => {
    const start = new Date(startTime);
    const end = new Date(endTime);
    const diffMs = end - start;
    const diffMins = Math.round(diffMs / 60000);
    return `${diffMins} min`;
};
</script>

<template>
    <Head :title="quiz ? `Quiz: ${quiz.title}` : 'Quiz'" />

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
                    <div v-if="!quiz" class="text-center">
                        <p>Loading...</p>
                    </div>
                    <div v-else class="card shadow">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="card-title mb-0">{{ quiz.title }}</h2>
                                <span :class="quiz.is_active ? 'badge bg-success mt-1' : 'badge bg-secondary mt-1'">
                                    {{ quiz.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="btn-group">
                                <button @click="goBack" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back
                                </button>
                                <Link :href="`/admin/quizzes/${quiz.id}/edit`" class="btn btn-primary">
                                    <i class="fas fa-edit me-2"></i>Edit
                                </Link>
                                <button @click="deleteQuiz(quiz)" class="btn btn-danger">
                                    <i class="fas fa-trash me-2"></i>Delete
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Quiz Details -->
                            <div class="row mb-4">
                                <div class="col-md-8">
                                    <h5>Description</h5>
                                    <p>{{ quiz.description || 'No description provided' }}</p>
                                    
                                    <!-- Shareable Link -->
                                    <div v-if="quiz.is_active" class="mt-4">
                                        <h6><i class="fas fa-share-alt me-2"></i>Share Quiz Link</h6>
                                        <div class="card border-primary">
                                            <div class="card-body p-3">
                                                <div class="input-group">
                                                    <input 
                                                        :value="quizUrl" 
                                                        class="form-control form-control-lg" 
                                                        readonly 
                                                        ref="quizLink"
                                                        style="font-family: monospace; font-size: 14px;"
                                                    >
                                                    <button @click="copyLink" class="btn btn-primary" type="button">
                                                        <i class="fas fa-copy me-2"></i>Copy Link
                                                    </button>
                                                </div>
                                                <small class="text-muted mt-2 d-block">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    Share this link with participants to let them take the quiz
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else class="mt-4">
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Quiz must be active to generate a shareable link
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6>Quiz Statistics</h6>
                                            <ul class="list-unstyled mb-0">
                                                <li><strong>Questions:</strong> {{ quiz.questions ? quiz.questions.length : 0 }}</li>
                                                <li><strong>Duration:</strong> {{ quiz.duration ? `${quiz.duration} minutes` : 'Unlimited' }}</li>
                                                <li><strong>Total Marks:</strong> {{ quiz.total_marks || 'Not set' }}</li>
                                                <li><strong>Attempts:</strong> {{ quiz.attempts ? quiz.attempts.length : 0 }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Questions Section -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5>Questions</h5>
                                    <div>
                                        <Link v-if="!quiz.is_active" :href="`/admin/quizzes/${quiz.id}/questions`" class="btn btn-success btn-sm me-2">
                                            <i class="fas fa-cog me-2"></i>Manage Questions
                                        </Link>
                                        <button @click="toggleQuizStatus" :class="quiz.is_active ? 'btn btn-warning btn-sm' : 'btn btn-success btn-sm'">
                                            <i :class="quiz.is_active ? 'fas fa-pause me-2' : 'fas fa-play me-2'"></i>
                                            {{ quiz.is_active ? 'Deactivate' : 'Activate' }} Quiz
                                        </button>
                                    </div>
                                </div>

                                <div v-if="quiz.questions && quiz.questions.length" class="accordion" id="questionsAccordion">
                                    <div v-for="(question, index) in quiz.questions" :key="question.id" class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button 
                                                class="accordion-button collapsed" 
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                :data-bs-target="`#question${question.id}`"
                                            >
                                                <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                                    <span>{{ index + 1 }}. {{ question.question_text.substring(0, 100) }}{{ question.question_text.length > 100 ? '...' : '' }}</span>
                                                    <div class="d-flex gap-2">
                                                        <span class="badge bg-primary">{{ question.type.replace('_', ' ') }}</span>
                                                        <span class="badge bg-success">{{ question.marks || 1 }} {{ question.marks === 1 ? 'mark' : 'marks' }}</span>
                                                    </div>
                                                </div>
                                            </button>
                                        </h2>
                                        <div 
                                            :id="`question${question.id}`" 
                                            class="accordion-collapse collapse"
                                            data-bs-parent="#questionsAccordion"
                                        >
                                            <div class="accordion-body">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <h6>Question</h6>
                                                        <p>{{ question.question_text }}</p>
                                                        
                                                        <div v-if="question.options && question.options.length" class="mt-3">
                                                            <h6>Options</h6>
                                                            <div class="list-group">
                                                                <div 
                                                                    v-for="option in question.options" 
                                                                    :key="option.id"
                                                                    :class="[
                                                                        'list-group-item d-flex justify-content-between align-items-center',
                                                                        option.is_correct ? 'list-group-item-success' : ''
                                                                    ]"
                                                                >
                                                                    {{ option.option_text }}
                                                                    <span v-if="option.is_correct" class="badge bg-success">Correct</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="d-flex flex-column gap-2">
                                                            <button class="btn btn-outline-primary btn-sm">
                                                                <i class="fas fa-edit me-2"></i>Edit
                                                            </button>
                                                            <button class="btn btn-outline-danger btn-sm">
                                                                <i class="fas fa-trash me-2"></i>Delete
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-else class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fas fa-question-circle fa-3x text-muted"></i>
                                    </div>
                                    <h6 class="text-muted">No questions added yet</h6>
                                    <p class="text-muted">Add some questions to make this quiz interactive!</p>
                                    <div v-if="!quiz.is_active">
                                        <Link :href="`/admin/quizzes/${quiz.id}/questions`" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>Add Your First Question
                                        </Link>
                                    </div>
                                    <div v-else class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Quiz is active. Questions cannot be modified while quiz is available to participants.
                                    </div>
                                </div>
                            </div>

                            <!-- Quiz Attempts -->
                            <div class="mb-4">
                                <h5>Quiz Attempts</h5>
                                <div v-if="quiz.attempts && quiz.attempts.length" class="table-responsive">
                                    <table class="table table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Participant</th>
                                                <th>Email</th>
                                                <th>Score</th>
                                                <th>Percentage</th>
                                                <th>Correct/Total</th>
                                                <th>Attempted</th>
                                                <th>Duration</th>
                                                <th>Status</th>
                                                <th>Completed At</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="attempt in quiz.attempts" :key="attempt.id">
                                                <td>
                                                    <strong>{{ attempt.guest?.name || 'Unknown' }}</strong>
                                                </td>
                                                <td>
                                                    <small class="text-muted">{{ attempt.guest?.email || 'N/A' }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">{{ attempt.score || 0 }}/{{ attempt.total_marks }}</span>
                                                </td>
                                                <td>
                                                    <span :class="{
                                                        'badge bg-success': getPercentage(attempt) >= 80,
                                                        'badge bg-warning': getPercentage(attempt) >= 60 && getPercentage(attempt) < 80,
                                                        'badge bg-danger': getPercentage(attempt) < 60
                                                    }">
                                                        {{ getPercentage(attempt) }}%
                                                    </span>
                                                </td>
                                                <td>{{ attempt.correct_answers || 0 }}/{{ attempt.total_questions }}</td>
                                                <td>{{ attempt.attempted_questions || 0 }}/{{ attempt.total_questions }}</td>
                                                <td>
                                                    <span v-if="attempt.completed_at && attempt.started_at">
                                                        {{ getDuration(attempt.started_at, attempt.completed_at) }}
                                                    </span>
                                                    <span v-else class="text-muted">-</span>
                                                </td>
                                                <td>
                                                    <span v-if="attempt.completed_at" class="badge bg-success">Completed</span>
                                                    <span v-else class="badge bg-warning">In Progress</span>
                                                </td>
                                                <td>
                                                    <span v-if="attempt.completed_at">
                                                        {{ new Date(attempt.completed_at).toLocaleString() }}
                                                    </span>
                                                    <span v-else class="text-muted">-</span>
                                                </td>
                                                <td>
                                                    <Link v-if="attempt.completed_at" :href="`/admin/quizzes/${quiz.id}/attempts/${attempt.id}`" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i>View Details
                                                    </Link>
                                                    <span v-else class="text-muted">-</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div v-else class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fas fa-users fa-3x text-muted"></i>
                                    </div>
                                    <h6 class="text-muted">No attempts yet</h6>
                                    <p class="text-muted">Share the quiz link to get participants!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>