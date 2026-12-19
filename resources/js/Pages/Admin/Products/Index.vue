<script setup>
import { computed, ref } from "vue";
import { Link, router } from "@inertiajs/vue3";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const products = computed(() => props.data.products || {});
const search = ref(props.data.search || "");

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const onSearch = () => {
    router.get(
        route("admin.products.index"),
        { search: search.value || undefined },
        { preserveState: true, replace: true }
    );
};

const primaryImage = (product) => {
    if (product.images && product.images.length) {
        return product.images[0].image;
    }
    return null;
};

const destroy = (product) => {
    window.Swal.fire({
        title: "Xoá sản phẩm?",
        text: `Bạn có chắc muốn xoá "${product.title}"?`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Xoá",
        cancelButtonText: "Huỷ",
        confirmButtonColor: "#e11d48",
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route("admin.products.destroy", product.id));
        }
    });
};
</script>

<template>
    <AdminLayout title="Sản phẩm">
        <div class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-xl font-bold text-slate-800">Sản phẩm</h1>
                <Link
                    :href="route('admin.products.create')"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700"
                >
                    <i class="fas fa-plus"></i> Thêm sản phẩm
                </Link>
            </div>

            <form class="flex gap-2" @submit.prevent="onSearch">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Tìm theo tên hoặc SKU..."
                        class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                    />
                </div>
                <button
                    type="submit"
                    class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-900"
                >
                    Tìm
                </button>
            </form>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Ảnh</th>
                                <th class="px-4 py-3 text-left font-semibold">Tên</th>
                                <th class="px-4 py-3 text-left font-semibold">Danh mục</th>
                                <th class="px-4 py-3 text-left font-semibold">Thương hiệu</th>
                                <th class="px-4 py-3 text-left font-semibold">Giá</th>
                                <th class="px-4 py-3 text-left font-semibold">SL</th>
                                <th class="px-4 py-3 text-left font-semibold">Nổi bật</th>
                                <th class="px-4 py-3 text-right font-semibold">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="item in products.data" :key="item.id" class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <img
                                        v-if="primaryImage(item)"
                                        :src="primaryImage(item)"
                                        alt=""
                                        class="w-10 h-10 rounded-lg object-cover border border-slate-200"
                                    />
                                    <span
                                        v-else
                                        class="flex items-center justify-center w-10 h-10 rounded-lg bg-slate-100 text-slate-300"
                                    >
                                        <i class="fas fa-image"></i>
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-800 max-w-xs truncate">{{ item.title }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ item.category?.name || "—" }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ item.brand?.name || "—" }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-800">{{ formatMoney(item.original_price) }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ item.qty }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        v-if="item.is_featured"
                                        class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700"
                                    >
                                        Nổi bật
                                    </span>
                                    <span v-else class="text-slate-300">—</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-3">
                                        <Link
                                            :href="route('admin.products.edit', item.id)"
                                            class="text-indigo-600 hover:text-indigo-700"
                                        >
                                            <i class="fas fa-pen-to-square"></i>
                                        </Link>
                                        <button
                                            type="button"
                                            class="text-rose-600 hover:text-rose-700"
                                            @click="destroy(item)"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!products.data || !products.data.length">
                                <td colspan="8" class="px-4 py-10 text-center text-slate-400">
                                    <i class="fas fa-inbox text-2xl mb-2 block"></i>
                                    Không có sản phẩm nào
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="products.links && products.links.length > 3" class="flex justify-end p-4 border-t border-slate-100">
                    <div class="flex flex-wrap gap-1">
                        <template v-for="(link, i) in products.links" :key="i">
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
                                <i v-else-if="i === products.links.length - 1" class="fas fa-chevron-right"></i>
                                <span v-else v-html="link.label"></span>
                            </Link>
                            <span
                                v-else
                                class="px-3 py-1.5 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-300"
                            >
                                <i v-if="i === 0" class="fas fa-chevron-left"></i>
                                <i v-else-if="i === products.links.length - 1" class="fas fa-chevron-right"></i>
                                <span v-else v-html="link.label"></span>
                            </span>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
