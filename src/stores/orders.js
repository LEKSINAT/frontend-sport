import { defineStore } from 'pinia';
import { api } from '../services/api';

export const useOrderStore = defineStore('orders', {
    state: () => ({
        orders: [],
        current: null,
        loading: false,
    }),
    actions: {
        async load() {
            this.loading = true;
            try {
                const { data } = await api.get('/orders');
                this.orders = data;
            } finally {
                this.loading = false;
            }
        },
        async show(id) {
            const { data } = await api.get(`/orders/${id}`);
            this.current = data;
        },
    },
});
