<script setup>
import { reactive } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();
const form = reactive({ name: '', email: '', password: '' });

async function submit() {
    await auth.register(form);
    router.push(route.query.redirect || { name: 'home' });
}
</script>

<template>
    <main class="container-page grid gap-8 py-10 lg:grid-cols-[.9fr_1fr]">
        <form class="card p-8" @submit.prevent="submit">
            <span class="badge">Join SportZone</span>
            <h1 class="mt-3 font-display text-3xl font-black">Create your athlete account</h1>
            <label class="mt-6 block font-black">Name</label>
            <input v-model="form.name" class="field mt-2" required>
            <label class="mt-4 block font-black">Email</label>
            <input v-model="form.email" class="field mt-2" type="email" required>
            <label class="mt-4 block font-black">Password</label>
            <input v-model="form.password" class="field mt-2" type="password" minlength="6" required>
            <button class="btn-primary mt-6 w-full" :disabled="auth.loading">Register</button>
        </form>
        <section class="rounded-[2rem] bg-sport-primary p-8 text-white">
            <h2 class="font-display text-5xl font-black leading-tight">Save wishlists, speed through checkout, and review gear.</h2>
            <p class="mt-5 text-orange-50">A SportZone account keeps your sports shopping tidy. Which, honestly, is more than most gym bags can claim.</p>
        </section>
    </main>
</template>
