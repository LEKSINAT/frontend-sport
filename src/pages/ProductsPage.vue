<script setup>
import { onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import ProductCard from '../components/ProductCard.vue';
import LoadingState from '../components/LoadingState.vue';
import EmptyState from '../components/EmptyState.vue';
import { useCatalogStore } from '../stores/catalog';

const catalog = useCatalogStore();
const route = useRoute();
const router = useRouter();

onMounted(async () => {
    catalog.filters.search = route.query.search || '';
    catalog.filters.category_id = route.query.category_id || '';
    catalog.filters.page = Number(route.query.page || 1);
    await catalog.loadCategories();
    await catalog.loadProducts();
});

watch(() => route.query, async (query) => {
    catalog.filters.search = query.search || '';
    catalog.filters.category_id = query.category_id || '';
    catalog.filters.page = Number(query.page || 1);
    await catalog.loadProducts();
});

function applyFilters() {
    router.push({
        name: 'products',
        query: {
            search: catalog.filters.search || undefined,
            category_id: catalog.filters.category_id || undefined,
            page: 1,
        },
    });
}

function changePage(page) {
    router.push({ name: 'products', query: { ...route.query, page } });
}
</script>

<template>
    <main class="container-page py-10">
        <div class="mb-8">
            <span class="badge">Catalog</span>
            <h1 class="section-title mt-3">Sports equipment and accessories</h1>
        </div>

        <form class="card mb-8 grid gap-4 p-5 md:grid-cols-[1fr_260px_auto]" @submit.prevent="applyFilters">
            <input v-model="catalog.filters.search" class="field" placeholder="Search products, equipment, sportswear...">
            <select v-model="catalog.filters.category_id" class="field" @change="applyFilters">
                <option value="">All categories</option>
                <option v-for="category in catalog.categories" :key="category.id" :value="category.id">{{ category.name }}</option>
            </select>
            <button class="btn-primary">Search</button>
        </form>

        <LoadingState v-if="catalog.loading" />
        <EmptyState v-else-if="!catalog.products.length" title="No products found" text="Try another search or category. Tiny catalog goblin may be hiding them.">
            <button class="btn-primary mt-5" @click="catalog.filters.search = ''; catalog.filters.category_id = ''; applyFilters()">Reset Filters</button>
        </EmptyState>
        <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <ProductCard v-for="product in catalog.products" :key="product.id" :product="product" />
        </div>

        <div v-if="catalog.pagination?.last_page > 1" class="mt-8 flex flex-wrap justify-center gap-2">
            <button
                v-for="page in catalog.pagination.last_page"
                :key="page"
                class="rounded-xl px-4 py-2 font-black"
                :class="page === catalog.pagination.current_page ? 'bg-sport-primary text-white' : 'bg-white text-slate-700'"
                @click="changePage(page)"
            >
                {{ page }}
            </button>
        </div>
    </main>
</template>
