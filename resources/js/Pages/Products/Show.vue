<script setup>
import { computed, ref } from "vue";
import { router, usePage } from "@inertiajs/vue3";
import axios from "axios";
import ShopLayout from "@/Layouts/ShopLayout.vue";
import { useCartCount } from "@/composables/useCartCount";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const page = usePage();
const { setCount } = useCartCount();

const product = computed(() => props.data.product || {});
const images = computed(() => product.value.images || []);
const variants = computed(() => product.value.variants || []);
const reviews = computed(() => product.value.reviews || []);

const activeImage = ref(images.value[0]?.image || null);
const selectedVariantId = ref(null);
const qty = ref(1);
const adding = ref(false);

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const selectedVariant = computed(() => variants.value.find((v) => v.id === selectedVariantId.value) || null);

const currentPrice = computed(() => {
    if (selectedVariant.value) {
        return selectedVariant.value.price > 0 ? selectedVariant.value.price : selectedVariant.value.original_price;
    }
    return product.value.original_price;
});

const currentOriginalPrice = computed(() => {
    if (selectedVariant.value && selectedVariant.value.original_price > 0) {
        return selectedVariant.value.original_price;
    }
    return null;
});

const decreaseQty = () => {
    if (qty.value > 1) qty.value -= 1;
};
const increaseQty = () => {
    qty.value += 1;
};

const addToCart = async (buyNow = false) => {
    if (!page.props.$auth) {
        window.Toast.fire({ icon: "info", text: "Vui lòng đăng ký tài khoản để đặt hàng" });
        router.visit(route("register"));
        return;
    }
    if (adding.value) return;
    adding.value = true;
    try {
        const res = await axios.post(route("cart.store"), {
            product_id: product.value.id,
            variant_id: selectedVariantId.value,
            qty: qty.value,
        });
        if (res.data.status === 1) {
            window.Toast.fire({ icon: "success", text: res.data.message });
            setCount(res.data.data?.count);
            if (buyNow) {
                router.visit(route("checkout.index"));
            }
        } else {
            window.Toast.fire({ icon: "error", text: res.data.message });
        }
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Có lỗi xảy ra, vui lòng thử lại.",
        });
    } finally {
        adding.value = false;
    }
};
</script>

<template>
    <ShopLayout :title="product.title || 'Chi tiết sản phẩm'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Breadcrumb -->
            <nav class="text-sm text-slate-400 mb-4">
                <a :href="route('home')" class="hover:text-indigo-600">Trang chủ</a>
                <span class="mx-2">/</span>
                <a :href="route('products.index')" class="hover:text-indigo-600">Sản phẩm</a>
                <span class="mx-2">/</span>
                <span class="text-slate-600">{{ product.title }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Ảnh -->
                <div>
                    <div class="aspect-square bg-slate-100 rounded-xl overflow-hidden border border-slate-100">
                        <img
                            v-if="activeImage"
                            :src="activeImage"
                            :alt="product.title"
                            class="w-full h-full object-cover"
                        />
                        <div v-else class="w-full h-full flex items-center justify-center text-slate-300 text-6xl">
                            <i class="fas fa-image"></i>
                        </div>
                    </div>

                    <div v-if="images.length > 1" class="mt-3 grid grid-cols-5 gap-2">
                        <button
                            v-for="img in images"
                            :key="img.id"
                            type="button"
                            class="aspect-square rounded-lg overflow-hidden border-2 bg-slate-100"
                            :class="activeImage === img.image ? 'border-indigo-600' : 'border-transparent hover:border-slate-300'"
                            @click="activeImage = img.image"
                        >
                            <img :src="img.image" :alt="product.title" class="w-full h-full object-cover" />
                        </button>
                    </div>
                </div>

                <!-- Thông tin -->
                <div>
                    <p v-if="product.brand" class="text-sm text-indigo-600 font-medium">{{ product.brand.name }}</p>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-800 mt-1">{{ product.title }}</h1>

                    <div class="flex items-center gap-3 mt-3">
                        <span class="text-3xl font-bold text-indigo-600">{{ formatMoney(currentPrice) }}</span>
                        <span v-if="currentOriginalPrice && currentOriginalPrice > currentPrice" class="text-lg text-slate-400 line-through">
                            {{ formatMoney(currentOriginalPrice) }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 mt-3 text-sm text-slate-500">
                        <span v-if="product.sku"><i class="fas fa-barcode mr-1"></i>SKU: {{ product.sku }}</span>
                        <span>
                            <i class="fas fa-boxes-stacked mr-1"></i>
                            Còn: {{ selectedVariant ? selectedVariant.qty : product.qty }} sản phẩm
                        </span>
                    </div>

                    <!-- Variant -->
                    <div v-if="variants.length" class="mt-6">
                        <p class="text-sm font-medium text-slate-700 mb-2">Phân loại:</p>
                        <div class="flex flex-wrap gap-2">
                            <button
                                v-for="variant in variants"
                                :key="variant.id"
                                type="button"
                                class="px-3 py-2 rounded-lg border text-sm font-medium transition"
                                :class="
                                    selectedVariantId === variant.id
                                        ? 'border-indigo-600 bg-indigo-50 text-indigo-700'
                                        : 'border-slate-200 text-slate-600 hover:border-slate-300'
                                "
                                @click="selectedVariantId = variant.id"
                            >
                                {{ variant.variant_name }}
                            </button>
                        </div>
                    </div>

                    <!-- Số lượng -->
                    <div class="mt-6 flex items-center gap-4">
                        <p class="text-sm font-medium text-slate-700">Số lượng:</p>
                        <div class="flex items-center border border-slate-200 rounded-lg overflow-hidden">
                            <button type="button" class="px-3 py-2 text-slate-600 hover:bg-slate-50" @click="decreaseQty">
                                <i class="fas fa-minus text-xs"></i>
                            </button>
                            <input
                                v-model.number="qty"
                                type="number"
                                min="1"
                                class="w-14 text-center border-0 focus:ring-0 text-sm"
                            />
                            <button type="button" class="px-3 py-2 text-slate-600 hover:bg-slate-50" @click="increaseQty">
                                <i class="fas fa-plus text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Hành động -->
                    <div class="mt-6 flex flex-col sm:flex-row gap-3">
                        <button
                            type="button"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60"
                            :disabled="adding"
                            @click="addToCart(false)"
                        >
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                        </button>
                        <button
                            type="button"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-indigo-600 text-indigo-700 font-semibold hover:bg-indigo-50 disabled:opacity-60"
                            :disabled="adding"
                            @click="addToCart(true)"
                        >
                            <i class="fas fa-bolt"></i> Mua ngay
                        </button>
                    </div>

                    <!-- Bảo hành -->
                    <div v-if="product.warranty_period || product.warranty_policy" class="mt-6 bg-slate-50 rounded-xl p-4 text-sm text-slate-600 space-y-2">
                        <p v-if="product.warranty_period">
                            <i class="fas fa-shield-halved text-indigo-600 mr-2"></i>
                            <span class="font-medium text-slate-700">Bảo hành:</span> {{ product.warranty_period }}
                        </p>
                        <p v-if="product.warranty_policy">
                            <i class="fas fa-circle-info text-indigo-600 mr-2"></i>
                            <span class="font-medium text-slate-700">Chính sách:</span> {{ product.warranty_policy }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Mô tả + thông số -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-10">
                <div class="lg:col-span-2 bg-white rounded-xl border border-slate-100 shadow-sm p-6">
                    <h2 class="text-lg font-bold text-slate-800 mb-3">Mô tả sản phẩm</h2>
                    <p class="text-slate-600 text-sm whitespace-pre-line">
                        {{ product.description || "Chưa có mô tả cho sản phẩm này." }}
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6">
                    <h2 class="text-lg font-bold text-slate-800 mb-3">Thông số kỹ thuật</h2>
                    <p v-if="product.specifications" class="text-slate-600 text-sm whitespace-pre-line">
                        {{ product.specifications }}
                    </p>
                    <p v-else class="text-slate-400 text-sm">Chưa có thông số kỹ thuật.</p>
                </div>
            </div>

            <!-- Đánh giá -->
            <div class="mt-10 bg-white rounded-xl border border-slate-100 shadow-sm p-6">
                <h2 class="text-lg font-bold text-slate-800 mb-4">
                    Đánh giá sản phẩm
                    <span class="text-sm font-normal text-slate-400">({{ reviews.length }})</span>
                </h2>

                <div v-if="reviews.length" class="space-y-4">
                    <div v-for="review in reviews" :key="review.id" class="border-b border-slate-100 pb-4 last:border-0 last:pb-0">
                        <div class="flex items-center justify-between">
                            <p class="font-medium text-slate-700">{{ review.user?.name || "Khách hàng" }}</p>
                            <div class="text-amber-400 text-sm">
                                <i
                                    v-for="star in 5"
                                    :key="star"
                                    class="fas fa-star"
                                    :class="star <= (review.rating || 0) ? 'text-amber-400' : 'text-slate-200'"
                                ></i>
                            </div>
                        </div>
                        <p class="text-slate-600 text-sm mt-1">{{ review.comment }}</p>
                    </div>
                </div>

                <p v-else class="text-slate-400 text-sm">Chưa có đánh giá nào cho sản phẩm này.</p>
            </div>
        </div>
    </ShopLayout>
</template>
