import { defineStore } from 'pinia';
import { api, getErrorMessage } from '../services/api';
import { useToastStore } from './toast';

export const useWishlistStore = defineStore('wishlist', {
    state: () => ({
        items: [],
        loading: false,
    }),
    actions: {
        async load() {
            this.loading = true;
            try {
                const { data } = await api.get('/wishlist');
                this.items = data;
            } finally {
                this.loading = false;
            }
        },
        async add(productId) {
            try {
                await api.post('/wishlist', { product_id: productId });
                await this.load();
                useToastStore().push('Saved to wishlist.');
            } catch (error) {
                useToastStore().push(getErrorMessage(error), 'error');
            }
        },
        async remove(item) {
            await api.delete(`/wishlist/${item.id}`);
            await this.load();
            useToastStore().push('Removed from wishlist.');
        },
    },
});
