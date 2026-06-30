<script setup>
import { onMounted } from 'vue';
import ProductCard from '../components/ProductCard.vue';
import LoadingState from '../components/LoadingState.vue';
import { useCatalogStore } from '../stores/catalog';

const catalog = useCatalogStore();

onMounted(async () => {
    await Promise.all([
        catalog.loadCategories(),
        catalog.loadProducts({ page: 1 }),
    ]);
});
</script>

<template>
    <main>
        <section class="relative overflow-hidden bg-gradient-to-b from-white via-slate-50 to-white py-24">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(239,68,68,0.05),rgba(0,0,0,0))] opacity-40"></div>
            <div class="container-page relative">
                <div class="grid gap-12 md:grid-cols-2 md:items-center">
                    <div>
                        <div class="inline-block mb-6">
                            <span class="badge !bg-red-50 !text-sport-primary">🏆 Premium Sports Gear</span>
                        </div>
                        <h1 class="font-display text-5xl md:text-6xl font-black leading-tight tracking-tight text-slate-900 mb-6">
                            <span class="text-sport-primary">Perform.</span> Win. Dominate.
                        </h1>
                        <p class="text-lg text-slate-600 leading-8 mb-8 max-w-xl">Equip yourself with professional-grade sports equipment designed for champions. From football to fitness, we have everything to elevate your game.</p>
                        <div class="flex flex-wrap gap-4">
                            <RouterLink class="btn-primary" :to="{ name: 'products' }">Shop Now</RouterLink>
                            <RouterLink class="btn-soft" :to="{ name: 'register' }">Join Elite</RouterLink>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-sport-primary to-red-600 rounded-3xl blur-2xl opacity-10"></div>
                        <div class="relative bg-gradient-to-br from-slate-50 to-white rounded-3xl p-8 border border-slate-200 shadow-xl">
                            <div class="grid grid-cols-3 gap-4 mb-6">
                                <div class="bg-red-50 rounded-2xl p-4 text-center border border-red-200">
                                    <div class="text-3xl font-black text-sport-primary">7</div>
                                    <div class="text-xs font-bold text-slate-600 mt-2">Sport Types</div>
                                </div>
                                <div class="bg-red-50 rounded-2xl p-4 text-center border border-red-200">
                                    <div class="text-3xl font-black text-sport-primary">24/7</div>
                                    <div class="text-xs font-bold text-slate-600 mt-2">Open Store</div>
                                </div>
                                <div class="bg-red-50 rounded-2xl p-4 text-center border border-red-200">
                                    <div class="text-3xl font-black text-sport-primary">⚡</div>
                                    <div class="text-xs font-bold text-slate-600 mt-2">Fast Ship</div>
                                </div>
                            </div>
                            <div class="bg-slate-100 rounded-2xl p-4 text-center border border-slate-200">
                                <p class="text-sm text-slate-700">Premium athletic gear for serious athletes</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container-page py-20">
            <div class="mb-10 flex items-end justify-between gap-4">
                <div>
                    <span class="badge bg-red-50 text-sport-primary">Categories</span>
                    <h2 class="section-title mt-4 text-slate-900">Choose Your Sport</h2>
                </div>
                <RouterLink class="btn-soft hidden md:inline-flex" :to="{ name: 'products' }">View All →</RouterLink>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <RouterLink
                    v-for="category in catalog.categories"
                    :key="category.id"
                    class="card p-6 transition hover:-translate-y-1 hover:border-sport-primary group cursor-pointer"
                    :to="{ name: 'products', query: { category_id: category.id } }"
                >
                    <span class="text-4xl block mb-4">🏅</span>
                    <h3 class="mt-2 font-display text-xl font-black text-slate-900 group-hover:text-sport-primary transition">{{ category.name }}</h3>
                    <p class="mt-2 text-sm text-slate-500">{{ category.products_count }} products</p>
                </RouterLink>
            </div>
        </section>

        <section class="container-page pb-20">
            <div class="mb-10">
                <span class="badge bg-red-50 text-sport-primary">Featured</span>
                <h2 class="section-title mt-4 text-slate-900">Top Performers</h2>
            </div>
            <LoadingState v-if="catalog.loading" />
            <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <ProductCard v-for="product in catalog.featuredProducts" :key="product.id" :product="product" />
            </div>
        </section>

        <section class="container-page grid gap-6 pb-20 lg:grid-cols-2">
            <div class="card p-8">
                <span class="badge bg-red-50 text-sport-primary">New arrivals</span>
                <h2 class="section-title mt-4 text-slate-900">Latest Gear</h2>
                <div class="mt-8 space-y-3">
                    <RouterLink v-for="product in catalog.newArrivals" :key="product.id" class="flex items-center justify-between rounded-xl bg-slate-50 p-4 font-bold hover:bg-red-50 hover:text-sport-primary transition border border-slate-200" :to="{ name: 'product.show', params: { id: product.id } }">
                        <span class="text-slate-700">{{ product.name }}</span><span class="text-sport-primary font-black">${{ Number(product.price).toFixed(2) }}</span>
                    </RouterLink>
                </div>
            </div>
            <div class="card p-8">
                <span class="badge bg-red-50 text-sport-primary">Customer reviews</span>
                <h2 class="section-title mt-4 text-slate-900">Athletes Love Us</h2>
                <div class="mt-8 grid gap-4">
                    <blockquote class="rounded-xl bg-slate-50 p-5 text-slate-600 border border-slate-200">
                        <span class="text-sport-primary font-black text-xl mb-2 block">★★★★★</span>
                        "Premium quality and lightning fast delivery!" 
                        <strong class="block pt-3 text-slate-900">— Alex</strong>
                    </blockquote>
                    <blockquote class="rounded-xl bg-slate-50 p-5 text-slate-600 border border-slate-200">
                        <span class="text-sport-primary font-black text-xl mb-2 block">★★★★★</span>
                        "Best sports equipment I've ever used." 
                        <strong class="block pt-3 text-slate-900">— Jordan</strong>
                    </blockquote>
                </div>
            </div>
        </section>

        <section class="container-page pb-20">
            <div class="rounded-3xl bg-gradient-to-r from-sport-primary to-red-600 p-8 md:p-12 text-white md:flex md:items-center md:justify-between border border-red-500/30">
                <div>
                    <span class="font-black uppercase tracking-wider text-red-100">Elite collection</span>
                    <h2 class="font-display text-3xl md:text-4xl font-black mt-3">Champion's Equipment.</h2>
                </div>
                <RouterLink class="btn-secondary mt-6 md:mt-0" :to="{ name: 'products' }">Explore Now →</RouterLink>
            </div>
        </section>
    </main>
</template>
