<script setup>
import { onMounted } from 'vue';
import ProductCard from '../components/ProductCard.vue';
import EmptyState from '../components/EmptyState.vue';
import LoadingState from '../components/LoadingState.vue';
import { useWishlistStore } from '../stores/wishlist';

const wishlist = useWishlistStore();

onMounted(() => wishlist.load());
</script>

<template>
    <main class="container-page py-10">
        <div class="mb-8">
            <span class="badge">Wishlist</span>
            <h1 class="section-title mt-3">Saved sport gear</h1>
        </div>
        <LoadingState v-if="wishlist.loading" />
        <EmptyState v-else-if="!wishlist.items.length" title="Wishlist is empty" text="Save products you want to revisit before game day.">
            <RouterLink class="btn-primary mt-5" :to="{ name: 'products' }">Browse Products</RouterLink>
        </EmptyState>
        <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div v-for="item in wishlist.items" :key="item.id" class="space-y-3">
                <ProductCard :product="item.product" />
                <button class="btn-soft w-full" @click="wishlist.remove(item)">Remove from Wishlist</button>
            </div>
        </div>
    </main>
</template>
