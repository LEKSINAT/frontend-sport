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
    <article class="group overflow-hidden rounded-3xl border border-sport-border bg-sport-surface shadow-2xl shadow-black/40 transition-all duration-500 hover:-translate-y-1 hover:border-sport-primary/30 hover:shadow-orange-500/10">
        <RouterLink :to="{ name: 'product.show', params: { id: product.id } }" class="block">
            <div class="relative h-56 overflow-hidden bg-[#0A0A0F]">
                <img class="h-full w-full object-cover transition duration-700 group-hover:scale-110" :src="productImage(product)" :alt="product.name">
                <div class="absolute inset-0 bg-gradient-to-t from-sport-surface/50 to-transparent"></div>
                <span class="badge absolute left-4 top-4">{{ product.category?.name }}</span>
                <div v-if="product.stock > 0 && product.stock <= 5" class="absolute right-4 top-4 rounded-full bg-amber-500 px-3 py-1 text-xs font-black text-black">Low Stock</div>
            </div>
        </RouterLink>
        <div class="space-y-4 p-5">
            <div>
                <RouterLink :to="{ name: 'product.show', params: { id: product.id } }" class="font-display text-xl font-black text-sport-secondary transition-colors duration-300 hover:text-sport-primary">
                    {{ product.name }}
                </RouterLink>
                <p class="mt-2 line-clamp-2 text-sm leading-6 text-sport-muted">{{ product.description }}</p>
            </div>
            <div class="flex items-center justify-between">
                <strong class="text-2xl font-black text-sport-primary">{{ money(product.price) }}</strong>
                <span class="rounded-full bg-white/5 px-3 py-1 text-xs font-black text-sport-muted">{{ product.stock }} in stock</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="flex gap-0.5 text-sport-primary">
                    <svg v-for="i in 5" :key="i" class="size-4" :class="i <= Math.round(Number(product.reviews_avg_rating || 0)) ? 'fill-current' : 'fill-none stroke-current opacity-30'" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
                <span class="font-bold text-sport-muted text-xs">({{ product.reviews_count || 0 }})</span>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <button class="btn-primary !px-3 !py-2 text-sm" :disabled="!product.stock" @click="requireAuth(() => cart.add(product.id))">Add to Cart</button>
                <button class="btn-soft !px-3 !py-2 text-sm" @click="requireAuth(() => wishlist.add(product.id))">
                    <svg class="mr-1.5 size-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    Save
                </button>
            </div>
        </div>
    </article>
</template>
