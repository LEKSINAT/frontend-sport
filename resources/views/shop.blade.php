<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Shop System</title>
    <style>
        :root{
            --bg:#f6f7fb;
            --card:#ffffff;
            --ink:#111827;
            --muted:#6b7280;
            --line:#e5e7eb;
            --primary:#2563eb;
            --primary-dark:#1d4ed8;
            --accent:#16a34a;
            --danger:#dc2626;
            --shadow:0 14px 40px rgba(15,23,42,.08);
        }
        *{box-sizing:border-box}
        body{
            margin:0;
            font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background:var(--bg);
            color:var(--ink);
        }
        .nav{
            position:sticky;
            top:0;
            z-index:10;
            background:#fff;
            border-bottom:1px solid var(--line);
            padding:14px max(24px,6vw);
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:16px;
            box-shadow:0 8px 24px rgba(15,23,42,.04);
        }
        .brand{
            display:flex;
            align-items:center;
            gap:10px;
            color:var(--primary-dark);
            font-size:20px;
            font-weight:900;
            letter-spacing:-.03em;
        }
        .brand::before{
            content:"S";
            display:grid;
            place-items:center;
            width:38px;
            height:38px;
            border-radius:12px;
            background:var(--primary);
            color:#fff;
            font-size:18px;
            box-shadow:0 10px 22px rgba(37,99,235,.24);
        }
        .nav>div:last-child{
            display:flex;
            align-items:center;
            justify-content:flex-end;
            gap:8px;
            flex-wrap:wrap;
        }
        .nav button,.btn{
            border:0;
            border-radius:12px;
            background:var(--primary);
            color:#fff;
            padding:10px 15px;
            cursor:pointer;
            text-decoration:none;
            font-weight:800;
            transition:.18s ease;
        }
        .nav button:hover,.btn:hover{
            background:var(--primary-dark);
            transform:translateY(-1px);
            box-shadow:0 10px 22px rgba(37,99,235,.18);
        }
        .btn.alt{background:var(--accent)}
        .btn.alt:hover{background:#15803d}
        .btn.light{background:#f3f4f6;color:#374151;border:1px solid var(--line)}
        .btn.light:hover{background:#e5e7eb;box-shadow:none}
        .danger{background:var(--danger)!important}
        .danger:hover{background:#b91c1c!important}
        .hero{
            width:min(1120px,90vw);
            margin:34px auto 24px;
            display:grid;
            grid-template-columns:1.4fr .75fr;
            gap:24px;
            align-items:stretch;
        }
        .hero>div:first-child{
            background:linear-gradient(135deg,#eff6ff,#ffffff 62%,#ecfdf5);
            border:1px solid #dbeafe;
            border-radius:28px;
            padding:46px;
            box-shadow:var(--shadow);
        }
        .hero h1{
            max-width:680px;
            margin:14px 0 16px;
            font-size:clamp(38px,5vw,62px);
            line-height:1.02;
            letter-spacing:-.06em;
        }
        .hero p{
            max-width:600px;
            margin-bottom:22px;
            font-size:17px;
            line-height:1.7;
        }
        .wrap{
            width:min(1120px,90vw);
            margin:0 auto 56px;
        }
        .card{
            background:var(--card);
            border:1px solid var(--line);
            border-radius:22px;
            padding:22px;
            box-shadow:var(--shadow);
        }
        .hero .card{
            display:flex;
            flex-direction:column;
            justify-content:center;
            background:#fff;
        }
        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
            gap:20px;
        }
        .product{
            padding:16px;
            display:flex;
            flex-direction:column;
            gap:10px;
            transition:.18s ease;
        }
        .product:hover{
            transform:translateY(-4px);
            box-shadow:0 18px 42px rgba(15,23,42,.12);
        }
        .product img{
            width:100%;
            height:180px;
            object-fit:cover;
            border-radius:18px;
            background:#eef2f7;
            border:1px solid #eef2f7;
        }
        .product h3{
            margin:2px 0 0;
            font-size:20px;
            letter-spacing:-.03em;
        }
        .product h2{
            margin:0;
            color:var(--primary-dark);
            font-size:26px;
            letter-spacing:-.04em;
        }
        .product p{margin:0}
        .product .btn{width:100%;text-align:center}
        .toolbar{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            align-items:center;
            margin-bottom:22px;
            padding:16px;
            background:#fff;
            border:1px solid var(--line);
            border-radius:20px;
            box-shadow:var(--shadow);
        }
        input,select,textarea{
            box-sizing:border-box;
            padding:11px 13px;
            border:1px solid #d1d5db;
            border-radius:12px;
            background:#fff;
            color:var(--ink);
            outline:none;
            transition:.18s ease;
        }
        input:focus,select:focus,textarea:focus{
            border-color:var(--primary);
            box-shadow:0 0 0 4px rgba(37,99,235,.12);
        }
        input,textarea{width:100%;margin:6px 0 14px}
        textarea{min-height:100px;resize:vertical}
        .pill{
            display:inline-flex;
            width:max-content;
            padding:6px 10px;
            border-radius:999px;
            background:#dbeafe;
            color:#1d4ed8;
            font-size:12px;
            font-weight:900;
        }
        .split{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
        }
        .muted{color:var(--muted)}
        .notice{
            padding:13px 15px;
            border-radius:14px;
            background:#ecfdf5;
            color:#166534;
            border:1px solid #bbf7d0;
            margin-bottom:18px;
            font-weight:700;
        }
        hr{border:0;border-top:1px solid var(--line);margin:16px 0}
        ul{padding-left:20px}
        @media(max-width:820px){
            .nav{align-items:flex-start;flex-direction:column}
            .nav>div:last-child{justify-content:flex-start}
            .hero,.split{grid-template-columns:1fr}
            .hero>div:first-child{padding:30px 24px}
            .toolbar input{max-width:none!important}
            .toolbar .btn,.toolbar select,.toolbar input{width:100%}
        }
    </style>
</head>
<body>
<div id="app">
    <nav class="nav">
        <div class="brand">Sport E-Commerce</div>
        <div>
            <button @click="section='products'">Products</button>
            <button @click="openCart">Cart (@{{ cart.items.length }})</button>
            <button @click="openOrders" v-if="token">Orders</button>
            <button @click="section='auth'" v-if="!token">Login</button>
            <button class="danger" @click="logout" v-if="token">Logout</button>
            <a class="btn light" href="/admin/login">Admin</a>
        </div>
    </nav>

    <section class="hero">
        <div>
            <span class="pill">Laravel API + Blade Admin + Vue Frontend</span>
            <h1>Best Quality, Best Price</h1>
            <p class="muted">Browse products, add to wishlist or cart, checkout, view order history, and write reviews.</p>
            <button class="btn" @click="section='products'">Shop Now</button>
        </div>
        <div class="card">
            <h3>Demo Customer</h3>
            <p class="muted">customer@example.com / password</p>
            <p v-if="user">Logged in as <strong>@{{ user.name }}</strong></p>
        </div>
    </section>

    <main class="wrap">
        <div class="notice" v-if="message">@{{ message }}</div>

        <section v-show="section==='products'">
            <div class="toolbar">
                <input style="max-width:280px" v-model="filters.search" placeholder="Search products">
                <select v-model="filters.category_id">
                    <option value="">All Categories</option>
                    <option v-for="category in categories" :value="category.id">@{{ category.name }}</option>
                </select>
                <button class="btn" @click="loadProducts">Search</button>
            </div>
            <div class="grid">
                <article class="card product" v-for="product in products" :key="product.id">
                    <img :src="productImage(product)" :alt="product.name">
                    <p class="pill">@{{ product.category?.name }}</p>
                    <h3>@{{ product.name }}</h3>
                    <p class="muted">@{{ product.description }}</p>
                    <h2>$@{{ Number(product.price).toFixed(2) }}</h2>
                    <p>Stock: @{{ product.stock }}</p>
                    <button class="btn" @click="addToCart(product.id)">Add to Cart</button>
                    <button class="btn alt" @click="addWishlist(product.id)">Wishlist</button>
                    <div style="margin-top:12px" v-if="token">
                        <select v-model="review.rating">
                            <option value="5">5 stars</option><option value="4">4 stars</option><option value="3">3 stars</option><option value="2">2 stars</option><option value="1">1 star</option>
                        </select>
                        <input v-model="review.comment" placeholder="Write review">
                        <button class="btn light" @click="submitReview(product.id)">Review</button>
                    </div>
                </article>
            </div>
        </section>

        <section class="split" v-show="section==='auth'">
            <form class="card" @submit.prevent="login">
                <h2>Login</h2>
                <input v-model="loginForm.email" type="email" placeholder="Email" required>
                <input v-model="loginForm.password" type="password" placeholder="Password" required>
                <button class="btn">Login</button>
            </form>
            <form class="card" @submit.prevent="register">
                <h2>Register</h2>
                <input v-model="registerForm.name" placeholder="Name" required>
                <input v-model="registerForm.email" type="email" placeholder="Email" required>
                <input v-model="registerForm.password" type="password" placeholder="Password" required>
                <button class="btn alt">Create Account</button>
            </form>
        </section>

        <section v-show="section==='cart'">
            <div class="split">
                <div class="card">
                    <h2>Your Cart</h2>
                    <div v-for="item in cart.items" :key="item.id">
                        <strong>@{{ item.product.name }}</strong>
                        <p>$@{{ Number(item.product.price).toFixed(2) }} × @{{ item.quantity }}</p>
                        <button class="btn danger" @click="removeCart(item.id)">Remove</button>
                        <hr>
                    </div>
                    <h3>Total: $@{{ Number(cart.total).toFixed(2) }}</h3>
                </div>
                <form class="card" @submit.prevent="checkout">
                    <h2>Checkout</h2>
                    <input v-model="checkoutForm.shipping_name" placeholder="Full name" required>
                    <input v-model="checkoutForm.shipping_email" type="email" placeholder="Email" required>
                    <input v-model="checkoutForm.shipping_phone" placeholder="Phone" required>
                    <textarea v-model="checkoutForm.shipping_address" placeholder="Address" required></textarea>
                    <textarea v-model="checkoutForm.notes" placeholder="Notes"></textarea>
                    <button class="btn">Place Order</button>
                </form>
            </div>
        </section>

        <section v-show="section==='orders'" class="card">
            <h2>Order History</h2>
            <div v-for="order in orders" :key="order.id">
                <h3>#@{{ order.id }} - $@{{ Number(order.total_amount).toFixed(2) }} - @{{ order.status }}</h3>
                <p class="muted">@{{ new Date(order.created_at).toLocaleString() }}</p>
                <ul><li v-for="item in order.items">@{{ item.product_name }} × @{{ item.quantity }}</li></ul>
                <hr>
            </div>
        </section>
    </main>
</div>

<script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
const { createApp } = Vue;
createApp({
    data() {
        return {
            section: 'products',
            message: '',
            token: localStorage.getItem('shop_token'),
            user: JSON.parse(localStorage.getItem('shop_user') || 'null'),
            categories: [],
            products: [],
            cart: { items: [], total: 0 },
            orders: [],
            filters: { search: '', category_id: '' },
            loginForm: { email: 'customer@example.com', password: 'password' },
            registerForm: { name: '', email: '', password: '' },
            checkoutForm: { shipping_name: '', shipping_email: '', shipping_phone: '', shipping_address: '', notes: '' },
            review: { rating: 5, comment: '' }
        };
    },
    mounted() {
        this.loadCategories();
        this.loadProducts();
        if (this.token) this.loadCart();
    },
    methods: {
        headers() {
            return { headers: { Authorization: `Bearer ${this.token}` } };
        },
        flash(text) {
            this.message = text;
            setTimeout(() => this.message = '', 3000);
        },
        async loadCategories() {
            this.categories = (await axios.get('/api/categories')).data;
        },
        async loadProducts() {
            const { data } = await axios.get('/api/products', { params: this.filters });
            this.products = data.data;
        },
        productImage(product) {
            const image = product?.image ? String(product.image) : '';

            if (!image || image.includes('placehold.co')) {
                return `https://picsum.photos/seed/${encodeURIComponent(product.slug || product.name || 'product')}/600/400`;
            }

            return image.startsWith('http') ? image : `/storage/${image}`;
        },
        saveAuth(data) {
            this.token = data.token;
            this.user = data.user;
            localStorage.setItem('shop_token', data.token);
            localStorage.setItem('shop_user', JSON.stringify(data.user));
            this.checkoutForm.shipping_name = data.user.name;
            this.checkoutForm.shipping_email = data.user.email;
            this.checkoutForm.shipping_phone = data.user.phone || '';
            this.checkoutForm.shipping_address = data.user.address || '';
            this.section = 'products';
            this.loadCart();
        },
        async login() {
            this.saveAuth((await axios.post('/api/login', this.loginForm)).data);
            this.flash('Login successful.');
        },
        async register() {
            this.saveAuth((await axios.post('/api/register', this.registerForm)).data);
            this.flash('Account created.');
        },
        async logout() {
            if (this.token) await axios.post('/api/logout', {}, this.headers()).catch(() => {});
            localStorage.removeItem('shop_token');
            localStorage.removeItem('shop_user');
            this.token = null;
            this.user = null;
            this.cart = { items: [], total: 0 };
            this.section = 'products';
        },
        requireLogin() {
            if (!this.token) {
                this.section = 'auth';
                this.flash('Please login first.');
                return false;
            }
            return true;
        },
        async addToCart(productId) {
            if (!this.requireLogin()) return;
            await axios.post('/api/cart', { product_id: productId, quantity: 1 }, this.headers());
            await this.loadCart();
            this.flash('Added to cart.');
        },
        async loadCart() {
            if (!this.token) return;
            this.cart = (await axios.get('/api/cart', this.headers())).data;
        },
        async openCart() {
            if (!this.requireLogin()) return;
            await this.loadCart();
            this.section = 'cart';
        },
        async removeCart(cartId) {
            await axios.delete(`/api/cart/${cartId}`, this.headers());
            await this.loadCart();
        },
        async checkout() {
            const { data } = await axios.post('/api/checkout', this.checkoutForm, this.headers());
            this.flash(`Order #${data.id} created.`);
            await this.loadCart();
            await this.openOrders();
        },
        async openOrders() {
            if (!this.requireLogin()) return;
            this.orders = (await axios.get('/api/orders', this.headers())).data;
            this.section = 'orders';
        },
        async addWishlist(productId) {
            if (!this.requireLogin()) return;
            await axios.post('/api/wishlist', { product_id: productId }, this.headers());
            this.flash('Added to wishlist.');
        },
        async submitReview(productId) {
            if (!this.requireLogin()) return;
            await axios.post('/api/reviews', { product_id: productId, ...this.review }, this.headers());
            this.review.comment = '';
            this.flash('Review saved.');
        }
    }
}).mount('#app');
</script>
</body>
</html>
