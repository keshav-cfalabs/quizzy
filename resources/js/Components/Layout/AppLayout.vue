<template>
    <div class="app-layout d-flex flex-column min-vh-100">
        <Header />
        <main class="flex-grow-1">
            <slot />
        </main>
        <Footer />
    </div>
</template>

<script setup>
import Header from './Header.vue';
import Footer from './Footer.vue';
</script>

<style scoped>
.app-layout {
    min-height: 100vh;
}
</style>