import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const routes = [
    { path: '/', name: 'home', component: () => import('../pages/HomePage.vue') },
    { path: '/products', name: 'products', component: () => import('../pages/ProductsPage.vue') },
    { path: '/products/:id', name: 'product.show', component: () => import('../pages/ProductDetailPage.vue'), props: true },
    { path: '/auth/callback', name: 'auth.callback', component: () => import('../pages/AuthCallbackPage.vue') },
    { path: '/login', name: 'login', component: () => import('../pages/LoginPage.vue'), meta: { guest: true } },
    { path: '/register', name: 'register', component: () => import('../pages/RegisterPage.vue'), meta: { guest: true } },
    { path: '/wishlist', name: 'wishlist', component: () => import('../pages/WishlistPage.vue'), meta: { auth: true } },
    { path: '/cart', name: 'cart', component: () => import('../pages/CartPage.vue'), meta: { auth: true } },
    { path: '/checkout', name: 'checkout', component: () => import('../pages/CheckoutPage.vue'), meta: { auth: true } },
    { path: '/orders', name: 'orders', component: () => import('../pages/OrdersPage.vue'), meta: { auth: true } },
    { path: '/profile', name: 'profile', component: () => import('../pages/ProfilePage.vue'), meta: { auth: true } },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 };
    },
});

router.beforeEach((to) => {
    const auth = useAuthStore();

    if (to.meta.auth && !auth.isAuthenticated) {
        return { name: 'login', query: { redirect: to.fullPath } };
    }

    if (to.meta.guest && auth.isAuthenticated) {
        return { name: 'home' };
    }
});

export default router;
