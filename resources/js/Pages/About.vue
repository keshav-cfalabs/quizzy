<template>
    <Head title="About Us - Quizzy" />
    
    <AppLayout>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-5">
                        <h1 class="display-4 fw-bold">About Quizzy</h1>
                        <p class="lead text-muted">Empowering education through interactive assessments</p>
                    </div>
                    
                    <div class="card shadow-sm mb-5">
                        <div class="card-body p-5">
                            <h3 class="text-primary mb-4">Our Mission</h3>
                            <p class="mb-4">At Quizzy, we believe that learning should be engaging, interactive, and accessible to everyone. Our mission is to provide educators, trainers, and organizations with powerful tools to create meaningful assessments that enhance the learning experience.</p>
                            
                            <h3 class="text-primary mb-4">What We Do</h3>
                            <p class="mb-4">We've built a comprehensive quiz platform that makes it easy to create, share, and manage interactive quizzes. Whether you're a teacher looking to assess student knowledge, a trainer conducting employee evaluations, or an organization running certification programs, Quizzy has the tools you need.</p>
                            
                            <h3 class="text-primary mb-4">Our Values</h3>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="d-flex">
                                        <div class="feature-icon me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                                            <i class="fas fa-heart"></i>
                                        </div>
                                        <div>
                                            <h6>User-Centric</h6>
                                            <p class="text-muted small">We design every feature with our users in mind, ensuring simplicity and effectiveness.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex">
                                        <div class="feature-icon me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                                            <i class="fas fa-lightbulb"></i>
                                        </div>
                                        <div>
                                            <h6>Innovation</h6>
                                            <p class="text-muted small">We continuously improve our platform with cutting-edge features and technologies.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex">
                                        <div class="feature-icon me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                                            <i class="fas fa-shield-alt"></i>
                                        </div>
                                        <div>
                                            <h6>Security</h6>
                                            <p class="text-muted small">Your data privacy and security are our top priorities in everything we do.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex">
                                        <div class="feature-icon me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div>
                                            <h6>Community</h6>
                                            <p class="text-muted small">We foster a supportive community of educators and learners worldwide.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <h3 class="mb-4">Ready to Transform Your Assessments?</h3>
                        <Link href="/admin/login" class="btn btn-primary btn-lg me-3">Get Started</Link>
                        <Link href="/contact" class="btn btn-outline-primary btn-lg">Contact Us</Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '../Components/Layout/AppLayout.vue';
</script>