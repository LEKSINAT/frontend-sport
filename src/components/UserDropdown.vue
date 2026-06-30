<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const auth = useAuthStore();
const router = useRouter();
const isOpen = ref(false);

const userInitials = computed(() => {
  if (!auth.user?.name) return 'U';
  return auth.user.name
    .split(' ')
    .map(n => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2);
});

const userRole = computed(() => {
  return auth.user?.role || 'Customer';
});

async function handleLogout() {
  await auth.logout();
  router.push({ name: 'home' });
  isOpen.value = false;
}

function goToProfile() {
  router.push({ name: 'profile' });
  isOpen.value = false;
}

function goToAdmin() {
  window.location.href = '/admin/login';
  isOpen.value = false;
}
</script>

<template>
  <div class="relative">
    <button
      @click="isOpen = !isOpen"
      class="flex size-10 items-center justify-center rounded-full bg-gradient-to-br from-sport-primary to-orange-600 font-bold text-white shadow-lg shadow-orange-500/25 transition-all duration-300 hover:shadow-orange-500/40"
    >
      {{ userInitials }}
    </button>

    <div
      v-if="isOpen"
      class="absolute right-0 top-full mt-2 w-72 overflow-hidden rounded-2xl border border-sport-border bg-sport-surface shadow-2xl shadow-black/60 z-50"
    >
      <div class="border-b border-sport-border bg-white/5 p-4">
        <div class="flex items-center gap-3">
          <div class="flex size-12 items-center justify-center rounded-full bg-gradient-to-br from-sport-primary to-orange-600 font-bold text-white text-lg shadow-lg shadow-orange-500/20">
            {{ userInitials }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="font-bold text-sport-secondary truncate">{{ auth.user?.name || 'User' }}</p>
            <p class="text-xs text-sport-muted truncate">{{ auth.user?.email || '' }}</p>
            <p class="text-xs font-semibold text-sport-primary mt-1">{{ userRole }}</p>
          </div>
        </div>
      </div>

      <div class="p-2">
        <button
          v-if="auth.isAuthenticated"
          @click="goToProfile"
          class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left font-semibold text-sport-muted transition hover:bg-white/5 hover:text-sport-secondary"
        >
          <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
          Profile
        </button>

        <a
          href="/admin/login"
          class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left font-semibold text-sport-muted transition hover:bg-white/5 hover:text-sport-secondary"
        >
          <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          Admin
        </a>

        <button
          v-if="!auth.isAuthenticated"
          class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left font-semibold text-sport-muted transition hover:bg-white/5 hover:text-sport-secondary"
          @click="$router.push({ name: 'login' }); isOpen = false"
        >
          <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
          </svg>
          Login
        </button>

        <button
          v-if="!auth.isAuthenticated"
          class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left font-semibold text-sport-muted transition hover:bg-white/5 hover:text-sport-secondary"
          @click="$router.push({ name: 'register' }); isOpen = false"
        >
          <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
          </svg>
          Register
        </button>

        <button
          v-if="auth.isAuthenticated"
          @click="handleLogout"
          class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left font-semibold text-red-400 transition hover:bg-red-500/10"
        >
          <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
          </svg>
          Sign Out
        </button>
      </div>
    </div>
  </div>
</template>
