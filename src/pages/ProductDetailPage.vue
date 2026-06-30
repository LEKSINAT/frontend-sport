<script setup>
import { onMounted, reactive, ref } from 'vue';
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
const hoverRating = ref(0);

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

function setRating(val) {
    reviewForm.rating = val;
}
</script>

<template>
    <main class="container-page py-10">
        <LoadingState v-if="catalog.loading || !catalog.product" />

        <template v-else>
            <!-- Product Detail -->
            <section class="grid gap-8 lg:grid-cols-[1fr_.9fr]">
                <div class="overflow-hidden rounded-3xl border border-sport-border bg-sport-surface shadow-2xl shadow-black/40">
                    <div class="relative">
                        <img class="h-[520px] w-full object-cover" :src="productImage(catalog.product)" :alt="catalog.product.name">
                        <div class="absolute inset-0 bg-gradient-to-t from-sport-surface/40 to-transparent"></div>
                        <span class="badge absolute left-6 top-6">{{ catalog.product.category?.name }}</span>
                    </div>
                </div>
                <div class="rounded-3xl border border-sport-border bg-sport-surface p-8 shadow-2xl shadow-black/40">
                    <h1 class="font-display text-4xl font-black tracking-tight text-sport-secondary">{{ catalog.product.name }}</h1>
                    <div class="mt-4 flex items-center gap-3">
                        <div class="flex gap-1 text-sport-primary">
                            <svg v-for="i in 5" :key="i" class="size-5" :class="i <= Math.round(Number(catalog.product.reviews_avg_rating || 0)) ? 'fill-current' : 'fill-none stroke-current opacity-30'" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <span class="text-sm font-bold text-sport-muted">{{ Number(catalog.product.reviews_avg_rating || 0).toFixed(1) }} ({{ catalog.product.reviews_count || 0 }} reviews)</span>
                    </div>
                    <p class="mt-6 leading-8 text-sport-muted">{{ catalog.product.description }}</p>
                    <div class="mt-8 flex flex-wrap items-baseline gap-4">
                        <strong class="font-display text-5xl font-black text-sport-primary">{{ money(catalog.product.price) }}</strong>
                        <span class="rounded-full border border-sport-border bg-white/5 px-4 py-2 text-sm font-black text-sport-muted">{{ catalog.product.stock }} in stock</span>
                    </div>
                    <div class="mt-8 grid gap-3 sm:grid-cols-2">
                        <button class="btn-primary text-lg" :disabled="!catalog.product.stock" @click="requireAuth(() => cart.add(catalog.product.id))">Add to Cart</button>
                        <button class="btn-secondary text-lg" @click="requireAuth(() => wishlist.add(catalog.product.id))">Add to Wishlist</button>
                    </div>
                </div>
            </section>

            <!-- Reviews Section -->
            <section class="mt-8 grid gap-8 lg:grid-cols-[.8fr_1.2fr]">
                <!-- Review Form -->
                <form class="rounded-3xl border border-sport-border bg-sport-surface p-8 shadow-2xl shadow-black/40" @submit.prevent="requireAuth(submitReview)">
                    <span class="section-subtitle">Review</span>
                    <h2 class="mt-2 font-display text-2xl font-black text-sport-secondary">Rate this product</h2>
                    <p class="mt-1 text-sm text-sport-muted">Share your experience with the community.</p>

                    <!-- Interactive Star Rating -->
                    <div class="mt-6">
                        <p class="mb-3 text-sm font-bold text-sport-muted">Your rating</p>
                        <div class="flex gap-1">
                            <button
                                v-for="star in 5"
                                :key="star"
                                type="button"
                                class="transition-all duration-150 hover:scale-110"
                                @click="setRating(star)"
                                @mouseenter="hoverRating = star"
                                @mouseleave="hoverRating = 0"
                            >
                                <svg class="size-10" :class="star <= (hoverRating || reviewForm.rating) ? 'text-sport-primary' : 'text-sport-muted/30'" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </button>
                            <span class="ml-2 self-center text-sm font-bold" :class="hoverRating || reviewForm.rating ? 'text-sport-primary' : 'text-sport-muted'">
                                {{ hoverRating || reviewForm.rating }}/5
                            </span>
                        </div>
                    </div>

                    <textarea v-model="reviewForm.comment" class="field mt-6 min-h-32" placeholder="How did this gear perform? Share details about quality, comfort, durability..." maxlength="1000"></textarea>
                    <div class="mt-2 flex items-center justify-between">
                        <span class="text-xs text-sport-muted">{{ reviewForm.comment.length }}/1000</span>
                    </div>
                    <button class="btn-primary mt-4 w-full" :disabled="!reviewForm.rating">
                        <svg class="mr-2 size-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        Submit Review
                    </button>
                </form>

                <!-- Reviews List -->
                <div class="rounded-3xl border border-sport-border bg-sport-surface p-8 shadow-2xl shadow-black/40">
                    <div class="flex items-center justify-between">
                        <span class="section-subtitle">Reviews</span>
                        <span class="rounded-full bg-orange-500/10 px-3 py-1 text-xs font-black text-sport-primary">{{ catalog.product.reviews?.length || 0 }} total</span>
                    </div>
                    <div class="mt-6 grid gap-4">
                        <article
                            v-for="review in catalog.product.reviews"
                            :key="review.id"
                            class="rounded-2xl border border-sport-border bg-white/5 p-5 transition hover:border-sport-primary/20"
                        >
                            <div class="flex items-start justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-10 items-center justify-center rounded-full bg-gradient-to-br from-sport-primary to-orange-600 text-sm font-black text-white shadow-lg shadow-orange-500/10">
                                        {{ (review.user?.name || 'U')[0].toUpperCase() }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-sport-secondary">{{ review.user?.name }}</p>
                                        <div class="flex gap-0.5 text-sport-primary">
                                            <svg v-for="i in 5" :key="i" class="size-4" :class="i <= review.rating ? 'fill-current' : 'fill-none stroke-current opacity-30'" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-4 leading-7 text-sport-muted">{{ review.comment || 'No comment left.' }}</p>
                        </article>
                        <p v-if="!catalog.product.reviews?.length" class="py-8 text-center text-sport-muted">
                            <span class="block text-3xl mb-4">💬</span>
                            No reviews yet. Be the first to share your experience!
                        </p>
                    </div>
                </div>
            </section>
        </template>
    </main>
</template>
