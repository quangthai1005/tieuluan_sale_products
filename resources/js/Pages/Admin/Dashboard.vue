<script setup>
import { computed } from "vue";
import { Link } from "@inertiajs/vue3";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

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

const cards = computed(() => {
    const s = props.data.stats || {};
    return [
        { label: "Người dùng", value: s.users || 0, icon: "fa-users", color: "bg-indigo-500" },
        { label: "Sản phẩm", value: s.products || 0, icon: "fa-box", color: "bg-emerald-500" },
        { label: "Danh mục", value: s.categories || 0, icon: "fa-layer-group", color: "bg-amber-500" },
        { label: "Đơn hàng", value: s.orders || 0, icon: "fa-receipt", color: "bg-blue-500" },
        { label: "Doanh thu", value: formatMoney(s.revenue), icon: "fa-coins", color: "bg-rose-500" },
    ];
});

const recentOrders = computed(() => props.data.recentOrders || []);
</script>

<template>
    <AdminLayout title="Tổng quan">
        <div class="space-y-6">
            <h1 class="text-xl font-bold text-slate-800">Tổng quan</h1>

            <!-- Thẻ thống kê -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
                <div
                    v-for="card in cards"
                    :key="card.label"
                    class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4"
                >
                    <span
                        class="flex items-center justify-center w-12 h-12 rounded-lg text-white text-lg"
                        :class="card.color"
                    >
                        <i class="fas" :class="card.icon"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm text-slate-500">{{ card.label }}</p>
                        <p class="text-lg font-bold text-slate-800 truncate">{{ card.value }}</p>
                    </div>
                </div>
            </div>

            <!-- Đơn hàng gần đây -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                    <h2 class="font-semibold text-slate-800">
                        <i class="fas fa-clock-rotate-left mr-2 text-indigo-500"></i>Đơn hàng gần đây
                    </h2>
                    <Link
                        :href="route('admin.orders.index')"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-700"
                    >
                        Xem tất cả
                    </Link>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold">Mã đơn</th>
                                <th class="px-5 py-3 text-left font-semibold">Khách hàng</th>
                                <th class="px-5 py-3 text-left font-semibold">Tổng tiền</th>
                                <th class="px-5 py-3 text-left font-semibold">Trạng thái</th>
                                <th class="px-5 py-3 text-right font-semibold">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="order in recentOrders" :key="order.id" class="hover:bg-slate-50">
                                <td class="px-5 py-3 font-medium text-slate-800">{{ order.order_code }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ order.customer?.name || "—" }}</td>
                                <td class="px-5 py-3 font-semibold text-slate-800">
                                    {{ formatMoney(order.total_amount) }}
                                </td>
                                <td class="px-5 py-3">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-xs font-medium"
                                        :class="statusClasses[order.status] || 'bg-slate-100 text-slate-600'"
                                    >
                                        {{ statusLabels[order.status] || order.status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <Link
                                        :href="route('admin.orders.show', order.id)"
                                        class="text-indigo-600 hover:text-indigo-700 font-medium"
                                    >
                                        Xem
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="!recentOrders.length">
                                <td colspan="5" class="px-5 py-10 text-center text-slate-400">
                                    <i class="fas fa-inbox text-2xl mb-2 block"></i>
                                    Chưa có đơn hàng nào
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
