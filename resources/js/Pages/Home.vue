<script setup>
import { computed } from "vue";
import { Link, router, usePage } from "@inertiajs/vue3";
import axios from "axios";
import ShopLayout from "@/Layouts/ShopLayout.vue";
import { useFavorites } from "@/composables/useFavorites";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const page = usePage();
const auth = computed(() => page.props.$auth);

const { isFavorited, applyToggle } = useFavorites();

const toggleFavorite = async (product) => {
    if (!auth.value) {
        router.visit(route("login"));
        return;
    }
    try {
        const res = await axios.post(route("favorites.store"), { product_id: product.id });
        if (res.data.status === 1) {
            applyToggle(product.id, res.data.data.favorited, res.data.data.count);
            window.Toast.fire({ icon: "success", text: res.data.message });
        } else {
            window.Toast.fire({ icon: "error", text: res.data.message });
        }
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Có lỗi xảy ra, vui lòng thử lại.",
        });
    }
};

const featured = computed(() => props.data.featured || []);
const newest = computed(() => props.data.newest || []);
const categories = computed(() => props.data.categories || []);

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const goCategory = (slug) => {
    router.get(route("products.index"), { category: slug });
};
</script>

<template>
    <ShopLayout title="Trang chủ">
        <!-- Banner -->
        <section class="bg-gradient-to-r from-indigo-600 to-indigo-500 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
                <div class="max-w-2xl">
                    <p class="text-indigo-100 font-medium mb-2">Chào mừng đến với ThaiHQDevShop</p>
                    <h1 class="text-3xl sm:text-5xl font-bold leading-tight">
                        Đồ công nghệ chính hãng, giá tốt mỗi ngày
                    </h1>
                    <p class="mt-4 text-indigo-100 text-base sm:text-lg">
                        Điện thoại, laptop và phụ kiện chính hãng với bảo hành đầy đủ và giao hàng nhanh.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <Link
                            :href="route('products.index')"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-white text-indigo-700 font-semibold hover:bg-indigo-50"
                        >
                            <i class="fas fa-bag-shopping"></i>
                            Mua sắm ngay
                        </Link>
                        <Link
                            :href="route('products.index', { sort: 'price_asc' })"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-indigo-700/40 border border-indigo-300/40 text-white font-semibold hover:bg-indigo-700/60"
                        >
                            <i class="fas fa-tags"></i>
                            Ưu đãi giá tốt
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-14">
            <!-- Danh mục -->
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-800">Danh mục sản phẩm</h2>
                </div>

                <div v-if="categories.length" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    <button
                        v-for="cat in categories"
                        :key="cat.id"
                        type="button"
                        class="group bg-white rounded-xl border border-slate-100 p-4 flex flex-col items-center gap-3 shadow-sm hover:shadow-md hover:border-indigo-200 transition"
                        @click="goCategory(cat.slug)"
                    >
                        <span class="w-16 h-16 rounded-full bg-slate-100 overflow-hidden flex items-center justify-center">
                            <img
                                v-if="cat.image"
                                :src="cat.image"
                                :alt="cat.name"
                                class="w-full h-full object-cover"
                            />
                            <i v-else class="fas fa-layer-group text-slate-300 text-2xl"></i>
                        </span>
                        <span class="text-sm font-medium text-slate-700 text-center group-hover:text-indigo-600">
                            {{ cat.name }}
                        </span>
                    </button>
                </div>

                <div v-else class="bg-white border border-dashed border-slate-200 rounded-xl p-8 text-center text-slate-400">
                    <i class="fas fa-layer-group text-3xl mb-2"></i>
                    <p>Chưa có danh mục nào.</p>
                </div>
            </section>

            <!-- Sản phẩm nổi bật -->
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-800">
                        <i class="fas fa-star text-amber-400 mr-2"></i>Sản phẩm nổi bật
                    </h2>
                    <Link :href="route('products.index')" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">
                        Xem tất cả <i class="fas fa-arrow-right ml-1"></i>
                    </Link>
                </div>

                <div v-if="featured.length" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
                    <Link
                        v-for="product in featured"
                        :key="product.id"
                        :href="route('products.show', product.slug)"
                        class="group bg-white rounded-xl border border-slate-100 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col"
                    >
                        <div class="relative aspect-square bg-slate-100 overflow-hidden">
                            <img
                                v-if="product.images && product.images.length"
                                :src="product.images[0].image"
                                :alt="product.title"
                                class="w-full h-full object-cover group-hover:scale-105 transition"
                            />
                            <div v-else class="w-full h-full flex items-center justify-center text-slate-300 text-4xl">
                                <i class="fas fa-image"></i>
                            </div>
                            <span
                                v-if="product.is_featured"
                                class="absolute top-2 left-2 px-2 py-0.5 text-xs font-semibold bg-indigo-600 text-white rounded"
                            >
                                Nổi bật
                            </span>
                            <button
                                type="button"
                                class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/90 hover:bg-white flex items-center justify-center shadow"
                                :class="isFavorited(product.id) ? 'text-rose-500' : 'text-slate-400'"
                                :title="isFavorited(product.id) ? 'Bỏ yêu thích' : 'Yêu thích'"
                                @click.prevent.stop="toggleFavorite(product)"
                            >
                                <i :class="isFavorited(product.id) ? 'fas fa-heart' : 'far fa-heart'"></i>
                            </button>
                        </div>
                        <div class="p-3 flex flex-col flex-1">
                            <p class="text-xs text-slate-400">{{ product.brand?.name }}</p>
                            <p class="text-sm font-medium text-slate-800 mt-1 h-10 overflow-hidden">{{ product.title }}</p>
                            <p class="text-indigo-600 font-bold mt-2">{{ formatMoney(product.original_price) }}</p>
                        </div>
                    </Link>
                </div>

                <div v-else class="bg-white border border-dashed border-slate-200 rounded-xl p-8 text-center text-slate-400">
                    <i class="fas fa-box-open text-3xl mb-2"></i>
                    <p>Chưa có sản phẩm nổi bật.</p>
                </div>
            </section>

            <!-- Sản phẩm mới -->
            <section>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-800">
                        <i class="fas fa-bolt text-indigo-500 mr-2"></i>Sản phẩm mới
                    </h2>
                    <Link :href="route('products.index')" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">
                        Xem tất cả <i class="fas fa-arrow-right ml-1"></i>
                    </Link>
                </div>

                <div v-if="newest.length" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
                    <Link
                        v-for="product in newest"
                        :key="product.id"
                        :href="route('products.show', product.slug)"
                        class="group bg-white rounded-xl border border-slate-100 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col"
                    >
                        <div class="relative aspect-square bg-slate-100 overflow-hidden">
                            <img
                                v-if="product.images && product.images.length"
                                :src="product.images[0].image"
                                :alt="product.title"
                                class="w-full h-full object-cover group-hover:scale-105 transition"
                            />
                            <div v-else class="w-full h-full flex items-center justify-center text-slate-300 text-4xl">
                                <i class="fas fa-image"></i>
                            </div>
                            <span
                                v-if="product.is_featured"
                                class="absolute top-2 left-2 px-2 py-0.5 text-xs font-semibold bg-indigo-600 text-white rounded"
                            >
                                Nổi bật
                            </span>
                            <button
                                type="button"
                                class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/90 hover:bg-white flex items-center justify-center shadow"
                                :class="isFavorited(product.id) ? 'text-rose-500' : 'text-slate-400'"
                                :title="isFavorited(product.id) ? 'Bỏ yêu thích' : 'Yêu thích'"
                                @click.prevent.stop="toggleFavorite(product)"
                            >
                                <i :class="isFavorited(product.id) ? 'fas fa-heart' : 'far fa-heart'"></i>
                            </button>
                        </div>
                        <div class="p-3 flex flex-col flex-1">
                            <p class="text-xs text-slate-400">{{ product.brand?.name }}</p>
                            <p class="text-sm font-medium text-slate-800 mt-1 h-10 overflow-hidden">{{ product.title }}</p>
                            <p class="text-indigo-600 font-bold mt-2">{{ formatMoney(product.original_price) }}</p>
                        </div>
                    </Link>
                </div>

                <div v-else class="bg-white border border-dashed border-slate-200 rounded-xl p-8 text-center text-slate-400">
                    <i class="fas fa-box-open text-3xl mb-2"></i>
                    <p>Chưa có sản phẩm mới.</p>
                </div>
            </section>
        </div>
    </ShopLayout>
</template>
