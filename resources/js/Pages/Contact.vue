<template>
    <Head title="Contact Us - Quizzy" />
    
    <AppLayout>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-5">
                        <h1 class="display-4 fw-bold">Contact Us</h1>
                        <p class="lead text-muted">We'd love to hear from you. Get in touch with our team.</p>
                    </div>
                    
                    <div class="row g-4">
                        <div class="col-md-8">
                            <div class="card shadow-sm">
                                <div class="card-body p-4">
                                    <h4 class="text-primary mb-4">Send us a Message</h4>
                                    <form @submit.prevent="submitForm">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">First Name</label>
                                                <input v-model="form.firstName" type="text" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Last Name</label>
                                                <input v-model="form.lastName" type="text" class="form-control" required>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Email Address</label>
                                                <input v-model="form.email" type="email" class="form-control" required>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Subject</label>
                                                <select v-model="form.subject" class="form-select" required>
                                                    <option value="">Select a subject</option>
                                                    <option value="general">General Inquiry</option>
                                                    <option value="support">Technical Support</option>
                                                    <option value="billing">Billing Question</option>
                                                    <option value="feature">Feature Request</option>
                                                    <option value="partnership">Partnership</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Message</label>
                                                <textarea v-model="form.message" class="form-control" rows="5" required></textarea>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary" :disabled="submitting">
                                                    <span v-if="submitting" class="spinner-border spinner-border-sm me-2"></span>
                                                    Send Message
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card shadow-sm">
                                <div class="card-body p-4">
                                    <h5 class="text-primary mb-4">Get in Touch</h5>
                                    
                                    <div class="contact-item mb-4">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-envelope text-primary me-3"></i>
                                            <strong>Email</strong>
                                        </div>
                                        <p class="text-muted ms-4">info@quizzy.com<br>support@quizzy.com</p>
                                    </div>
                                    
                                    <div class="contact-item mb-4">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-phone text-primary me-3"></i>
                                            <strong>Phone</strong>
                                        </div>
                                        <p class="text-muted ms-4">+1 (555) 123-4567<br>Mon-Fri 9AM-6PM EST</p>
                                    </div>
                                    
                                    <div class="contact-item mb-4">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-map-marker-alt text-primary me-3"></i>
                                            <strong>Address</strong>
                                        </div>
                                        <p class="text-muted ms-4">123 Quiz Street<br>Education City, EC 12345<br>United States</p>
                                    </div>
                                    
                                    <div class="contact-item">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-clock text-primary me-3"></i>
                                            <strong>Business Hours</strong>
                                        </div>
                                        <p class="text-muted ms-4">Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '../Components/Layout/AppLayout.vue';
import { useNotifications } from '../composables/useNotifications';

const { showSuccess, showError } = useNotifications();

const form = ref({
    firstName: '',
    lastName: '',
    email: '',
    subject: '',
    message: ''
});

const submitting = ref(false);

const submitForm = async () => {
    submitting.value = true;
    
    // Simulate form submission
    setTimeout(() => {
        showSuccess('Thank you for your message! We\'ll get back to you soon.');
        form.value = {
            firstName: '',
            lastName: '',
            email: '',
            subject: '',
            message: ''
        };
        submitting.value = false;
    }, 1000);
};
</script>