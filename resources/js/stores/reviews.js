import { defineStore } from 'pinia';
import { api, getErrorMessage } from '../services/api';
import { useToastStore } from './toast';

export const useReviewStore = defineStore('reviews', {
    actions: {
        async create(form) {
            try {
                await api.post('/reviews', form);
                useToastStore().push('Review saved.');
            } catch (error) {
                useToastStore().push(getErrorMessage(error), 'error');
                throw error;
            }
        },
    },
});
