<script setup>
import { computed, ref } from "vue";
import { Link, router } from "@inertiajs/vue3";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const order = computed(() => props.data.order || {});

const statusLabels = {
    pending: "Chờ xử lý",
    confirmed: "Đã xác nhận",
    shipping: "Đang giao",
    completed: "Hoàn thành",
    cancelled: "Đã huỷ",
};

const statusClasses = {
    pending: "bg-amber-100 text-amber-700",
    confirmed: "bg-blue-100 text-blue-700",
    shipping: "bg-indigo-100 text-indigo-700",
    completed: "bg-emerald-100 text-emerald-700",
    cancelled: "bg-rose-100 text-rose-700",
};

const statusOptions = [
    { value: "pending", label: "Chờ xử lý" },
    { value: "confirmed", label: "Đã xác nhận" },
    { value: "shipping", label: "Đang giao" },
    { value: "completed", label: "Hoàn thành" },
    { value: "cancelled", label: "Đã huỷ" },
];

const status = ref(order.value.status || "pending");

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const formatDate = (x) => (x ? new Date(x).toLocaleDateString("vi-VN") : "—");

const updateStatus = () => {
    router.put(route("admin.orders.updateStatus", order.value.id), { status: status.value });
};

const receiver = ref({
    billing_full_name: order.value.billing_full_name || "",
    billing_telephone: order.value.billing_telephone || "",
    billing_address: order.value.billing_address || "",
});

const updateReceiver = () => {
    router.put(route("admin.orders.updateInfo", order.value.id), { ...receiver.value });
};
</script>

<template>
    <AdminLayout title="Chi tiết đơn hàng">
        <div class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Đơn hàng {{ order.order_code }}</h1>
                    <p class="text-sm text-slate-500 mt-1">Ngày tạo: {{ formatDate(order.created_at) }}</p>
                </div>
                <Link
                    :href="route('admin.orders.index')"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50"
                >
                    <i class="fas fa-arrow-left"></i> Quay lại
                </Link>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <!-- Thông tin khách hàng -->
                <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-5 space-y-4">
                    <h2 class="font-semibold text-slate-800 border-b border-slate-100 pb-3">
                        <i class="fas fa-user mr-2 text-indigo-500"></i>Thông tin khách hàng
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-slate-500">Họ tên</p>
                            <p class="font-medium text-slate-800">{{ order.billing_full_name || order.customer?.name || "—" }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500">Email</p>
                            <p class="font-medium text-slate-800">{{ order.billing_email || order.customer?.email || "—" }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500">Nhân viên xử lý</p>
                            <p class="font-medium text-slate-800">{{ order.user?.name || "Chưa xử lý" }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500">Điện thoại</p>
                            <p class="font-medium text-slate-800">{{ order.billing_telephone || "—" }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500">Phương thức thanh toán</p>
                            <p class="font-medium text-slate-800">{{ order.payment_method || "—" }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-slate-500">Địa chỉ giao hàng</p>
                            <p class="font-medium text-slate-800">
                                {{ order.billing_address || "—" }}
                                <span v-if="order.ward">, {{ order.ward.name }}</span>
                                <span v-if="order.district">, {{ order.district.name }}</span>
                                <span v-if="order.province">, {{ order.province.name }}</span>
                            </p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-slate-500">Ghi chú</p>
                            <p class="font-medium text-slate-800">{{ order.note || "—" }}</p>
                        </div>
                    </div>
                </div>

                <!-- Cập nhật trạng thái -->
                <div class="bg-white rounded-xl shadow-sm p-5 space-y-4 h-fit">
                    <h2 class="font-semibold text-slate-800 border-b border-slate-100 pb-3">
                        <i class="fas fa-truck-fast mr-2 text-indigo-500"></i>Trạng thái
                    </h2>
                    <div class="text-sm">
                        <span
                            class="px-2.5 py-1 rounded-full text-xs font-medium"
                            :class="statusClasses[order.status] || 'bg-slate-100 text-slate-600'"
                        >
                            {{ statusLabels[order.status] || order.status }}
                        </span>
                    </div>
                    <div
                        v-if="order.status === 'cancelled' && order.cancel_reason"
                        class="text-sm bg-rose-50 border border-rose-100 rounded-lg p-3"
                    >
                        <p class="text-rose-500 font-medium mb-1">
                            <i class="fas fa-circle-info mr-1"></i>Lý do huỷ đơn
                        </p>
                        <p class="text-slate-700">{{ order.cancel_reason }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Cập nhật trạng thái</label>
                        <select v-model="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none">
                            <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">
                                {{ opt.label }}
                            </option>
                        </select>
                    </div>
                    <button
                        type="button"
                        class="w-full px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700"
                        @click="updateStatus"
                    >
                        Cập nhật trạng thái
                    </button>
                </div>
            </div>

            <!-- Cập nhật thông tin người nhận -->
            <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">
                <h2 class="font-semibold text-slate-800 border-b border-slate-100 pb-3">
                    <i class="fas fa-pen-to-square mr-2 text-indigo-500"></i>Cập nhật thông tin người nhận
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tên người nhận</label>
                        <input
                            v-model="receiver.billing_full_name"
                            type="text"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Số điện thoại</label>
                        <input
                            v-model="receiver.billing_telephone"
                            type="text"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none"
                        />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ giao hàng</label>
                        <input
                            v-model="receiver.billing_address"
                            type="text"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none"
                        />
                    </div>
                </div>
                <button
                    type="button"
                    class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700"
                    @click="updateReceiver"
                >
                    Lưu thông tin người nhận
                </button>
            </div>

            <!-- Chi tiết sản phẩm -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <h2 class="font-semibold text-slate-800 px-5 py-4 border-b border-slate-100">
                    <i class="fas fa-box mr-2 text-indigo-500"></i>Sản phẩm
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold">Sản phẩm</th>
                                <th class="px-5 py-3 text-left font-semibold">Đơn giá</th>
                                <th class="px-5 py-3 text-left font-semibold">Số lượng</th>
                                <th class="px-5 py-3 text-right font-semibold">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="(detail, i) in order.details || []" :key="i">
                                <td class="px-5 py-3 text-slate-800">{{ detail.product_name }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ formatMoney(detail.price) }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ detail.quantity }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-slate-800">
                                    {{ formatMoney(detail.total_price) }}
                                </td>
                            </tr>
                            <tr v-if="!order.details || !order.details.length">
                                <td colspan="4" class="px-5 py-8 text-center text-slate-400">Không có sản phẩm</td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-slate-50 text-sm">
                            <tr>
                                <td colspan="3" class="px-5 py-3 text-right text-slate-500">Phí vận chuyển</td>
                                <td class="px-5 py-3 text-right font-medium text-slate-800">{{ formatMoney(order.shipping_fee) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-5 py-3 text-right text-slate-500">Tổng cộng</td>
                                <td class="px-5 py-3 text-right text-lg font-bold text-indigo-600">{{ formatMoney(order.total_amount) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
