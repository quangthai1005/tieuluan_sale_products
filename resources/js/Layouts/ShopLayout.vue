<script setup>
import { computed, ref } from "vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";
import { useCartCount } from "@/composables/useCartCount";

defineProps({
    title: String,
});

const page = usePage();
const auth = computed(() => page.props.$auth);
const isAdmin = computed(() => (page.props.$roles || []).includes("admin"));

const { count: cartCount } = useCartCount();

const search = ref(new URLSearchParams(window.location.search).get("search") || "");

const submitSearch = () => {
    router.get(route("products.index"), { search: search.value }, { preserveState: true });
};

const logout = () => {
    router.post(route("logout"));
};
</script>

<template>
    <div class="min-h-screen flex flex-col bg-slate-50">
        <Head :title="title" />

        <header class="bg-white shadow-sm sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 gap-4">
                    <Link :href="route('home')" class="flex items-center gap-2 shrink-0">
                        <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-600 text-white">
                            <i class="fas fa-microchip"></i>
                        </span>
                        <span class="text-xl font-bold text-slate-800">ThaiHQDevShop</span>
                    </Link>

                    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                        <Link :href="route('home')" class="hover:text-indigo-600">Trang chủ</Link>
                        <Link :href="route('products.index')" class="hover:text-indigo-600">Sản phẩm</Link>
                        <Link :href="auth ? route('orders.index') : route('register')" class="hover:text-indigo-600">Đơn hàng</Link>
                    </nav>

                    <div class="hidden sm:flex items-center flex-1 max-w-md">
                        <div class="relative w-full">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input
                                v-model="search"
                                type="text"
                                placeholder="Tìm sản phẩm..."
                                class="w-full pl-9 pr-3 py-2 rounded-lg border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                @keyup.enter="submitSearch"
                            />
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <Link :href="auth ? route('cart.index') : route('register')" class="relative text-slate-600 hover:text-indigo-600 text-lg">
                            <i class="fas fa-cart-shopping"></i>
                            <span
                                v-if="cartCount > 0"
                                class="absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-semibold flex items-center justify-center leading-none"
                            >
                                {{ cartCount > 99 ? "99+" : cartCount }}
                            </span>
                        </Link>

                        <template v-if="auth">
                            <Link
                                v-if="isAdmin"
                                :href="route('admin.dashboard')"
                                class="hidden sm:inline text-sm font-medium text-slate-600 hover:text-indigo-600"
                            >
                                Quản trị
                            </Link>
                            <div class="hidden sm:block text-sm text-slate-700">
                                {{ auth.name }}
                            </div>
                            <button
                                type="button"
                                class="text-sm font-medium text-rose-600 hover:text-rose-700"
                                @click="logout"
                            >
                                Đăng xuất
                            </button>
                        </template>
                        <template v-else>
                            <Link :href="route('login')" class="text-sm font-medium text-slate-600 hover:text-indigo-600">
                                Đăng nhập
                            </Link>
                            <Link
                                :href="route('register')"
                                class="text-sm font-medium px-3 py-1.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700"
                            >
                                Đăng ký
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="bg-slate-800 text-slate-300 mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-sm text-center">
                <p class="font-semibold text-white text-base mb-1">ThaiHQDevShop</p>
                <p>Website bán đồ công nghệ - Điện thoại, Laptop, Phụ kiện chính hãng.</p>
                <p class="mt-2 text-slate-400">&copy; {{ new Date().getFullYear() }} ThaiHQDevShop - Huỳnh Quang Thái - 0327734818.</p>
            </div>
        </footer>
    </div>
</template>
