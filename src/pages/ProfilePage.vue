<script setup>
import { reactive } from 'vue';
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

async function saveProfile() {
    await auth.updateProfile(profile);
}

async function savePassword() {
    await auth.updatePassword(password);
    password.current_password = '';
    password.password = '';
}
</script>

<template>
    <main class="container-page grid gap-8 py-10 lg:grid-cols-2">
        <form class="card p-8" @submit.prevent="saveProfile">
            <span class="badge">Profile</span>
            <h1 class="section-title mt-3">Account details</h1>
            <label class="mt-6 block font-black">Name</label>
            <input v-model="profile.name" class="field mt-2" required>
            <label class="mt-4 block font-black">Phone</label>
            <input v-model="profile.phone" class="field mt-2">
            <label class="mt-4 block font-black">Address</label>
            <textarea v-model="profile.address" class="field mt-2 min-h-28"></textarea>
            <button class="btn-primary mt-6">Save Profile</button>
        </form>
        <form class="card p-8" @submit.prevent="savePassword">
            <span class="badge">Security</span>
            <h2 class="section-title mt-3">Update password</h2>
            <label class="mt-6 block font-black">Current password</label>
            <input v-model="password.current_password" class="field mt-2" type="password" required>
            <label class="mt-4 block font-black">New password</label>
            <input v-model="password.password" class="field mt-2" type="password" minlength="6" required>
            <button class="btn-secondary mt-6">Update Password</button>
        </form>
    </main>
</template>
