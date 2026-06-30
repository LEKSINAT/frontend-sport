<script setup>
import { onMounted } from 'vue';
import ProductCard from '../components/ProductCard.vue';
import LoadingState from '../components/LoadingState.vue';
import { useCatalogStore } from '../stores/catalog';

const catalog = useCatalogStore();

onMounted(async () => {
    await Promise.all([
        catalog.loadCategories(),
        catalog.loadProducts({ page: 1 }),
    ]);
});

const categories = [
    { name: 'Football', icon: '⚽', desc: 'Boots, balls & kits', color: 'from-emerald-500/20' },
    { name: 'Basketball', icon: '🏀', desc: 'Shoes, hoops & gear', color: 'from-orange-500/20' },
    { name: 'Running', icon: '🏃', desc: 'Shoes, apparel & tech', color: 'from-blue-500/20' },
    { name: 'Fitness', icon: '🏋️', desc: 'Weights, mats & tools', color: 'from-red-500/20' },
];

const partners = ['NIKE', 'ADIDAS', 'PUMA', 'UNDER ARMOUR', 'REEBOK', 'NEW BALANCE', 'ASICS'];

const testimonials = [
    { initials: 'AK', name: 'Alex Kim', role: 'Pro Footballer', text: 'The quality of SportZone gear is unmatched. My performance has elevated significantly since switching to their equipment.' },
    { initials: 'JM', name: 'Jordan Miles', role: 'Basketball Coach', text: 'Lightning-fast delivery and premium quality. SportZone is now my go-to for all my training gear needs.' },
    { initials: 'TR', name: 'Taylor Reed', role: 'Marathon Runner', text: 'The most comfortable and durable sports gear I have ever used. Worth every penny for serious athletes.' },
    { initials: 'CL', name: 'Crystal Li', role: 'CrossFit Athlete', text: 'SportZone delivers the perfect blend of style and functionality. My entire gym squad uses them now.' },
];
</script>

<template>
    <main>
        <!-- ===== HERO ===== -->
        <section class="relative min-h-screen overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_30%_50%,rgba(255,106,0,0.12),transparent_60%)]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_80%_0%,rgba(255,106,0,0.06),transparent_50%)]"></div>
            <div class="absolute inset-0 opacity-[0.02]" style="background-image:url(&quot;data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23fff' fill-opacity='0.4'%3E%3Cpath d='M20 0v40M0 20h40'/%3E%3C/g%3E%3C/svg%3E&quot;);background-size:40px 40px;"></div>
            <div class="container-page relative flex min-h-screen items-center">
                <div class="grid w-full gap-12 lg:grid-cols-2 lg:items-center">
                    <div class="pt-28 lg:pt-0">
                        <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-sport-border bg-white/5 px-4 py-2 text-sm font-bold text-sport-muted backdrop-blur-sm">
                            <span class="flex size-2 rounded-full bg-sport-primary shadow-lg shadow-orange-500/60"></span>
                            New Collection 2026
                        </div>
                        <h1 class="font-display text-5xl font-black leading-[1.1] tracking-tight text-white md:text-6xl lg:text-7xl">
                            <span class="bg-gradient-to-r from-sport-primary to-orange-400 bg-clip-text text-transparent">DOMINATE</span>
                            <br>
                            THE GAME
                        </h1>
                        <p class="mt-6 max-w-xl text-lg leading-8 text-sport-muted">Professional-grade sports equipment engineered for champions. From pitch to podium — elevate every moment with SportZone.</p>
                        <div class="mt-10 flex flex-wrap gap-4">
                            <RouterLink class="btn-primary px-8 py-4 text-base shadow-2xl shadow-orange-500/30" :to="{ name: 'products' }">
                                Shop Now
                                <svg class="ml-2 size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </RouterLink>
                            <RouterLink class="btn-secondary px-8 py-4 text-base" :to="{ name: 'products' }">
                                <svg class="mr-2 size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Watch Highlights
                            </RouterLink>
                        </div>
                        <div class="mt-14 flex items-center gap-10">
                            <div class="flex -space-x-3">
                                <div v-for="(a, i) in ['AK','JM','TR','CL']" :key="a" class="flex size-11 items-center justify-center rounded-full border-2 border-[#0F0F0F] bg-gradient-to-br from-sport-primary to-orange-600 text-xs font-black text-white shadow-xl" :class="{'relative z-10': i === 0, '-ml-3': i > 0}">{{ a }}</div>
                                <div class="-ml-3 flex size-11 items-center justify-center rounded-full border-2 border-[#0F0F0F] bg-sport-surface text-xs font-black text-sport-muted shadow-xl">+2k</div>
                            </div>
                            <div class="h-10 w-px bg-sport-border"></div>
                            <div>
                                <div class="flex gap-0.5 text-sport-primary">
                                    <svg v-for="i in 5" :key="i" class="size-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </div>
                                <p class="mt-0.5 text-sm text-sport-muted">Trusted by <strong class="text-white">2,000+</strong> athletes</p>
                            </div>
                        </div>
                    </div>
                    <div class="hidden lg:block">
                        <div class="relative">
                            <div class="absolute -inset-6 rounded-[4rem] bg-gradient-to-br from-sport-primary/15 to-transparent blur-3xl"></div>
                            <div class="relative overflow-hidden rounded-2xl border border-sport-border bg-sport-surface shadow-2xl shadow-black/50">
                                <div class="aspect-[4/5] overflow-hidden">
                                    <img src="https://i.pinimg.com/originals/9e/a5/1e/9ea51e89b7015885223ee597fab77242.png" alt="Football player in action" class="h-full w-full object-cover transition duration-700 hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0F0F0F] via-[#0F0F0F]/30 to-transparent"></div>
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 p-6">
                                    <div class="mb-4 flex items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-500/15 px-3 py-1 text-xs font-black text-sport-primary backdrop-blur-sm">
                                            <span class="flex size-1.5 rounded-full bg-sport-primary shadow-sm shadow-orange-500/50"></span>
                                            New Collection
                                        </span>
                                    </div>
                                    <h3 class="font-display text-2xl font-black text-white">Elite Performance</h3>
                                    <p class="mt-1 text-sm text-sport-muted">Engineered for champions</p>
                                    <div class="mt-4 flex items-center gap-4">
                                        <div class="flex -space-x-2">
                                            <div v-for="a in ['AK','JM','TR']" :key="a" class="flex size-8 items-center justify-center rounded-full border-2 border-[#0F0F0F] bg-gradient-to-br from-sport-primary to-orange-600 text-[10px] font-black text-white">{{ a }}</div>
                                        </div>
                                        <span class="text-xs font-bold text-sport-muted">1.2k+ sold</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== BRAND SHOWCASE ===== -->
        <section class="border-y border-sport-border/50 py-10">
            <div class="container-page">
                <p class="mb-8 text-center text-xs font-black uppercase tracking-[0.2em] text-sport-muted">Trusted by leading brands & athletes worldwide</p>
                <div class="flex flex-wrap items-center justify-center gap-x-14 gap-y-6">
                    <span v-for="brand in partners" :key="brand" class="text-lg font-black tracking-widest text-sport-muted/20 transition duration-300 hover:text-sport-primary/60">{{ brand }}</span>
                </div>
            </div>
        </section>

        <!-- ===== FEATURED CATEGORIES ===== -->
        <section class="container-page py-24">
            <div class="mb-12 flex items-end justify-between">
                <div>
                    <span class="section-subtitle">Categories</span>
                    <h2 class="section-title mt-3">Choose Your Sport</h2>
                </div>
                <RouterLink class="btn-ghost hidden md:inline-flex" :to="{ name: 'products' }">
                    View All
                    <svg class="ml-1.5 size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </RouterLink>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <RouterLink
                    v-for="(cat, idx) in categories"
                    :key="cat.name"
                    class="group relative overflow-hidden rounded-2xl border border-sport-border bg-sport-surface p-8 transition-all duration-500 hover:-translate-y-1.5 hover:border-sport-primary/40 hover:shadow-2xl hover:shadow-orange-500/10"
                    :to="{ name: 'products', query: { category_id: idx + 1 } }"
                >
                    <div class="absolute -inset-x-4 -top-20 h-40 rounded-full bg-gradient-to-br from-sport-primary/[0.04] to-transparent transition-all duration-700 group-hover:scale-[2] group-hover:from-sport-primary/[0.08]"></div>
                    <div class="relative">
                        <div class="mb-6 flex size-16 items-center justify-center rounded-xl bg-gradient-to-br from-sport-primary/15 to-orange-600/5 text-3xl shadow-lg shadow-orange-500/10 ring-1 ring-white/5">
                            {{ cat.icon }}
                        </div>
                        <h3 class="font-display text-xl font-black text-white transition-colors duration-300 group-hover:text-sport-primary">{{ cat.name }}</h3>
                        <p class="mt-2 text-sm text-sport-muted">{{ cat.desc }}</p>
                    </div>
                    <div class="mt-6 flex items-center gap-2 text-sm font-bold text-sport-muted transition-colors duration-300 group-hover:text-sport-primary">
                        <span>Explore</span>
                        <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                    </div>
                </RouterLink>
            </div>
        </section>

        <!-- ===== BEST-SELLING PRODUCTS ===== -->
        <section class="container-page pb-24">
            <div class="mb-12 flex items-end justify-between">
                <div>
                    <span class="section-subtitle">Best Sellers</span>
                    <h2 class="section-title mt-3">Top Performers</h2>
                    <p class="mt-3 text-sport-muted">The gear that athletes swear by, handpicked for peak performance.</p>
                </div>
                <RouterLink class="btn-ghost hidden md:inline-flex" :to="{ name: 'products' }">
                    View All
                    <svg class="ml-1.5 size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </RouterLink>
            </div>
            <LoadingState v-if="catalog.loading" />
            <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <ProductCard v-for="product in catalog.bestSellers" :key="product.id" :product="product" />
            </div>
        </section>

        <!-- ===== PROMOTION BANNER ===== -->
        <section class="container-page pb-24">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-sport-primary to-orange-700 shadow-2xl shadow-orange-500/20">
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(255,255,255,0.1),transparent_60%)]"></div>
                <div class="absolute -bottom-24 -right-24 size-96 rounded-full bg-white/[0.03] blur-3xl"></div>
                <div class="grid gap-8 p-10 md:grid-cols-[1fr_auto] md:items-center md:p-14">
                    <div class="relative">
                        <span class="inline-block rounded-full bg-white/15 px-4 py-1.5 text-xs font-black uppercase tracking-widest text-white/80">Limited Offer</span>
                        <h2 class="mt-4 font-display text-4xl font-black text-white md:text-5xl">Up to 50% Off</h2>
                        <p class="mt-3 max-w-xl text-lg text-orange-100/80">On premium training gear. Don't miss out — stock is moving fast. Use code <strong class="text-white">ZONE50</strong> at checkout.</p>
                        <div class="mt-2 inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 backdrop-blur-sm">
                            <span class="text-sm font-bold text-white/70">Code:</span>
                            <span class="font-mono text-lg font-black tracking-widest text-white">ZONE50</span>
                            <span class="rounded-lg bg-white/15 px-2 py-0.5 text-[10px] font-black uppercase text-white/60">Copy</span>
                        </div>
                    </div>
                    <div class="relative shrink-0">
                        <div class="flex flex-wrap gap-4">
                            <RouterLink class="inline-flex items-center justify-center rounded-xl bg-white px-8 py-4 font-extrabold text-sport-primary shadow-2xl transition-all duration-300 hover:-translate-y-0.5 hover:shadow-orange-500/30" :to="{ name: 'products' }">
                                Shop Sale
                                <svg class="ml-2 size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </RouterLink>
                            <RouterLink class="inline-flex items-center justify-center rounded-xl border border-white/25 px-8 py-4 font-extrabold text-white backdrop-blur-sm transition-all duration-300 hover:bg-white/10" :to="{ name: 'products' }">View Details</RouterLink>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== STATS ===== -->
        <section class="border-y border-sport-border/50 py-16">
            <div class="container-page">
                <div class="grid gap-10 text-center sm:grid-cols-2 lg:grid-cols-4">
                    <div class="space-y-3">
                        <p class="font-display text-5xl font-black md:text-6xl bg-gradient-to-b from-sport-primary to-orange-500 bg-clip-text text-transparent">15k+</p>
                        <p class="text-sm font-bold uppercase tracking-wider text-sport-muted">Happy Athletes</p>
                    </div>
                    <div class="space-y-3">
                        <p class="font-display text-5xl font-black md:text-6xl bg-gradient-to-b from-sport-primary to-orange-500 bg-clip-text text-transparent">500+</p>
                        <p class="text-sm font-bold uppercase tracking-wider text-sport-muted">Premium Products</p>
                    </div>
                    <div class="space-y-3">
                        <p class="font-display text-5xl font-black md:text-6xl bg-gradient-to-b from-sport-primary to-orange-500 bg-clip-text text-transparent">50+</p>
                        <p class="text-sm font-bold uppercase tracking-wider text-sport-muted">Sport Brands</p>
                    </div>
                    <div class="space-y-3">
                        <p class="font-display text-5xl font-black md:text-6xl bg-gradient-to-b from-sport-primary to-orange-500 bg-clip-text text-transparent">99%</p>
                        <p class="text-sm font-bold uppercase tracking-wider text-sport-muted">Satisfaction Rate</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== CUSTOMER REVIEWS ===== -->
        <section class="container-page py-24">
            <div class="mb-12 text-center">
                <span class="section-subtitle">Testimonials</span>
                <h2 class="section-title mt-3">What Athletes Say</h2>
                <p class="mt-3 text-sport-muted">Real feedback from the SportZone community.</p>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div v-for="(t, i) in testimonials" :key="i" class="group rounded-2xl border border-sport-border bg-sport-surface p-6 transition-all duration-300 hover:-translate-y-1 hover:border-sport-primary/20 hover:shadow-2xl hover:shadow-orange-500/5">
                    <div class="flex gap-0.5 text-sport-primary">
                        <svg v-for="s in 5" :key="s" class="size-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="mt-4 text-sm leading-7 text-sport-muted">"{{ t.text }}"</p>
                    <div class="mt-6 flex items-center gap-3 border-t border-sport-border/50 pt-5">
                        <div class="flex size-9 items-center justify-center rounded-full bg-gradient-to-br from-sport-primary to-orange-600 text-xs font-black text-white shadow-lg shadow-orange-500/20">{{ t.initials }}</div>
                        <div>
                            <p class="text-sm font-bold text-white">{{ t.name }}</p>
                            <p class="text-xs text-sport-muted">{{ t.role }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== SPECIAL OFFER + NEWSLETTER ===== -->
        <section class="container-page pb-24">
            <div class="relative overflow-hidden rounded-2xl border border-sport-border bg-gradient-to-br from-sport-surface to-[#1A1A1A] shadow-2xl shadow-black/40">
                <div class="absolute right-0 top-0 size-96 translate-x-1/3 -translate-y-1/3 rounded-full bg-sport-primary/[0.03] blur-3xl"></div>
                <div class="grid gap-10 p-10 md:p-14 lg:grid-cols-2">
                    <div class="relative">
                        <span class="section-subtitle">Special Offer</span>
                        <h2 class="mt-3 font-display text-3xl font-black text-white md:text-4xl">Join the Elite</h2>
                        <p class="mt-4 max-w-md leading-7 text-sport-muted">Sign up today and get <strong class="text-white">20% off</strong> your first order. Plus, enjoy early access to new drops, exclusive gear, and members-only pricing.</p>
                        <ul class="mt-6 space-y-3">
                            <li class="flex items-center gap-3 text-sm text-sport-muted">
                                <svg class="size-5 shrink-0 text-sport-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                20% off your first order
                            </li>
                            <li class="flex items-center gap-3 text-sm text-sport-muted">
                                <svg class="size-5 shrink-0 text-sport-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Early access to new collections
                            </li>
                            <li class="flex items-center gap-3 text-sm text-sport-muted">
                                <svg class="size-5 shrink-0 text-sport-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Exclusive members-only deals
                            </li>
                        </ul>
                    </div>
                    <div class="relative flex items-center">
                        <div class="w-full rounded-xl border border-sport-border bg-black/20 p-8 backdrop-blur-sm">
                            <h3 class="font-display text-xl font-black text-white">Subscribe Now</h3>
                            <p class="mt-2 text-sm text-sport-muted">Be the first to know about drops, deals, and updates.</p>
                            <form class="mt-6 space-y-4" @submit.prevent>
                                <div>
                                    <input type="text" placeholder="Your name" class="field">
                                </div>
                                <div>
                                    <input type="email" placeholder="Email address" class="field" required>
                                </div>
                                <button type="submit" class="btn-primary w-full justify-center py-3.5 text-base">
                                    Get 20% Off
                                    <svg class="ml-2 size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </button>
                                <p class="text-center text-xs text-sport-muted">No spam. Unsubscribe anytime.</p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</template>
