<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import ShopLayout from "@/Layouts/ShopLayout.vue";
import { useCancelOrder } from "@/composables/useCancelOrder";
import { useReorderOrder } from "@/composables/useReorderOrder";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const orders = computed(() => props.data.orders || []);

const { cancelOrder, cancellingId } = useCancelOrder();
const { reorderOrder, reorderingId } = useReorderOrder();

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const formatDate = (d) => (d ? new Date(d).toLocaleString("vi-VN") : "");

const statusMap = {
    pending: { label: "Chờ xử lý", class: "bg-amber-100 text-amber-700" },
    confirmed: { label: "Đã xác nhận", class: "bg-blue-100 text-blue-700" },
    shipping: { label: "Đang giao", class: "bg-indigo-100 text-indigo-700" },
    completed: { label: "Hoàn thành", class: "bg-emerald-100 text-emerald-700" },
    cancelled: { label: "Đã huỷ", class: "bg-rose-100 text-rose-700" },
};

const statusInfo = (status) => statusMap[status] || { label: status, class: "bg-slate-100 text-slate-700" };

const paymentLabel = (method) => {
    if (method === "cod") return "Thanh toán khi nhận hàng (COD)";
    if (method === "vnpay") return "Thanh toán qua VNPay";
    if (method === "bank") return "Chuyển khoản ngân hàng";
    return method || "Chưa xác định";
};

const paymentStatusMap = {
    paid: { label: "Đã thanh toán", class: "bg-emerald-100 text-emerald-700", icon: "fa-circle-check" },
    unpaid: { label: "Chưa thanh toán", class: "bg-amber-100 text-amber-700", icon: "fa-clock" },
    failed: { label: "Thanh toán thất bại", class: "bg-rose-100 text-rose-700", icon: "fa-circle-xmark" },
};

const paymentStatusInfo = (status) => paymentStatusMap[status] || paymentStatusMap.unpaid;
</script>

<template>
    <ShopLayout title="Đơn hàng của tôi">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fas fa-receipt text-indigo-600"></i> Đơn hàng của tôi
            </h1>

            <div v-if="orders.length" class="space-y-4">
                <div
                    v-for="order in orders"
                    :key="order.id"
                    class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 flex flex-col sm:flex-row sm:items-center gap-4"
                >
                    <div class="flex-1">
                        <div class="flex items-center gap-3 flex-wrap">
                            <p class="font-bold text-slate-800">#{{ order.order_code }}</p>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                :class="statusInfo(order.status).class"
                            >
                                {{ statusInfo(order.status).label }}
                            </span>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-semibold inline-flex items-center gap-1"
                                :class="paymentStatusInfo(order.payment_status).class"
                            >
                                <i class="fas" :class="paymentStatusInfo(order.payment_status).icon"></i>
                                {{ paymentStatusInfo(order.payment_status).label }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-400 mt-1">
                            <i class="fas fa-clock mr-1"></i> {{ formatDate(order.created_at) }}
                        </p>
                        <p class="text-sm text-slate-500 mt-0.5">
                            <i class="fas fa-wallet text-indigo-500 mr-1"></i> {{ paymentLabel(order.payment_method) }}
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-lg font-bold text-indigo-600">{{ formatMoney(order.total_amount) }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <Link
                            :href="route('orders.show', order.id)"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-indigo-600 text-indigo-700 text-sm font-semibold hover:bg-indigo-50"
                        >
                            <i class="fas fa-eye"></i> Chi tiết
                        </Link>
                        <button
                            v-if="order.status === 'pending'"
                            type="button"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-rose-500 text-rose-600 text-sm font-semibold hover:bg-rose-50 disabled:opacity-60"
                            :disabled="cancellingId === order.id"
                            @click="cancelOrder(order)"
                        >
                            <i class="fas fa-ban"></i> Huỷ đơn
                        </button>
                        <button
                            v-if="order.status === 'cancelled'"
                            type="button"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-emerald-600 text-emerald-700 text-sm font-semibold hover:bg-emerald-50 disabled:opacity-60"
                            :disabled="reorderingId === order.id"
                            @click="reorderOrder(order)"
                        >
                            <i class="fas fa-rotate-right"></i> Đặt lại đơn
                        </button>
                    </div>
                </div>
            </div>

            <div v-else class="bg-white border border-dashed border-slate-200 rounded-xl p-16 text-center">
                <i class="fas fa-receipt text-slate-300 text-5xl mb-4"></i>
                <p class="text-lg font-medium text-slate-600">Bạn chưa có đơn hàng nào</p>
                <p class="text-sm text-slate-400 mt-1 mb-5">Hãy bắt đầu mua sắm để tạo đơn hàng đầu tiên.</p>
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
