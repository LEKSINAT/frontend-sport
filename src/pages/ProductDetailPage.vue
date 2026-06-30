<script setup>
import { onMounted, reactive } from 'vue';
import { useRouter } from 'vue-router';
import LoadingState from '../components/LoadingState.vue';
import { useAuthStore } from '../stores/auth';
import { useCartStore } from '../stores/cart';
import { useCatalogStore } from '../stores/catalog';
import { useReviewStore } from '../stores/reviews';
import { useWishlistStore } from '../stores/wishlist';
import { money, productImage } from '../utils/product';

const props = defineProps({ id: [String, Number] });
const catalog = useCatalogStore();
const cart = useCartStore();
const wishlist = useWishlistStore();
const reviews = useReviewStore();
const auth = useAuthStore();
const router = useRouter();
const reviewForm = reactive({ rating: 5, comment: '' });

onMounted(() => catalog.loadProduct(props.id));

function requireAuth(callback) {
    if (!auth.isAuthenticated) {
        router.push({ name: 'login', query: { redirect: router.currentRoute.value.fullPath } });
        return;
    }

    callback();
}

async function submitReview() {
    await reviews.create({ product_id: catalog.product.id, ...reviewForm });
    reviewForm.rating = 5;
    reviewForm.comment = '';
    await catalog.loadProduct(catalog.product.id);
}
</script>

<template>
    <main class="container-page py-10">
        <LoadingState v-if="catalog.loading || !catalog.product" />
        <section v-else class="grid gap-8 lg:grid-cols-[1fr_.9fr]">
            <div class="card overflow-hidden">
                <img class="h-[520px] w-full object-cover" :src="productImage(catalog.product)" :alt="catalog.product.name">
            </div>
            <div class="card p-7">
                <span class="badge">{{ catalog.product.category?.name }}</span>
                <h1 class="mt-4 font-display text-4xl font-black tracking-tight text-sport-secondary">{{ catalog.product.name }}</h1>
                <p class="mt-4 leading-8 text-slate-600">{{ catalog.product.description }}</p>
                <div class="mt-6 flex flex-wrap items-center gap-4">
                    <strong class="text-4xl font-black text-sport-primary">{{ money(catalog.product.price) }}</strong>
                    <span class="rounded-full bg-slate-100 px-4 py-2 font-black text-slate-600">{{ catalog.product.stock }} in stock</span>
                    <span class="rounded-full bg-amber-50 px-4 py-2 font-black text-amber-600">★ {{ Number(catalog.product.reviews_avg_rating || 0).toFixed(1) }}</span>
                </div>
                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    <button class="btn-primary" :disabled="!catalog.product.stock" @click="requireAuth(() => cart.add(catalog.product.id))">Add to Cart</button>
                    <button class="btn-soft" @click="requireAuth(() => wishlist.add(catalog.product.id))">Add Wishlist</button>
                </div>
            </div>
        </section>

        <section v-if="catalog.product" class="mt-8 grid gap-8 lg:grid-cols-[.8fr_1.2fr]">
            <form class="card p-7" @submit.prevent="requireAuth(submitReview)">
                <span class="badge">Review</span>
                <h2 class="mt-3 font-display text-2xl font-black">Share your product feedback</h2>
                <select v-model="reviewForm.rating" class="field mt-5">
                    <option v-for="rating in [5,4,3,2,1]" :key="rating" :value="rating">{{ rating }} stars</option>
                </select>
                <textarea v-model="reviewForm.comment" class="field mt-4 min-h-32" placeholder="How did this gear perform?"></textarea>
                <button class="btn-primary mt-4">Submit Review</button>
            </form>
            <div class="card p-7">
                <span class="badge">Customer reviews</span>
                <div class="mt-5 grid gap-4">
                    <article v-for="review in catalog.product.reviews" :key="review.id" class="rounded-2xl bg-slate-50 p-5">
                        <div class="flex items-center justify-between">
                            <strong>{{ review.user?.name }}</strong>
                            <span class="font-black text-amber-500">★ {{ review.rating }}</span>
                        </div>
                        <p class="mt-2 text-slate-600">{{ review.comment || 'No comment left.' }}</p>
                    </article>
                    <p v-if="!catalog.product.reviews.length" class="text-slate-500">No reviews yet. Be the first brave whistle-blower.</p>
                </div>
            </div>
        </section>
    </main>
</template>
