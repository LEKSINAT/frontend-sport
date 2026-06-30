import { defineStore } from 'pinia';
import { api, getErrorMessage } from '../services/api';
import { useToastStore } from './toast';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: [],
        total: 0,
        loading: false,
    }),
    getters: {
        count: (state) => state.items.reduce((sum, item) => sum + Number(item.quantity), 0),
    },
    actions: {
        async load() {
            this.loading = true;
            try {
                const { data } = await api.get('/cart');
                this.items = data.items;
                this.total = data.total;
            } finally {
                this.loading = false;
            }
        },
        async add(productId, quantity = 1) {
            try {
                await api.post('/cart', { product_id: productId, quantity });
                await this.load();
                useToastStore().push('Added to cart.');
            } catch (error) {
                useToastStore().push(getErrorMessage(error), 'error');
                throw error;
            }
        },
        async update(item, quantity) {
            await api.put(`/cart/${item.id}`, { quantity });
            await this.load();
        },
        async remove(item) {
            await api.delete(`/cart/${item.id}`);
            await this.load();
            useToastStore().push('Removed from cart.');
        },
        async checkout(form) {
            const { data } = await api.post('/checkout', form);
            await this.load();
            useToastStore().push(`Order #${data.id} created.`);
            return data;
        },
    },
});
