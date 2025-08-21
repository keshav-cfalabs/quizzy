<script setup>
import { onMounted } from 'vue';
import { router } from '@inertiajs/vue3';

// Redirect to home page
onMounted(() => {
    router.visit('/');
});
</script>

<template>
    <div class="d-flex justify-content-center align-items-center min-vh-100">
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Redirecting to homepage...</p>
        </div>
    </div>
</template>