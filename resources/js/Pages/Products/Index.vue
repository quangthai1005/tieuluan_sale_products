<script setup>
import { computed, reactive } from "vue";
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

const products = computed(() => props.data.products || { data: [], links: [], total: 0 });
const categories = computed(() => props.data.categories || []);
const brands = computed(() => props.data.brands || []);
const filters = props.data.filters || {};

const form = reactive({
    search: filters.search || "",
    category: filters.category || "",
    brand: filters.brand || "",
    min_price: filters.min_price || "",
    max_price: filters.max_price || "",
    sort: filters.sort || "newest",
});

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const applyFilter = () => {
    const query = {};
    Object.keys(form).forEach((key) => {
        if (form[key] !== "" && form[key] !== null) {
            query[key] = form[key];
        }
    });
    router.get(route("products.index"), query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const resetFilter = () => {
    form.search = "";
    form.category = "";
    form.brand = "";
    form.min_price = "";
    form.max_price = "";
    form.sort = "newest";
    router.get(route("products.index"), {}, { preserveScroll: true, replace: true });
};
</script>

<template>
    <ShopLayout title="Sản phẩm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 class="text-2xl font-bold text-slate-800 mb-6">Danh sách sản phẩm</h1>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Bộ lọc -->
                <aside class="lg:col-span-1">
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 space-y-4 lg:sticky lg:top-20">
                        <h2 class="font-semibold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-filter text-indigo-600"></i> Bộ lọc
                        </h2>

                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Tìm kiếm</label>
                            <input
                                v-model="form.search"
                                type="text"
                                placeholder="Tên hoặc mã sản phẩm..."
                                class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                @keyup.enter="applyFilter"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Danh mục</label>
                            <select
                                v-model="form.category"
                                class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            >
                                <option value="">Tất cả danh mục</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.slug">
                                    {{ cat.name }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Thương hiệu</label>
                            <select
                                v-model="form.brand"
                                class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            >
                                <option value="">Tất cả thương hiệu</option>
                                <option v-for="b in brands" :key="b.id" :value="b.slug">
                                    {{ b.name }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Khoảng giá</label>
                            <div class="flex items-center gap-2">
                                <input
                                    v-model="form.min_price"
                                    type="number"
                                    min="0"
                                    placeholder="Từ"
                                    class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                />
                                <span class="text-slate-400">-</span>
                                <input
                                    v-model="form.max_price"
                                    type="number"
                                    min="0"
                                    placeholder="Đến"
                                    class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Sắp xếp</label>
                            <select
                                v-model="form.sort"
                                class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                @change="applyFilter"
                            >
                                <option value="newest">Mới nhất</option>
                                <option value="price_asc">Giá tăng dần</option>
                                <option value="price_desc">Giá giảm dần</option>
                            </select>
                        </div>

                        <div class="flex gap-2 pt-1">
                            <button
                                type="button"
                                class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700"
                                @click="applyFilter"
                            >
                                <i class="fas fa-magnifying-glass"></i> Lọc
                            </button>
                            <button
                                type="button"
                                class="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50"
                                @click="resetFilter"
                            >
                                Xoá
                            </button>
                        </div>
                    </div>
                </aside>

                <!-- Kết quả -->
                <section class="lg:col-span-3">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-sm text-slate-500">
                            Tìm thấy <span class="font-semibold text-slate-700">{{ products.total }}</span> sản phẩm
                        </p>
                    </div>

                    <div v-if="products.data && products.data.length" class="grid grid-cols-2 sm:grid-cols-3 gap-4 sm:gap-5">
                        <Link
                            v-for="product in products.data"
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

                    <div v-else class="bg-white border border-dashed border-slate-200 rounded-xl p-12 text-center text-slate-400">
                        <i class="fas fa-face-frown text-4xl mb-3"></i>
                        <p class="text-lg font-medium text-slate-500">Không tìm thấy sản phẩm phù hợp</p>
                        <p class="text-sm mt-1">Hãy thử điều chỉnh bộ lọc của bạn.</p>
                        <button
                            type="button"
                            class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700"
                            @click="resetFilter"
                        >
                            <i class="fas fa-rotate-left"></i> Xoá bộ lọc
                        </button>
                    </div>

                    <!-- Phân trang -->
                    <nav
                        v-if="products.links && products.links.length > 3"
                        class="mt-8 flex flex-wrap items-center justify-center gap-1"
                    >
                        <template v-for="(link, index) in products.links" :key="index">
                            <span
                                v-if="!link.url"
                                class="px-3 py-2 text-sm rounded-lg text-slate-300 cursor-not-allowed select-none"
                            >
                                <i v-if="index === 0" class="fas fa-chevron-left"></i>
                                <i v-else-if="index === products.links.length - 1" class="fas fa-chevron-right"></i>
                                <span v-else v-html="link.label"></span>
                            </span>
                            <Link
                                v-else
                                :href="link.url"
                                preserve-scroll
                                class="px-3 py-2 text-sm rounded-lg border"
                                :class="
                                    link.active
                                        ? 'bg-indigo-600 text-white border-indigo-600'
                                        : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                                "
                            >
                                <i v-if="index === 0" class="fas fa-chevron-left"></i>
                                <i v-else-if="index === products.links.length - 1" class="fas fa-chevron-right"></i>
                                <span v-else v-html="link.label"></span>
                            </Link>
                        </template>
                    </nav>
                </section>
            </div>
        </div>
    </ShopLayout>
</template>
