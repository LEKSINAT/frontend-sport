<script setup>
import { onMounted } from 'vue';
import EmptyState from '../components/EmptyState.vue';
import LoadingState from '../components/LoadingState.vue';
import { useCartStore } from '../stores/cart';
import { money, productImage } from '../utils/product';

const cart = useCartStore();

onMounted(() => cart.load());
</script>

<template>
    <main class="container-page py-10">
        <div class="mb-8">
            <span class="badge">Cart</span>
            <h1 class="section-title mt-3">Your match-day bag</h1>
        </div>
        <LoadingState v-if="cart.loading" />
        <EmptyState v-else-if="!cart.items.length" title="Cart is empty" text="Add sports equipment and accessories before checkout.">
            <RouterLink class="btn-primary mt-5" :to="{ name: 'products' }">Start Shopping</RouterLink>
        </EmptyState>
        <section v-else class="grid gap-8 lg:grid-cols-[1fr_360px]">
            <div class="grid gap-4">
                <article v-for="item in cart.items" :key="item.id" class="card flex flex-col gap-4 p-4 sm:flex-row sm:items-center">
                    <img class="h-28 w-32 rounded-2xl object-cover" :src="productImage(item.product)" :alt="item.product.name">
                    <div class="flex-1">
                        <h2 class="font-display text-xl font-black">{{ item.product.name }}</h2>
                        <p class="text-slate-500">{{ money(item.product.price) }}</p>
                    </div>
                    <input class="field max-w-24" type="number" min="1" :max="item.product.stock" :value="item.quantity" @change="cart.update(item, Number($event.target.value))">
                    <strong>{{ money(item.quantity * item.product.price) }}</strong>
                    <button class="rounded-xl px-3 py-2 font-bold text-red-600 hover:bg-red-50" @click="cart.remove(item)">Remove</button>
                </article>
            </div>
            <aside class="card h-max p-6">
                <h2 class="font-display text-2xl font-black">Order summary</h2>
                <div class="mt-5 flex justify-between text-lg"><span>Total</span><strong>{{ money(cart.total) }}</strong></div>
                <RouterLink class="btn-primary mt-6 w-full" :to="{ name: 'checkout' }">Checkout</RouterLink>
            </aside>
        </section>
    </main>
</template>
