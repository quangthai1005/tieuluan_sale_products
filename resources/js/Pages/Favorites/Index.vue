<script setup>
import { computed } from "vue";
import { Link, router } from "@inertiajs/vue3";
import axios from "axios";
import ShopLayout from "@/Layouts/ShopLayout.vue";
import { useFavorites } from "@/composables/useFavorites";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const items = computed(() => props.data.items || []);

const { applyToggle } = useFavorites();

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const removeItem = async (item) => {
    const result = await window.Swal.fire({
        title: "Bỏ yêu thích?",
        text: `Bạn có chắc muốn bỏ "${item.product?.title}" khỏi danh sách yêu thích?`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Bỏ yêu thích",
        cancelButtonText: "Huỷ",
        confirmButtonColor: "#4f46e5",
    });

    if (!result.isConfirmed) return;

    try {
        const res = await axios.delete(route("favorites.destroy", item.id));
        if (res.data.status === 1) {
            applyToggle(item.product_id, false);
            window.Toast.fire({ icon: "success", text: res.data.message });
            router.reload({ only: ["data"] });
        } else {
            window.Toast.fire({ icon: "error", text: res.data.message });
        }
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Không thể bỏ yêu thích.",
        });
    }
};
</script>

<template>
    <ShopLayout title="Sản phẩm yêu thích">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fas fa-heart text-rose-500"></i> Sản phẩm yêu thích
            </h1>

            <div v-if="items.length" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
                <div
                    v-for="item in items"
                    :key="item.id"
                    class="group bg-white rounded-xl border border-slate-100 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col relative"
                >
                    <Link :href="route('products.show', item.product?.slug)" class="relative aspect-square bg-slate-100 overflow-hidden block">
                        <img
                            v-if="item.product?.images?.length"
                            :src="item.product.images[0].image"
                            :alt="item.product.title"
                            class="w-full h-full object-cover group-hover:scale-105 transition"
                        />
                        <div v-else class="w-full h-full flex items-center justify-center text-slate-300 text-4xl">
                            <i class="fas fa-image"></i>
                        </div>
                        <span
                            v-if="item.product?.is_featured"
                            class="absolute top-2 left-2 px-2 py-0.5 text-xs font-semibold bg-indigo-600 text-white rounded"
                        >
                            Nổi bật
                        </span>
                    </Link>

                    <button
                        type="button"
                        class="absolute top-2 right-2 w-8 h-8 rounded-full bg-white/90 text-rose-500 hover:bg-white flex items-center justify-center shadow"
                        title="Bỏ yêu thích"
                        @click="removeItem(item)"
                    >
                        <i class="fas fa-heart"></i>
                    </button>

                    <div class="p-3 flex flex-col flex-1">
                        <p class="text-xs text-slate-400">{{ item.product?.brand?.name }}</p>
                        <Link
                            :href="route('products.show', item.product?.slug)"
                            class="text-sm font-medium text-slate-800 mt-1 h-10 overflow-hidden hover:text-indigo-600"
                        >
                            {{ item.product?.title }}
                        </Link>
                        <p class="text-indigo-600 font-bold mt-2">{{ formatMoney(item.product?.original_price) }}</p>
                    </div>
                </div>
            </div>

            <div v-else class="bg-white border border-dashed border-slate-200 rounded-xl p-16 text-center">
                <i class="fas fa-heart text-slate-300 text-5xl mb-4"></i>
                <p class="text-lg font-medium text-slate-600">Danh sách yêu thích đang trống</p>
                <p class="text-sm text-slate-400 mt-1 mb-5">Hãy thêm sản phẩm bạn thích vào để xem lại sau.</p>
                <Link
                    :href="route('products.index')"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700"
                >
                    <i class="fas fa-bag-shopping"></i> Mua sắm ngay
                </Link>
            </div>
        </div>
    </ShopLayout>
</template>
