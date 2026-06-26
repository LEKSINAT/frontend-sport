<script setup>
import { onMounted } from 'vue';
import ProductCard from '../components/ProductCard.vue';
import LoadingState from '../components/LoadingState.vue';
import { useCatalogStore } from '../stores/catalog';

const catalog = useCatalogStore();

const productImages = [
    '/images/products/runner-pro-shoes.svg',
    '/images/products/dry-fit-t-shirt.svg',
    '/images/products/sport-water-bottle.svg',
    '/images/products/gym-backpack.svg',
    '/images/products/training-hoodie.svg',
    '/images/products/street-classic-sneakers.svg',
];

const getCategoryImage = (index) => {
    return productImages[index % productImages.length];
};

onMounted(async () => {
    await Promise.all([
        catalog.loadCategories(),
        catalog.loadProducts({ page: 1 }),
    ]);
});
</script>

<template>
    <main>
        <section class="relative overflow-hidden bg-sport-secondary text-white">
            <div class="absolute inset-0 bg-[url('/images/football-stadium-hero.svg')] bg-cover bg-center opacity-25"></div>
            <div class="container-page relative grid gap-10 py-20 md:grid-cols-[1.2fr_.8fr] md:items-center">
                <div>
                    <span class="badge !bg-white/10 !text-white">Sport equipment & accessories</span>
                    <h1 class="mt-6 font-display text-5xl font-black leading-tight tracking-tight md:text-7xl">Train harder. Play louder. Gear up at SportZone.</h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-200">Shop football, basketball, volleyball, running, fitness equipment, sportswear, and gym accessories in one fast, mobile-friendly store.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <RouterLink class="btn-primary" :to="{ name: 'products' }">Shop Products</RouterLink>
                        <RouterLink class="btn-soft" :to="{ name: 'register' }">Create Account</RouterLink>
                    </div>
                </div>
                <div class="card bg-white/10 p-6 backdrop-blur">
                    <img class="rounded-[1.5rem] w-full h-64 object-cover" :src="'/images/products/runner-pro-shoes.svg'" alt="Sport gear">
                    <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                        <div class="rounded-2xl bg-white/10 p-4 flex flex-col items-center justify-center">
                            <img class="w-8 h-8 mb-2" :src="'/images/products/dry-fit-t-shirt.svg'" alt="Categories">
                            <strong class="block text-2xl">7</strong>
                            <span class="text-xs font-bold text-slate-300">Categories</span>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 flex flex-col items-center justify-center">
                            <img class="w-8 h-8 mb-2" :src="'/images/products/sport-water-bottle.svg'" alt="Shopping">
                            <strong class="block text-2xl">24/7</strong>
                            <span class="text-xs font-bold text-slate-300">Shopping</span>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4 flex flex-col items-center justify-center">
                            <img class="w-8 h-8 mb-2" :src="'/images/products/training-hoodie.svg'" alt="Checkout">
                            <strong class="block text-2xl">Fast</strong>
                            <span class="text-xs font-bold text-slate-300">Checkout</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container-page py-14">
            <div class="mb-7 flex items-end justify-between gap-4">
                <div>
                    <span class="badge">Categories</span>
                    <h2 class="section-title mt-3">Shop by sport</h2>
                </div>
                <RouterLink class="btn-soft hidden md:inline-flex" :to="{ name: 'products' }">Browse All</RouterLink>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <RouterLink
                    v-for="(category, index) in catalog.categories"
                    :key="category.id"
                    class="card p-5 transition hover:-translate-y-1 hover:border-orange-200"
                    :to="{ name: 'products', query: { category_id: category.id } }"
                >
                    <img 
                        class="w-16 h-16 object-contain mx-auto"
                        :src="getCategoryImage(index)"
                        :alt="category.name"
                    >
                    <h3 class="mt-4 font-display text-xl font-black">{{ category.name }}</h3>
                    <p class="mt-2 text-sm text-slate-500">{{ category.products_count }} products ready to play.</p>
                </RouterLink>
            </div>
        </section>

        <section class="container-page pb-14">
            <div class="mb-7">
                <span class="badge">Featured</span>
                <h2 class="section-title mt-3">Crowd favorite gear</h2>
            </div>
            <LoadingState v-if="catalog.loading" />
            <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <ProductCard v-for="product in catalog.featuredProducts" :key="product.id" :product="product" />
            </div>
        </section>

        <section class="container-page grid gap-6 pb-14 lg:grid-cols-2">
            <div class="card p-8">
                <span class="badge">New arrivals</span>
                <h2 class="section-title mt-3">Fresh drops for fresh goals</h2>
                <div class="mt-6 space-y-4">
                    <RouterLink v-for="product in catalog.newArrivals" :key="product.id" class="flex items-center justify-between rounded-2xl bg-slate-50 p-4 font-bold hover:text-sport-primary" :to="{ name: 'product.show', params: { id: product.id } }">
                        <span>{{ product.name }}</span><span>${{ Number(product.price).toFixed(2) }}</span>
                    </RouterLink>
                </div>
            </div>
            <div class="card p-8">
                <span class="badge">Customer reviews</span>
                <h2 class="section-title mt-3">Athletes say it feels right</h2>
                <div class="mt-6 grid gap-4">
                    <blockquote class="rounded-2xl bg-slate-50 p-5 text-slate-600">“Checkout was smooth and the running gear fits perfectly.” <strong class="block pt-3 text-sport-secondary">- Dara</strong></blockquote>
                    <blockquote class="rounded-2xl bg-slate-50 p-5 text-slate-600">“The product cards are huge, clear, and dangerously tempting.” <strong class="block pt-3 text-sport-secondary">- Lina</strong></blockquote>
                </div>
            </div>
        </section>

        <section class="container-page pb-16">
            <div class="rounded-[2rem] bg-sport-primary p-8 text-white md:flex md:items-center md:justify-between">
                <div>
                    <span class="font-black uppercase tracking-wide">Best sellers</span>
                    <h2 class="font-display text-3xl font-black">Build your kit before the whistle.</h2>
                </div>
                <RouterLink class="btn-secondary mt-5 md:mt-0" :to="{ name: 'products' }">View Best Sellers</RouterLink>
            </div>
        </section>
    </main>
</template>
