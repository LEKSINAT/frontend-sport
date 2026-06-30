<script setup>
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { useCartStore } from '../stores/cart';
import { useWishlistStore } from '../stores/wishlist';
import { money, productImage } from '../utils/product';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const auth = useAuthStore();
const cart = useCartStore();
const wishlist = useWishlistStore();
const router = useRouter();

function requireAuth(callback) {
    if (!auth.isAuthenticated) {
        router.push({ name: 'login', query: { redirect: router.currentRoute.value.fullPath } });
        return;
    }

    callback();
}
</script>

<template>
    <article class="card group overflow-hidden">
        <RouterLink :to="{ name: 'product.show', params: { id: product.id } }" class="block">
            <div class="relative h-56 overflow-hidden bg-slate-100">
                <img class="h-full w-full object-cover transition duration-500 group-hover:scale-105" :src="productImage(product)" :alt="product.name">
                <span class="badge absolute left-4 top-4">{{ product.category?.name }}</span>
            </div>
        </RouterLink>
        <div class="space-y-4 p-5">
            <div>
                <RouterLink :to="{ name: 'product.show', params: { id: product.id } }" class="font-display text-xl font-black text-sport-secondary hover:text-sport-primary">
                    {{ product.name }}
                </RouterLink>
                <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500">{{ product.description }}</p>
            </div>
            <div class="flex items-center justify-between">
                <strong class="text-2xl font-black text-sport-primary">{{ money(product.price) }}</strong>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-600">{{ product.stock }} in stock</span>
            </div>
            <div class="flex items-center gap-2 text-sm text-sport-primary">
                <span>★★★★★</span>
                <span class="font-bold text-slate-500">{{ Number(product.reviews_avg_rating || 0).toFixed(1) }} ({{ product.reviews_count || 0 }})</span>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <button class="btn-primary !px-3 !py-2" :disabled="!product.stock" @click="requireAuth(() => cart.add(product.id))">Add Cart</button>
                <button class="btn-soft !px-3 !py-2" @click="requireAuth(() => wishlist.add(product.id))">Wishlist</button>
            </div>
        </div>
    </article>
</template>
