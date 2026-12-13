<script setup>
import { computed, ref } from "vue";
import { Link, router } from "@inertiajs/vue3";
import axios from "axios";
import ShopLayout from "@/Layouts/ShopLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const items = computed(() => props.data.items || []);
const subtotal = computed(() => props.data.subtotal || 0);
const quantity = computed(() => props.data.quantity || 0);

const processing = ref(false);

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const updateQty = async (item, newQty) => {
    const q = Math.max(1, parseInt(newQty, 10) || 1);
    try {
        const res = await axios.put(route("cart.update", item.id), { qty: q });
        if (res.data.status === 1) {
            router.reload();
        } else {
            window.Toast.fire({ icon: "error", text: res.data.message });
        }
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Không thể cập nhật giỏ hàng.",
        });
    }
};

const removeItem = async (item) => {
    const result = await window.Swal.fire({
        title: "Xoá sản phẩm?",
        text: `Bạn có chắc muốn xoá "${item.product?.title}" khỏi giỏ hàng?`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Xoá",
        cancelButtonText: "Huỷ",
        confirmButtonColor: "#4f46e5",
    });

    if (!result.isConfirmed) return;

    try {
        const res = await axios.delete(route("cart.destroy", item.id));
        if (res.data.status === 1) {
            window.Toast.fire({ icon: "success", text: res.data.message });
            router.reload();
        } else {
            window.Toast.fire({ icon: "error", text: res.data.message });
        }
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Không thể xoá sản phẩm.",
        });
    }
};

const goCheckout = () => {
    router.visit(route("checkout.index"));
};
</script>

<template>
    <ShopLayout title="Giỏ hàng">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fas fa-cart-shopping text-indigo-600"></i> Giỏ hàng của bạn
            </h1>

            <div v-if="items.length" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Danh sách sản phẩm -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="text-left font-medium px-4 py-3">Sản phẩm</th>
                                    <th class="text-right font-medium px-4 py-3 hidden sm:table-cell">Đơn giá</th>
                                    <th class="text-center font-medium px-4 py-3">Số lượng</th>
                                    <th class="text-right font-medium px-4 py-3">Thành tiền</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="item in items" :key="item.id">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-16 h-16 rounded-lg bg-slate-100 overflow-hidden shrink-0">
                                                <img
                                                    v-if="item.product?.images?.length"
                                                    :src="item.product.images[0].image"
                                                    :alt="item.product.title"
                                                    class="w-full h-full object-cover"
                                                />
                                                <div v-else class="w-full h-full flex items-center justify-center text-slate-300">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <Link
                                                    :href="route('products.show', item.product?.slug)"
                                                    class="font-medium text-slate-700 hover:text-indigo-600"
                                                >
                                                    {{ item.product?.title }}
                                                </Link>
                                                <p v-if="item.variant?.variant_name" class="text-xs text-slate-400 mt-0.5">
                                                    {{ item.variant.variant_name }}
                                                </p>
                                                <p class="text-indigo-600 font-semibold sm:hidden mt-1">
                                                    {{ formatMoney(item.final_price) }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-right text-slate-600 hidden sm:table-cell">
                                        {{ formatMoney(item.final_price) }}
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center border border-slate-200 rounded-lg overflow-hidden w-fit mx-auto">
                                            <button
                                                type="button"
                                                class="px-2 py-1.5 text-slate-600 hover:bg-slate-50"
                                                @click="updateQty(item, item.qty - 1)"
                                            >
                                                <i class="fas fa-minus text-xs"></i>
                                            </button>
                                            <input
                                                :value="item.qty"
                                                type="number"
                                                min="1"
                                                class="w-12 text-center border-0 focus:ring-0 text-sm"
                                                @change="updateQty(item, $event.target.value)"
                                            />
                                            <button
                                                type="button"
                                                class="px-2 py-1.5 text-slate-600 hover:bg-slate-50"
                                                @click="updateQty(item, item.qty + 1)"
                                            >
                                                <i class="fas fa-plus text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-right font-semibold text-slate-800">
                                        {{ formatMoney(item.final_price * item.qty) }}
                                    </td>
                                    <td class="px-4 py-4 text-right">
                                        <button
                                            type="button"
                                            class="text-rose-500 hover:text-rose-700"
                                            title="Xoá"
                                            @click="removeItem(item)"
                                        >
                                            <i class="fas fa-trash-can"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <Link
                        :href="route('products.index')"
                        class="inline-flex items-center gap-2 mt-4 text-sm font-medium text-indigo-600 hover:text-indigo-700"
                    >
                        <i class="fas fa-arrow-left"></i> Tiếp tục mua sắm
                    </Link>
                </div>

                <!-- Tóm tắt -->
                <aside class="lg:col-span-1">
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 lg:sticky lg:top-20">
                        <h2 class="font-bold text-slate-800 mb-4">Tóm tắt đơn hàng</h2>
                        <div class="space-y-2 text-sm text-slate-600">
                            <div class="flex justify-between">
                                <span>Số lượng sản phẩm</span>
                                <span class="font-medium text-slate-700">{{ quantity }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Tạm tính</span>
                                <span class="font-medium text-slate-700">{{ formatMoney(subtotal) }}</span>
                            </div>
                        </div>
                        <div class="border-t border-slate-100 my-4"></div>
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-slate-800">Tổng cộng</span>
                            <span class="text-xl font-bold text-indigo-600">{{ formatMoney(subtotal) }}</span>
                        </div>
                        <button
                            type="button"
                            class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60"
                            :disabled="processing"
                            @click="goCheckout"
                        >
                            <i class="fas fa-credit-card"></i> Tiến hành thanh toán
                        </button>
                    </div>
                </aside>
            </div>

            <!-- Giỏ trống -->
            <div v-else class="bg-white border border-dashed border-slate-200 rounded-xl p-16 text-center">
                <i class="fas fa-cart-shopping text-slate-300 text-5xl mb-4"></i>
                <p class="text-lg font-medium text-slate-600">Giỏ hàng của bạn đang trống</p>
                <p class="text-sm text-slate-400 mt-1 mb-5">Hãy thêm sản phẩm vào giỏ để tiếp tục mua sắm.</p>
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
