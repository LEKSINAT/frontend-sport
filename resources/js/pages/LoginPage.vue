<script setup>
import { reactive } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();
const form = reactive({ email: 'customer@example.com', password: 'password' });

async function submit() {
    await auth.login(form);
    router.push(route.query.redirect || { name: 'home' });
}
</script>

<template>
    <main class="container-page grid gap-8 py-10 lg:grid-cols-[1fr_.9fr]">
        <section class="relative overflow-hidden rounded-[2rem] bg-sport-secondary p-8 text-white">
            <div class="absolute inset-0 bg-[url('/images/football-stadium-hero.svg')] bg-cover bg-center opacity-25"></div>
            <div class="relative">
                <span class="badge !bg-white/10 !text-white">Member login</span>
                <h1 class="mt-5 font-display text-5xl font-black leading-tight">Your cart, wishlist, and orders are waiting.</h1>
                <p class="mt-5 max-w-md text-slate-200">Sign in to checkout faster, review products, and keep your SportZone kit organized.</p>
            </div>
        </section>
        <form class="card p-8" @submit.prevent="submit">
            <h2 class="font-display text-3xl font-black">Login</h2>
            <label class="mt-6 block font-black">Email</label>
            <input v-model="form.email" class="field mt-2" type="email" required>
            <label class="mt-4 block font-black">Password</label>
            <input v-model="form.password" class="field mt-2" type="password" required>
            <button class="btn-primary mt-6 w-full" :disabled="auth.loading">Login</button>
            <p class="mt-5 text-center text-slate-500">New here? <RouterLink class="font-black text-sport-primary" :to="{ name: 'register' }">Create an account</RouterLink></p>
        </form>
    </main>
</template>
