<script setup>
import { reactive, ref, onMounted } from 'vue';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const profile = reactive({
    name: auth.user?.name || '',
    phone: auth.user?.phone || '',
    address: auth.user?.address || '',
});
const password = reactive({
    current_password: '',
    password: '',
});

const telegramCode = ref(null);
const botLink = ref('');
const deepLink = ref('');
const botUsername = ref('');
const loadingTelegram = ref(false);
const copied = ref(false);

onMounted(async () => {
    if (auth.isAuthenticated) {
        try {
            const status = await auth.telegramStatus();
            if (status.connected) {
                telegramCode.value = 'CONNECTED';
            }
        } catch (e) {
            // ignore
        }
    }
});

async function saveProfile() {
    await auth.updateProfile(profile);
}

async function savePassword() {
    await auth.updatePassword(password);
    password.current_password = '';
    password.password = '';
}

async function generateTelegramCode() {
    loadingTelegram.value = true;
    try {
        const data = await auth.telegramGenerateCode();
        telegramCode.value = data.code;
        botLink.value = data.bot_link;
        deepLink.value = data.deep_link;
        botUsername.value = data.bot_username;
    } catch (e) {
        // error handled by store
    } finally {
        loadingTelegram.value = false;
    }
}

async function disconnectTelegram() {
    await auth.telegramDisconnect();
    telegramCode.value = null;
    botLink.value = '';
    deepLink.value = '';
}

function copyCode() {
    if (telegramCode.value) {
        navigator.clipboard.writeText(telegramCode.value);
        copied.value = true;
        setTimeout(() => (copied.value = false), 2000);
    }
}
</script>

<template>
    <main class="container-page space-y-8 py-10">
        <div class="grid gap-8 lg:grid-cols-2">
            <form class="rounded-2xl border border-sport-border bg-sport-surface p-8 shadow-2xl shadow-black/40" @submit.prevent="saveProfile">
                <span class="badge">Profile</span>
                <h1 class="section-title mt-3">Account details</h1>
                <label class="mt-6 block text-sm font-black text-white">Name</label>
                <input v-model="profile.name" class="field mt-2" required>
                <label class="mt-4 block text-sm font-black text-white">Phone</label>
                <input v-model="profile.phone" class="field mt-2">
                <label class="mt-4 block text-sm font-black text-white">Address</label>
                <textarea v-model="profile.address" class="field mt-2 min-h-28"></textarea>
                <button class="btn-primary mt-6">Save Profile</button>
            </form>
            <div class="space-y-8">
                <form class="rounded-2xl border border-sport-border bg-sport-surface p-8 shadow-2xl shadow-black/40" @submit.prevent="savePassword">
                    <span class="badge">Security</span>
                    <h2 class="section-title mt-3">Update password</h2>
                    <label class="mt-6 block text-sm font-black text-white">Current password</label>
                    <input v-model="password.current_password" class="field mt-2" type="password" required>
                    <label class="mt-4 block text-sm font-black text-white">New password</label>
                    <input v-model="password.password" class="field mt-2" type="password" minlength="6" required>
                    <button class="btn-secondary mt-6">Update Password</button>
                </form>

                <div class="rounded-2xl border border-sport-border bg-sport-surface p-8 shadow-2xl shadow-black/40">
                    <span class="badge">Telegram</span>
                    <h2 class="section-title mt-3">Connect Telegram</h2>
                    <p class="mt-2 text-sm text-sport-muted">Receive order confirmations, shipping updates, and support via Telegram.</p>

                    <div v-if="telegramCode === 'CONNECTED'" class="mt-6 space-y-4">
                        <div class="flex items-center gap-3 rounded-xl bg-green-500/10 p-4">
                            <svg class="size-6 shrink-0 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <p class="text-sm font-bold text-green-400">Telegram is connected</p>
                        </div>
                        <button class="btn-secondary w-full justify-center !border-red-500/30 !text-red-400 hover:!bg-red-500/10" @click="disconnectTelegram">
                            Disconnect
                        </button>
                    </div>

                    <div v-else-if="telegramCode" class="mt-6 space-y-4">
                        <p class="text-sm font-bold text-white">1. Open Telegram and start <span class="text-sport-primary">@{{ botUsername }}</span></p>
                        <p class="text-sm font-bold text-white">2. Send the code below to the bot:</p>
                        <div class="flex items-center gap-3 rounded-xl border border-sport-border bg-black/20 p-4">
                            <span class="font-mono text-2xl font-black tracking-widest text-sport-primary">{{ telegramCode }}</span>
                            <button @click="copyCode" class="ml-auto shrink-0 rounded-xl border border-sport-border bg-sport-surface px-4 py-2 text-sm font-bold text-white transition hover:border-sport-primary">
                                {{ copied ? 'Copied!' : 'Copy' }}
                            </button>
                        </div>
                        <div class="flex gap-3">
                            <a :href="deepLink" target="_blank" class="btn-primary flex-1 justify-center">
                                <svg class="mr-2 size-5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                                Open Telegram
                            </a>
                        </div>
                    </div>

                    <div v-else class="mt-6">
                        <button class="btn-primary w-full justify-center" :disabled="loadingTelegram" @click="generateTelegramCode">
                            <svg class="mr-2 size-5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                            {{ loadingTelegram ? 'Generating...' : 'Connect Telegram' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>
