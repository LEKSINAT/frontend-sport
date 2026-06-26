<script setup>
import { onMounted } from 'vue';
import { RouterLink, RouterView, useRouter } from 'vue-router';
import { useAuthStore } from './stores/auth';
import { useCartStore } from './stores/cart';
import { useToastStore } from './stores/toast';

const auth = useAuthStore();
const cart = useCartStore();
const toast = useToastStore();
const router = useRouter();

onMounted(() => {
    if (auth.isAuthenticated) {
        auth.fetchProfile().catch(() => auth.logout());
        cart.load().catch(() => {});
    }
});

async function logout() {
    await auth.logout();
    router.push({ name: 'home' });
}
</script>

<template>
    <div class="min-h-screen bg-sport-bg">
        <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur">
            <nav class="container-page flex flex-wrap items-center justify-between gap-4 py-4">
                <RouterLink :to="{ name: 'home' }" class="flex items-center gap-3">
                    <span class="grid size-11 place-items-center rounded-2xl bg-sport-primary font-display text-xl font-black text-white shadow-lg shadow-orange-500/20">SZ</span>
                    <span>
                        <strong class="block font-display text-xl font-black tracking-tight text-sport-secondary">SportZone</strong>
                        <small class="font-bold text-slate-500">Gear for every game</small>
                    </span>
                </RouterLink>

                <div class="flex flex-wrap items-center gap-2 text-sm font-extrabold">
                    <RouterLink class="rounded-xl px-3 py-2 text-slate-700 hover:bg-orange-50 hover:text-sport-primary" :to="{ name: 'products' }">Products</RouterLink>
                    <RouterLink v-if="auth.isAuthenticated" class="rounded-xl px-3 py-2 text-slate-700 hover:bg-orange-50 hover:text-sport-primary" :to="{ name: 'wishlist' }">Wishlist</RouterLink>
                    <RouterLink v-if="auth.isAuthenticated" class="rounded-xl px-3 py-2 text-slate-700 hover:bg-orange-50 hover:text-sport-primary" :to="{ name: 'orders' }">Orders</RouterLink>
                    <RouterLink class="btn-soft !px-4 !py-2" :to="{ name: 'cart' }">Cart {{ cart.count ? `(${cart.count})` : '' }}</RouterLink>
                    <RouterLink v-if="!auth.isAuthenticated" class="btn-secondary !px-4 !py-2" :to="{ name: 'login' }">Login</RouterLink>
                    <RouterLink v-if="!auth.isAuthenticated" class="btn-primary !px-4 !py-2" :to="{ name: 'register' }">Register</RouterLink>
                    <RouterLink v-if="auth.isAuthenticated" class="btn-soft !px-4 !py-2" :to="{ name: 'profile' }">{{ auth.user?.name }}</RouterLink>
                    <button v-if="auth.isAuthenticated" class="rounded-xl px-3 py-2 text-slate-500 hover:bg-red-50 hover:text-red-600" @click="logout">Logout</button>
                    <a class="rounded-xl px-3 py-2 text-slate-500 hover:bg-slate-100" href="/admin/login">Admin</a>
                </div>
            </nav>
        </header>

        <RouterView />

        <footer class="mt-16 border-t border-slate-200 bg-white">
            <div class="container-page grid gap-8 py-10 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
                <div>
                    <h3 class="font-display text-2xl font-black text-sport-secondary">SportZone</h3>
                    <p class="mt-3 max-w-md text-slate-600">Modern sports equipment, training accessories, sportswear, and fitness essentials for everyday athletes.</p>
                </div>
                <div><strong>Shop</strong><p class="mt-3 text-slate-500">Football<br>Basketball<br>Running</p></div>
                <div><strong>Account</strong><p class="mt-3 text-slate-500">Wishlist<br>Cart<br>Orders</p></div>
                <div><strong>Support</strong><p class="mt-3 text-slate-500">Secure checkout<br>Product reviews<br>Fast service</p></div>
            </div>
        </footer>

        <div class="fixed right-4 top-24 z-50 grid gap-3">
            <button
                v-for="message in toast.messages"
                :key="message.id"
                class="max-w-sm rounded-2xl px-5 py-4 text-left font-bold shadow-2xl"
                :class="message.type === 'error' ? 'bg-red-600 text-white' : 'bg-sport-secondary text-white'"
                @click="toast.remove(message.id)"
            >
                {{ message.text }}
            </button>
        </div>
    </div>
</template>
