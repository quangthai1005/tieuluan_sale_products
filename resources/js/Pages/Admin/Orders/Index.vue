<script setup>
import { computed, ref } from "vue";
import { Link, router } from "@inertiajs/vue3";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const orders = computed(() => props.data.orders || {});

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

const status = ref(props.data.status || "");

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const formatDate = (x) => (x ? new Date(x).toLocaleDateString("vi-VN") : "—");

const onFilter = () => {
    router.get(
        route("admin.orders.index"),
        { status: status.value || undefined },
        { preserveState: true, replace: true }
    );
};
</script>

<template>
    <AdminLayout title="Đơn hàng">
        <div class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-xl font-bold text-slate-800">Đơn hàng</h1>
                <select
                    v-model="status"
                    class="px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none text-sm"
                    @change="onFilter"
                >
                    <option value="">Tất cả trạng thái</option>
                    <option v-for="opt in statusOptions" :key="opt.value" :value="opt.value">
                        {{ opt.label }}
                    </option>
                </select>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold">Mã đơn</th>
                                <th class="px-5 py-3 text-left font-semibold">Khách hàng</th>
                                <th class="px-5 py-3 text-left font-semibold">Người xử lý</th>
                                <th class="px-5 py-3 text-left font-semibold">Tổng tiền</th>
                                <th class="px-5 py-3 text-left font-semibold">Trạng thái</th>
                                <th class="px-5 py-3 text-left font-semibold">Ngày</th>
                                <th class="px-5 py-3 text-right font-semibold">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="order in orders.data" :key="order.id" class="hover:bg-slate-50">
                                <td class="px-5 py-3 font-medium text-slate-800">{{ order.order_code }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ order.customer?.name || "—" }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ order.user?.name || "Chưa xử lý" }}</td>
                                <td class="px-5 py-3 font-semibold text-slate-800">{{ formatMoney(order.total_amount) }}</td>
                                <td class="px-5 py-3">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-xs font-medium"
                                        :class="statusClasses[order.status] || 'bg-slate-100 text-slate-600'"
                                    >
                                        {{ statusLabels[order.status] || order.status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ formatDate(order.created_at) }}</td>
                                <td class="px-5 py-3 text-right">
                                    <Link
                                        :href="route('admin.orders.show', order.id)"
                                        class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-700 font-medium"
                                    >
                                        <i class="fas fa-eye"></i> Xem
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="!orders.data || !orders.data.length">
                                <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                                    <i class="fas fa-inbox text-2xl mb-2 block"></i>
                                    Không có đơn hàng nào
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="orders.links && orders.links.length > 3" class="flex justify-end p-4 border-t border-slate-100">
                    <div class="flex flex-wrap gap-1">
                        <template v-for="(link, i) in orders.links" :key="i">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                class="px-3 py-1.5 text-sm rounded-lg border"
                                :class="
                                    link.active
                                        ? 'bg-indigo-600 text-white border-indigo-600'
                                        : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                                "
                            >
                                <i v-if="i === 0" class="fas fa-chevron-left"></i>
                                <i v-else-if="i === orders.links.length - 1" class="fas fa-chevron-right"></i>
                                <span v-else v-html="link.label"></span>
                            </Link>
                            <span
                                v-else
                                class="px-3 py-1.5 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-300"
                            >
                                <i v-if="i === 0" class="fas fa-chevron-left"></i>
                                <i v-else-if="i === orders.links.length - 1" class="fas fa-chevron-right"></i>
                                <span v-else v-html="link.label"></span>
                            </span>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
