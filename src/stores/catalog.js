import { defineStore } from 'pinia';
import { api, getErrorMessage } from '../services/api';
import { useToastStore } from './toast';

export const useCatalogStore = defineStore('catalog', {
    state: () => ({
        categories: [],
        products: [],
        product: null,
        pagination: null,
        filters: {
            search: '',
            category_id: '',
            page: 1,
        },
        loading: false,
    }),
    getters: {
        featuredProducts: (state) => state.products.slice(0, 4),
        newArrivals: (state) => state.products.slice(0, 4),
        bestSellers: (state) => [...state.products].sort((a, b) => (b.reviews_avg_rating || 0) - (a.reviews_avg_rating || 0)).slice(0, 4),
    },
    actions: {
        async loadCategories() {
            const { data } = await api.get('/categories');
            this.categories = data;
        },
        async loadProducts(params = {}) {
            this.loading = true;

            try {
                const { data } = await api.get('/products', {
                    params: { ...this.filters, ...params },
                });

                this.products = data.data;
                this.pagination = {
                    current_page: data.current_page,
                    last_page: data.last_page,
                    total: data.total,
                    from: data.from,
                    to: data.to,
                };
                this.filters.page = data.current_page;
            } catch (error) {
                useToastStore().push(getErrorMessage(error), 'error');
            } finally {
                this.loading = false;
            }
        },
        async loadProduct(id) {
            this.loading = true;

            try {
                const { data } = await api.get(`/products/${id}`);
                this.product = data;
            } catch (error) {
                useToastStore().push(getErrorMessage(error), 'error');
                throw error;
            } finally {
                this.loading = false;
            }
        },
    },
});
