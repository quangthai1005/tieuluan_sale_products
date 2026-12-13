<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import ShopLayout from "@/Layouts/ShopLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const order = computed(() => props.data.order || {});
const details = computed(() => order.value.details || []);

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const formatDate = (d) => (d ? new Date(d).toLocaleString("vi-VN") : "");
</script>

<template>
    <ShopLayout title="Đặt hàng thành công">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 text-center">
                <div class="w-20 h-20 mx-auto rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 text-4xl">
                    <i class="fas fa-circle-check"></i>
                </div>
                <h1 class="text-2xl font-bold text-slate-800 mt-5">Đặt hàng thành công!</h1>
                <p class="text-slate-500 mt-2">
                    Cảm ơn bạn đã mua sắm. Đơn hàng của bạn đang được xử lý.
                </p>

                <div class="mt-6 inline-flex flex-wrap justify-center gap-6 text-sm">
                    <div>
                        <p class="text-slate-400">Mã đơn hàng</p>
                        <p class="font-bold text-slate-800 text-lg">{{ order.order_code }}</p>
                    </div>
                    <div v-if="order.created_at">
                        <p class="text-slate-400">Ngày đặt</p>
                        <p class="font-medium text-slate-700">{{ formatDate(order.created_at) }}</p>
                    </div>
                </div>
            </div>

            <!-- Sản phẩm -->
            <div class="bg-white rounded-xl border border-slate-100 shadow-sm mt-6 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h2 class="font-bold text-slate-800">Sản phẩm đã đặt</h2>
                </div>

                <table v-if="details.length" class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="text-left font-medium px-5 py-3">Sản phẩm</th>
                            <th class="text-center font-medium px-5 py-3">SL</th>
                            <th class="text-right font-medium px-5 py-3">Đơn giá</th>
                            <th class="text-right font-medium px-5 py-3">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="(detail, index) in details" :key="index">
                            <td class="px-5 py-3 text-slate-700">{{ detail.product_name }}</td>
                            <td class="px-5 py-3 text-center text-slate-600">{{ detail.quantity }}</td>
                            <td class="px-5 py-3 text-right text-slate-600">{{ formatMoney(detail.price) }}</td>
                            <td class="px-5 py-3 text-right font-medium text-slate-800">
                                {{ formatMoney(detail.total_price) }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="px-5 py-4 border-t border-slate-100 space-y-2 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Phí vận chuyển</span>
                        <span>{{ formatMoney(order.shipping_fee) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-slate-800">Tổng tiền</span>
                        <span class="text-xl font-bold text-indigo-600">{{ formatMoney(order.total_amount) }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-6">
                <Link
                    :href="route('orders.show', order.id)"
                    class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700"
                >
                    <i class="fas fa-receipt"></i> Xem đơn hàng
                </Link>
                <Link
                    :href="route('home')"
                    class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50"
                >
                    <i class="fas fa-house"></i> Về trang chủ
                </Link>
            </div>
        </div>
    </ShopLayout>
</template>
