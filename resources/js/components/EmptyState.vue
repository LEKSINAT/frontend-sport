<script setup>
defineProps({
    title: String,
    text: String,
});
</script>

<template>
    <div class="card grid min-h-64 place-items-center p-8 text-center">
        <div>
            <span class="mx-auto mb-4 grid size-14 place-items-center rounded-2xl bg-orange-50 text-2xl">🏀</span>
            <h2 class="font-display text-2xl font-black text-sport-secondary">{{ title }}</h2>
            <p class="mt-2 text-slate-500">{{ text }}</p>
            <slot />
        </div>
    </div>
</template>
