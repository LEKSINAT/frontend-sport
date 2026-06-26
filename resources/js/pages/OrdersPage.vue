<script setup>
import { onMounted } from 'vue';
import EmptyState from '../components/EmptyState.vue';
import LoadingState from '../components/LoadingState.vue';
import { useOrderStore } from '../stores/orders';
import { money } from '../utils/product';

const orders = useOrderStore();

onMounted(() => orders.load());
</script>

<template>
    <main class="container-page py-10">
        <div class="mb-8">
            <span class="badge">Orders</span>
            <h1 class="section-title mt-3">Order history</h1>
        </div>
        <LoadingState v-if="orders.loading" />
        <EmptyState v-else-if="!orders.orders.length" title="No orders yet" text="Your completed SportZone orders will appear here.">
            <RouterLink class="btn-primary mt-5" :to="{ name: 'products' }">Shop Gear</RouterLink>
        </EmptyState>
        <div v-else class="grid gap-5">
            <article v-for="order in orders.orders" :key="order.id" class="card p-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="font-display text-2xl font-black">Order #{{ order.id }}</h2>
                        <p class="text-slate-500">{{ new Date(order.created_at).toLocaleString() }}</p>
                    </div>
                    <div class="text-right">
                        <span class="badge">{{ order.status }}</span>
                        <strong class="mt-2 block text-2xl text-sport-primary">{{ money(order.total_amount) }}</strong>
                    </div>
                </div>
                <div class="mt-5 divide-y divide-slate-100">
                    <div v-for="item in order.items" :key="item.id" class="flex justify-between py-3 text-slate-600">
                        <span>{{ item.product_name }} × {{ item.quantity }}</span>
                        <strong>{{ money(item.price * item.quantity) }}</strong>
                    </div>
                </div>
            </article>
        </div>
    </main>
</template>
