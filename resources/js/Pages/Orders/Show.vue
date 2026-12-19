<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import ShopLayout from "@/Layouts/ShopLayout.vue";
import { useCancelOrder } from "@/composables/useCancelOrder";
import { useReorderOrder } from "@/composables/useReorderOrder";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const order = computed(() => props.data.order || {});
const details = computed(() => order.value.details || []);

// Chỉ cho phép đánh giá khi đơn đã hoàn thành (đã giao thành công)
const canReview = computed(() => order.value.status === "completed");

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

// Đơn cũ có thể chưa có payment_status -> mặc định là "Chưa thanh toán"
const paymentStatusInfo = (status) => paymentStatusMap[status] || paymentStatusMap.unpaid;

const fullAddress = computed(() => {
    const parts = [order.value.billing_address, order.value.ward?.name, order.value.district?.name, order.value.province?.name];
    return parts.filter(Boolean).join(", ");
});
</script>

<template>
    <ShopLayout title="Chi tiết đơn hàng">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <Link
                :href="route('orders.index')"
                class="inline-flex items-center gap-2 text-sm font-medium text-indigo-600 hover:text-indigo-700 mb-4"
            >
                <i class="fas fa-arrow-left"></i> Danh sách đơn hàng
            </Link>

            <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Đơn hàng #{{ order.order_code }}</h1>
                    <p class="text-sm text-slate-400 mt-1">
                        <i class="fas fa-clock mr-1"></i> Đặt ngày {{ formatDate(order.created_at) }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-sm font-semibold w-fit" :class="statusInfo(order.status).class">
                        {{ statusInfo(order.status).label }}
                    </span>
                    <span
                        class="px-3 py-1 rounded-full text-sm font-semibold w-fit inline-flex items-center gap-1.5"
                        :class="paymentStatusInfo(order.payment_status).class"
                    >
                        <i class="fas" :class="paymentStatusInfo(order.payment_status).icon"></i>
                        {{ paymentStatusInfo(order.payment_status).label }}
                    </span>
                    <button
                        v-if="order.status === 'pending'"
                        type="button"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-rose-500 text-rose-600 text-sm font-semibold hover:bg-rose-50 disabled:opacity-60"
                        :disabled="cancellingId === order.id"
                        @click="cancelOrder(order)"
                    >
                        <i class="fas fa-ban"></i> Huỷ đơn hàng
                    </button>
                    <button
                        v-if="order.status === 'cancelled'"
                        type="button"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-emerald-600 text-emerald-700 text-sm font-semibold hover:bg-emerald-50 disabled:opacity-60"
                        :disabled="reorderingId === order.id"
                        @click="reorderOrder(order)"
                    >
                        <i class="fas fa-rotate-right"></i> Đặt lại đơn hàng
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
                <!-- Thông tin nhận hàng -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6">
                        <h2 class="font-bold text-slate-800 mb-4">Thông tin nhận hàng</h2>
                        <div class="space-y-2 text-sm">
                            <p><span class="text-slate-400 inline-block w-32">Người nhận:</span><span class="font-medium text-slate-700">{{ order.billing_full_name }}</span></p>
                            <p><span class="text-slate-400 inline-block w-32">Điện thoại:</span><span class="font-medium text-slate-700">{{ order.billing_telephone }}</span></p>
                            <p v-if="order.billing_email"><span class="text-slate-400 inline-block w-32">Email:</span><span class="text-slate-700">{{ order.billing_email }}</span></p>
                            <p>
                                <span class="text-slate-400 inline-block w-32 align-top">Địa chỉ:</span>
                                <span class="text-slate-700">{{ fullAddress || "Chưa cập nhật" }}</span>
                            </p>
                            <p v-if="order.note"><span class="text-slate-400 inline-block w-32 align-top">Ghi chú:</span><span class="text-slate-700">{{ order.note }}</span></p>
                        </div>
                    </div>

                    <!-- Sản phẩm -->
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100">
                            <h2 class="font-bold text-slate-800">Sản phẩm</h2>
                        </div>
                        <table v-if="details.length" class="w-full text-sm">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="text-left font-medium px-6 py-3">Sản phẩm</th>
                                    <th class="text-center font-medium px-6 py-3">SL</th>
                                    <th class="text-right font-medium px-6 py-3">Đơn giá</th>
                                    <th class="text-right font-medium px-6 py-3">Thành tiền</th>
                                    <th v-if="canReview" class="text-right font-medium px-6 py-3">Đánh giá</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr v-for="(detail, index) in details" :key="index">
                                    <td class="px-6 py-3 text-slate-700">{{ detail.product_name }}</td>
                                    <td class="px-6 py-3 text-center text-slate-600">{{ detail.quantity }}</td>
                                    <td class="px-6 py-3 text-right text-slate-600">{{ formatMoney(detail.price) }}</td>
                                    <td class="px-6 py-3 text-right font-medium text-slate-800">
                                        {{ formatMoney(detail.total_price) }}
                                    </td>
                                    <td v-if="canReview" class="px-6 py-3 text-right">
                                        <Link
                                            v-if="detail.product?.slug"
                                            :href="`${route('products.show', detail.product.slug)}#reviews`"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-amber-500 text-amber-600 text-xs font-semibold hover:bg-amber-50"
                                        >
                                            <i class="fas fa-star"></i> Đánh giá
                                        </Link>
                                        <span v-else class="text-xs text-slate-400">—</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <p v-else class="px-6 py-6 text-sm text-slate-400">Không có sản phẩm.</p>
                    </div>
                </div>

                <!-- Tổng kết -->
                <aside class="lg:col-span-1">
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6 lg:sticky lg:top-20">
                        <h2 class="font-bold text-slate-800 mb-4">Thanh toán</h2>

                        <div class="space-y-3 text-sm">
                            <div class="flex items-start justify-between gap-3">
                                <span class="text-slate-400">Hình thức</span>
                                <span class="text-right font-medium text-slate-700">
                                    <i class="fas fa-wallet text-indigo-600 mr-1"></i>{{ paymentLabel(order.payment_method) }}
                                </span>
                            </div>
                            <div class="flex items-start justify-between gap-3">
                                <span class="text-slate-400">Trạng thái</span>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold inline-flex items-center gap-1"
                                    :class="paymentStatusInfo(order.payment_status).class"
                                >
                                    <i class="fas" :class="paymentStatusInfo(order.payment_status).icon"></i>
                                    {{ paymentStatusInfo(order.payment_status).label }}
                                </span>
                            </div>
                            <div v-if="order.paid_at" class="flex items-start justify-between gap-3">
                                <span class="text-slate-400">Thời gian TT</span>
                                <span class="text-right font-medium text-slate-700">{{ formatDate(order.paid_at) }}</span>
                            </div>
                            <div v-if="order.payment_transaction_no" class="flex items-start justify-between gap-3">
                                <span class="text-slate-400">Mã giao dịch</span>
                                <span class="text-right font-medium text-slate-700 break-all">{{ order.payment_transaction_no }}</span>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 my-4"></div>

                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <span>Tiền hàng</span>
                                <span>{{ formatMoney(Number(order.total_amount) - Number(order.shipping_fee || 0)) }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Phí vận chuyển</span>
                                <span>{{ formatMoney(order.shipping_fee) }}</span>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 my-4"></div>
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-slate-800">Tổng cộng</span>
                            <span class="text-xl font-bold text-indigo-600">{{ formatMoney(order.total_amount) }}</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </ShopLayout>
</template>
