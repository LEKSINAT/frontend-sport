<script setup>
import { reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();
const form = reactive({ email: 'customer@example.com', password: 'password' });
const errorMessage = ref(route.query.error || '');

async function submit() {
    await auth.login(form);
    router.push(route.query.redirect || { name: 'home' });
}

function loginWithGoogle() {
    window.location.href = auth.googleAuthUrl;
}
</script>

<template>
    <main class="container-page grid gap-8 py-10 lg:grid-cols-[1fr_.9fr] min-h-[80vh] items-center">
        <section class="relative overflow-hidden rounded-2xl border border-sport-border bg-gradient-to-br from-sport-primary/20 to-sport-surface p-10 text-white">
            <div class="absolute inset-0 bg-[url('/images/football-stadium-hero.svg')] bg-cover bg-center opacity-10"></div>
            <div class="relative">
                <span class="badge !bg-white/10 !text-white">Member Login</span>
                <h1 class="mt-5 font-display text-5xl font-black leading-tight">Your cart, wishlist, and orders are waiting.</h1>
                <p class="mt-5 max-w-md text-sport-muted">Sign in to checkout faster, review products, and keep your SportZone kit organized.</p>
                <div class="mt-8 flex items-center gap-3 rounded-xl border border-sport-border bg-black/20 p-4 backdrop-blur-sm">
                    <svg class="size-6 shrink-0 text-sport-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <p class="text-sm font-bold text-sport-muted">Your data is encrypted and secure.</p>
                </div>
            </div>
        </section>
        <div class="space-y-6">
            <form class="rounded-2xl border border-sport-border bg-sport-surface p-8 shadow-2xl shadow-black/40" @submit.prevent="submit">
                <h2 class="font-display text-3xl font-black text-white">Welcome back</h2>
                <p class="mt-2 text-sm text-sport-muted">Sign in to your account to continue.</p>

                <div v-if="errorMessage" class="mt-6 rounded-xl bg-red-500/10 p-4 text-sm font-bold text-red-400">
                    {{ errorMessage }}
                </div>

                <label class="mt-8 block text-sm font-black text-white">Email</label>
                <input v-model="form.email" class="field mt-2" type="email" required>
                <label class="mt-5 block text-sm font-black text-white">Password</label>
                <input v-model="form.password" class="field mt-2" type="password" required>
                <button class="btn-primary mt-8 w-full justify-center py-3.5 text-base" :disabled="auth.loading">
                    <svg v-if="auth.loading" class="mr-2 size-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    Sign In
                </button>
                <p class="mt-6 text-center text-sm text-sport-muted">New here? <RouterLink class="font-black text-sport-primary transition hover:text-orange-400" :to="{ name: 'register' }">Create an account</RouterLink></p>
            </form>

            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-sport-border"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="bg-[#0F0F0F] px-4 text-sport-muted">or continue with</span>
                </div>
            </div>

            <button @click="loginWithGoogle" class="flex w-full items-center justify-center gap-3 rounded-2xl border border-sport-border bg-sport-surface px-6 py-3.5 font-extrabold text-white shadow-xl shadow-black/30 transition-all duration-300 hover:-translate-y-0.5 hover:border-sport-primary/40 hover:bg-white/5">
                <svg class="size-5" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Sign in with Google
            </button>
        </div>
    </main>
</template>
