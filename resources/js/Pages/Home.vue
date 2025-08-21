<template>
    <Head title="Quizzy - Interactive Quiz Platform" />
    
    <AppLayout>
        <!-- Hero Section -->
        <section class="hero-banner">
            <div class="hero-overlay">
                <div class="container">
                    <div class="row justify-content-center text-center">
                        <div class="col-lg-8">
                            <div class="fade-in">
                                <h1 class="display-4 fw-bold mb-4 text-white">Create Amazing Quizzes in Minutes</h1>
                                <p class="lead mb-5 text-white">Build interactive quizzes, engage your audience, and track results with our powerful quiz platform.</p>
                                <div class="hero-buttons">
                                    <Link href="/register" class="btn btn-primary btn-lg me-3">Get Started Free</Link>
                                    <Link href="/about" class="btn btn-outline-light btn-lg">Learn More</Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold">Why Choose Quizzy?</h2>
                    <p class="lead text-muted">Everything you need to create engaging quizzes</p>
                </div>
                
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="feature-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <h5>Easy to Create</h5>
                            <p class="text-muted">Build quizzes in minutes with our intuitive interface. Multiple question types supported.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h5>Real-time Analytics</h5>
                            <p class="text-muted">Track performance, view detailed reports, and analyze results instantly.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="feature-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h5>Mobile Friendly</h5>
                            <p class="text-muted">Take quizzes anywhere, anytime. Fully responsive design for all devices.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="feature-icon">
                                <i class="fas fa-share-alt"></i>
                            </div>
                            <h5>Easy Sharing</h5>
                            <p class="text-muted">Share quiz links instantly. No registration required for participants.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="feature-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h5>Time Management</h5>
                            <p class="text-muted">Set time limits, track duration, and manage quiz sessions effectively.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card feature-card h-100">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h5>Secure & Reliable</h5>
                            <p class="text-muted">Your data is safe with us. Secure hosting and reliable performance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-3 mb-4">
                        <div class="stat-item">
                            <span class="stat-number">1000+</span>
                            <p class="text-muted">Quizzes Created</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-item">
                            <span class="stat-number">50K+</span>
                            <p class="text-muted">Quiz Attempts</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-item">
                            <span class="stat-number">500+</span>
                            <p class="text-muted">Active Users</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-item">
                            <span class="stat-number">99.9%</span>
                            <p class="text-muted">Uptime</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold">How It Works</h2>
                    <p class="lead text-muted">Get started in just 3 simple steps</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4 text-center">
                        <div class="step-number">1</div>
                        <h5>Create Your Quiz</h5>
                        <p class="text-muted">Use our intuitive builder to create engaging quizzes with multiple question types.</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="step-number">2</div>
                        <h5>Share the Link</h5>
                        <p class="text-muted">Get a unique link to share with your participants via email, social media, or embed.</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="step-number">3</div>
                        <h5>View Results</h5>
                        <p class="text-muted">Track performance with detailed analytics and export results for further analysis.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold">What Our Users Say</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="mb-3">"Quizzy has transformed how we conduct assessments. The interface is intuitive and our students love it!"</p>
                                <strong>Sarah Johnson</strong><br>
                                <small class="text-muted">High School Teacher</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="mb-3">"Perfect for corporate training. The analytics help us track employee progress effectively."</p>
                                <strong>Mike Chen</strong><br>
                                <small class="text-muted">HR Manager</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="mb-3">"Easy to use and great customer support. Highly recommend for any educational institution."</p>
                                <strong>Dr. Emily Davis</strong><br>
                                <small class="text-muted">University Professor</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-5 bg-primary text-white">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h2 class="display-5 fw-bold mb-4">Ready to Get Started?</h2>
                        <p class="lead mb-4">Join thousands of educators and trainers who trust Quizzy for their assessment needs.</p>
                        <Link href="/register" class="btn btn-light btn-lg">Start Creating Quizzes</Link>
                    </div>
                </div>
            </div>
        </section>
    </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '../Components/Layout/AppLayout.vue';
</script>

<style scoped>
.hero-banner {
    background: url('/quizzy_banner.png') center/cover no-repeat;
    min-height: 100vh;
    position: relative;
    display: flex;
    align-items: center;
}

.hero-overlay {
    background: rgba(0, 0, 0, 0.5);
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: flex;
    align-items: center;
}

.hero-buttons {
    margin-top: 2rem;
}

.hero-buttons .btn {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    font-weight: 600;
}

.step-number {
    width: 60px;
    height: 60px;
    background: var(--bs-primary);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    margin: 0 auto 1rem;
}

@media (max-width: 768px) {
    .hero-banner {
        min-height: 70vh;
    }
    
    .hero-buttons {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        align-items: center;
    }
    
    .hero-buttons .btn {
        width: 200px;
    }
}
</style>