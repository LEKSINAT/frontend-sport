import { defineStore } from 'pinia';
import { api, getErrorMessage, setAuthToken } from '../services/api';
import { useToastStore } from './toast';

const TOKEN_KEY = 'sportzone_token';
const USER_KEY = 'sportzone_user';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        token: localStorage.getItem(TOKEN_KEY),
        user: JSON.parse(localStorage.getItem(USER_KEY) || 'null'),
        loading: false,
    }),
    getters: {
        isAuthenticated: (state) => Boolean(state.token),
        googleAuthUrl: () => {
            const base = import.meta.env.VITE_API_BASE_URL?.replace('/api', '') || 'http://localhost:8000';
            return `${base}/auth/google`;
        },
        telegramConnected: (state) => Boolean(state.user?.telegram_chat_id),
    },
    actions: {
        bootstrap() {
            setAuthToken(this.token);
        },
        persist(payload) {
            this.token = payload.token;
            this.user = payload.user;
            localStorage.setItem(TOKEN_KEY, payload.token);
            localStorage.setItem(USER_KEY, JSON.stringify(payload.user));
            setAuthToken(payload.token);
        },
        async register(form) {
            this.loading = true;
            try {
                const { data } = await api.post('/register', form);
                this.persist(data);
                useToastStore().push('Welcome to SportZone.');
            } catch (error) {
                useToastStore().push(getErrorMessage(error), 'error');
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async login(form) {
            this.loading = true;
            try {
                const { data } = await api.post('/login', form);
                this.persist(data);
                useToastStore().push('Login successful.');
            } catch (error) {
                useToastStore().push(getErrorMessage(error), 'error');
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async logout() {
            if (this.token) {
                await api.post('/logout').catch(() => {});
            }

            this.token = null;
            this.user = null;
            localStorage.removeItem(TOKEN_KEY);
            localStorage.removeItem(USER_KEY);
            setAuthToken(null);
            useToastStore().push('Logged out.');
        },
        async fetchProfile() {
            if (!this.token) return;

            const { data } = await api.get('/profile');
            this.user = data;
            localStorage.setItem(USER_KEY, JSON.stringify(data));
        },
        async updateProfile(form) {
            const { data } = await api.put('/profile', form);
            this.user = data;
            localStorage.setItem(USER_KEY, JSON.stringify(data));
            useToastStore().push('Profile updated.');
        },
        async updatePassword(form) {
            await api.put('/change-password', form);
            useToastStore().push('Password updated.');
        },
        async telegramGenerateCode() {
            const { data } = await api.post('/telegram/generate-code');
            return data;
        },
        async telegramConnect(chatId) {
            await api.post('/telegram/connect', { telegram_chat_id: chatId });
            await this.fetchProfile();
            useToastStore().push('Telegram connected successfully.');
        },
        async telegramDisconnect() {
            await api.post('/telegram/disconnect');
            this.user.telegram_chat_id = null;
            localStorage.setItem(USER_KEY, JSON.stringify(this.user));
            useToastStore().push('Telegram disconnected.');
        },
        async telegramStatus() {
            const { data } = await api.get('/telegram/status');
            return data;
        },
    },
});
