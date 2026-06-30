<script setup>
import { onMounted, reactive } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { useCartStore } from '../stores/cart';
import { money } from '../utils/product';

const auth = useAuthStore();
const cart = useCartStore();
const router = useRouter();
const form = reactive({
    shipping_name: '',
    shipping_email: '',
    shipping_phone: '',
    shipping_address: '',
    notes: '',
});

onMounted(async () => {
    await cart.load();
    form.shipping_name = auth.user?.name || '';
    form.shipping_email = auth.user?.email || '';
    form.shipping_phone = auth.user?.phone || '';
    form.shipping_address = auth.user?.address || '';
});

async function submit() {
    await cart.checkout(form);
    router.push({ name: 'orders' });
}
</script>

<template>
    <main class="container-page grid gap-8 py-10 lg:grid-cols-[1fr_360px]">
        <form class="card p-8" @submit.prevent="submit">
            <span class="badge">Checkout</span>
            <h1 class="section-title mt-3">Shipping details</h1>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <input v-model="form.shipping_name" class="field" placeholder="Full name" required>
                <input v-model="form.shipping_email" class="field" type="email" placeholder="Email" required>
                <input v-model="form.shipping_phone" class="field" placeholder="Phone" required>
                <textarea v-model="form.shipping_address" class="field min-h-28 sm:col-span-2" placeholder="Address" required></textarea>
                <textarea v-model="form.notes" class="field min-h-24 sm:col-span-2" placeholder="Notes"></textarea>
            </div>
            <button class="btn-primary mt-6" :disabled="!cart.items.length">Place Order</button>
        </form>
        <aside class="card h-max p-6">
            <h2 class="font-display text-2xl font-black">Cart total</h2>
            <p class="mt-4 text-slate-500">{{ cart.items.length }} items</p>
            <strong class="mt-2 block text-3xl text-sport-primary">{{ money(cart.total) }}</strong>
        </aside>
    </main>
</template>
