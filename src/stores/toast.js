import { defineStore } from 'pinia';

export const useToastStore = defineStore('toast', {
    state: () => ({
        messages: [],
    }),
    actions: {
        push(text, type = 'success') {
            const id = Date.now() + Math.random();
            this.messages.push({ id, text, type });
            setTimeout(() => this.remove(id), 3200);
        },
        remove(id) {
            this.messages = this.messages.filter((message) => message.id !== id);
        },
    },
});
