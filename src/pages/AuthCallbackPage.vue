<script setup>
import { onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const route = useRoute();
const router = useRouter();
const auth = useAuthStore();

onMounted(async () => {
    const token = route.query.token;
    const error = route.query.error;

    if (error) {
        router.push({ name: 'login', query: { error } });
        return;
    }

    if (token) {
        try {
            let user = null;
            if (route.query.user) {
                try {
                    user = JSON.parse(decodeURIComponent(route.query.user));
                } catch (e) {
                    // ignore parse error
                }
            }

            auth.persist({ token, user });
            router.push({ name: 'home' });
        } catch (e) {
            router.push({ name: 'login' });
        }
    } else {
        router.push({ name: 'login' });
    }
});
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-[#0F0F0F]">
        <div class="text-center">
            <div class="mx-auto mb-6 size-14 animate-spin rounded-full border-4 border-sport-border border-t-sport-primary"></div>
            <p class="font-display text-2xl font-black text-white">Signing you in...</p>
            <p class="mt-2 text-sport-muted">Please wait while we authenticate your account.</p>
        </div>
    </div>
</template>
