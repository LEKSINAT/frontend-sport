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
    <main class="container-page grid gap-8 py-10 lg:grid-cols-[.9fr_1fr] min-h-[80vh] items-center">
        <form class="rounded-2xl border border-sport-border bg-sport-surface p-8 shadow-2xl shadow-black/40" @submit.prevent="submit">
            <span class="badge">Join SportZone</span>
            <h1 class="mt-3 font-display text-3xl font-black text-white">Create your athlete account</h1>
            <p class="mt-2 text-sm text-sport-muted">Get 20% off your first order when you sign up.</p>
            <label class="mt-8 block text-sm font-black text-white">Name</label>
            <input v-model="form.name" class="field mt-2" required>
            <label class="mt-5 block text-sm font-black text-white">Email</label>
            <input v-model="form.email" class="field mt-2" type="email" required>
            <label class="mt-5 block text-sm font-black text-white">Password</label>
            <input v-model="form.password" class="field mt-2" type="password" minlength="6" required>
            <button class="btn-primary mt-8 w-full justify-center py-3.5 text-base" :disabled="auth.loading">
                <svg v-if="auth.loading" class="mr-2 size-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                Create Account
            </button>
            <p class="mt-6 text-center text-sm text-sport-muted">Already have an account? <RouterLink class="font-black text-sport-primary transition hover:text-orange-400" :to="{ name: 'login' }">Sign in</RouterLink></p>
        </form>
        <section class="relative overflow-hidden rounded-2xl border border-sport-border bg-gradient-to-br from-sport-primary/15 to-sport-surface p-10 text-white">
            <div class="absolute -right-10 -top-10 size-48 rounded-full bg-sport-primary/10 blur-3xl"></div>
            <div class="relative">
                <span class="section-subtitle text-white/50">Benefits</span>
                <h2 class="mt-4 font-display text-4xl font-black leading-tight">Save wishlists, speed through checkout, and review gear.</h2>
                <p class="mt-4 text-sport-muted">A SportZone account keeps your sports shopping tidy. Which, honestly, is more than most gym bags can claim.</p>
                <ul class="mt-8 space-y-4">
                    <li class="flex items-center gap-3 text-sm text-sport-muted">
                        <svg class="size-5 shrink-0 text-sport-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        20% off first order
                    </li>
                    <li class="flex items-center gap-3 text-sm text-sport-muted">
                        <svg class="size-5 shrink-0 text-sport-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Faster checkout
                    </li>
                    <li class="flex items-center gap-3 text-sm text-sport-muted">
                        <svg class="size-5 shrink-0 text-sport-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Track orders & wishlists
                    </li>
                </ul>
            </div>
        </section>
    </main>
</template>
