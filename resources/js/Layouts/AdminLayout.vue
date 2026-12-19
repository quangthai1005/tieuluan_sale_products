<script setup>
import { computed, ref } from "vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";

defineProps({
    title: String,
});

const page = usePage();
const auth = computed(() => page.props.$auth);
const roles = computed(() => page.props.$roles || []);
const sidebarOpen = ref(false);

const menu = [
    { label: "Tổng quan", route: "admin.dashboard", icon: "fa-gauge-high", roles: ["admin", "order_manager", "product_manager", "category_manager"] },
    { label: "Danh mục", route: "admin.categories.index", icon: "fa-layer-group", roles: ["admin", "category_manager"] },
    { label: "Danh mục con", route: "admin.sub-categories.index", icon: "fa-sitemap", roles: ["admin", "category_manager"] },
    { label: "Thương hiệu", route: "admin.brands.index", icon: "fa-tags", roles: ["admin", "category_manager"] },
    { label: "Sản phẩm", route: "admin.products.index", icon: "fa-box", roles: ["admin", "product_manager"] },
    { label: "Đơn hàng", route: "admin.orders.index", icon: "fa-receipt", roles: ["admin", "order_manager"] },
    { label: "Người dùng", route: "admin.users.index", icon: "fa-users", roles: ["admin"] },
];

// Chỉ hiển thị menu mà role hiện tại được phép truy cập.
const visibleMenu = computed(() =>
    menu.filter((item) => item.roles.some((role) => roles.value.includes(role)))
);

const isActive = (name) => route().current(name);

const logout = () => {
    router.post(route("admin.logout"));
};
</script>

<template>
    <div class="min-h-screen flex bg-slate-100">
        <Head :title="title" />

        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 transform transition-transform duration-200 lg:translate-x-0 lg:static lg:inset-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="h-16 flex items-center gap-2 px-5 border-b border-slate-800">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-600 text-white">
                    <i class="fas fa-microchip"></i>
                </span>
                <span class="text-lg font-bold text-white">ThaiHQDevShop</span>
                <span class="text-xs px-2 py-0.5 rounded bg-slate-700 text-slate-300 ml-auto">Admin</span>
            </div>

            <nav class="p-3 space-y-1">
                <Link
                    v-for="item in visibleMenu"
                    :key="item.route"
                    :href="route(item.route)"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition"
                    :class="
                        isActive(item.route)
                            ? 'bg-indigo-600 text-white'
                            : 'hover:bg-slate-800 hover:text-white'
                    "
                >
                    <i class="fas w-5 text-center" :class="item.icon"></i>
                    {{ item.label }}
                </Link>
            </nav>

            <div class="absolute bottom-0 w-full p-3 border-t border-slate-800">
                <Link
                    :href="route('home')"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-800 hover:text-white"
                >
                    <i class="fas fa-store w-5 text-center"></i>
                    Về cửa hàng
                </Link>
            </div>
        </aside>

        <div
            v-if="sidebarOpen"
            class="fixed inset-0 bg-black/40 z-40 lg:hidden"
            @click="sidebarOpen = false"
        ></div>

        <!-- Main -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-4 sm:px-6 sticky top-0 z-30">
                <button class="lg:hidden text-slate-600 text-xl" @click="sidebarOpen = !sidebarOpen">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="ml-auto flex items-center gap-4">
                    <span class="text-sm text-slate-600">{{ auth?.name }}</span>
                    <button
                        type="button"
                        class="text-sm font-medium text-rose-600 hover:text-rose-700"
                        @click="logout"
                    >
                        Đăng xuất
                    </button>
                </div>
            </header>

            <main class="p-4 sm:p-6 flex-1">
                <slot />
            </main>
        </div>
    </div>
</template>
