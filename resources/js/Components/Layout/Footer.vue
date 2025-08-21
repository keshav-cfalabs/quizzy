<template>
    <footer class="footer-main bg-dark text-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="/quizzy_logo.png" alt="Quizzy" height="40" class="me-2 bg-white rounded p-1">
                        <h5 class="text-white mb-0">Quizzy</h5>
                    </div>
                    <p class="text-light">Create, share, and take interactive quizzes with ease. Perfect for education, training, and fun assessments.</p>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-white mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><Link href="/" class="text-light text-decoration-none">Home</Link></li>
                        <li><Link href="/quizzes" class="text-light text-decoration-none">Quizzes</Link></li>
                        <li><Link href="/about" class="text-light text-decoration-none">About Us</Link></li>
                        <li><Link href="/contact" class="text-light text-decoration-none">Contact</Link></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="text-white mb-3">Features</h6>
                    <ul class="list-unstyled">
                        <li class="text-light">Interactive Quizzes</li>
                        <li class="text-light">Real-time Results</li>
                        <li class="text-light">Easy Management</li>
                        <li class="text-light">Detailed Analytics</li>
                    </ul>
                </div>
                
                <div class="col-lg-3 mb-4">
                    <h6 class="text-white mb-3">Contact Info</h6>
                    <div class="contact-info">
                        <p class="text-light mb-2"><i class="fas fa-envelope me-2"></i>info@quizzy.com</p>
                        <p class="text-light mb-2"><i class="fas fa-phone me-2"></i>+1 (555) 123-4567</p>
                        <p class="text-light"><i class="fas fa-map-marker-alt me-2"></i>123 Quiz Street, Education City</p>
                    </div>
                </div>
            </div>
            
            <hr class="my-4 border-secondary">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-light mb-0">&copy; 2024 Quizzy. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <Link href="/privacy" class="text-light text-decoration-none me-3">Privacy Policy</Link>
                    <Link href="/terms" class="text-light text-decoration-none">Terms of Service</Link>
                </div>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<style scoped>
.footer-main {
    margin-top: auto;
}

.social-links a:hover,
.contact-info a:hover,
.list-unstyled a:hover {
    color: var(--bs-primary) !important;
    transition: color 0.3s ease;
}
</style>