<script setup>
import { computed, ref } from "vue";
import { Link, router } from "@inertiajs/vue3";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const users = computed(() => props.data.users || {});
const search = ref(props.data.search || "");

const formatDate = (x) => (x ? new Date(x).toLocaleDateString("vi-VN") : "—");

const onSearch = () => {
    router.get(
        route("admin.users.index"),
        { search: search.value || undefined },
        { preserveState: true, replace: true }
    );
};

const toggleActive = (user) => {
    const action = user.is_active ? "khoá" : "mở khoá";
    window.Swal.fire({
        title: `${user.is_active ? "Khoá" : "Mở khoá"} người dùng?`,
        text: `Bạn có chắc muốn ${action} "${user.name}"?`,
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Đồng ý",
        cancelButtonText: "Huỷ",
        confirmButtonColor: "#4f46e5",
    }).then((result) => {
        if (result.isConfirmed) {
            router.put(route("admin.users.toggleActive", user.id));
        }
    });
};
</script>

<template>
    <AdminLayout title="Người dùng">
        <div class="space-y-5">
            <h1 class="text-xl font-bold text-slate-800">Người dùng</h1>

            <form class="flex gap-2" @submit.prevent="onSearch">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Tìm theo tên, email, điện thoại..."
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
                                <th class="px-5 py-3 text-left font-semibold">Tên</th>
                                <th class="px-5 py-3 text-left font-semibold">Email</th>
                                <th class="px-5 py-3 text-left font-semibold">Điện thoại</th>
                                <th class="px-5 py-3 text-left font-semibold">Vai trò</th>
                                <th class="px-5 py-3 text-left font-semibold">Ngày tạo</th>
                                <th class="px-5 py-3 text-left font-semibold">Trạng thái</th>
                                <th class="px-5 py-3 text-right font-semibold">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="user in users.data" :key="user.id" class="hover:bg-slate-50">
                                <td class="px-5 py-3 font-medium text-slate-800">{{ user.name }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ user.email }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ user.phone || "—" }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            v-for="role in user.roles || []"
                                            :key="role.slug || role.name"
                                            class="px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700"
                                        >
                                            {{ role.name }}
                                        </span>
                                        <span v-if="!user.roles || !user.roles.length" class="text-slate-300">—</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ formatDate(user.created_at) }}</td>
                                <td class="px-5 py-3">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-xs font-medium"
                                        :class="user.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'"
                                    >
                                        {{ user.is_active ? "Hoạt động" : "Đã khoá" }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1 font-medium"
                                        :class="user.is_active ? 'text-rose-600 hover:text-rose-700' : 'text-emerald-600 hover:text-emerald-700'"
                                        @click="toggleActive(user)"
                                    >
                                        <i class="fas" :class="user.is_active ? 'fa-lock' : 'fa-lock-open'"></i>
                                        {{ user.is_active ? "Khoá" : "Mở khoá" }}
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!users.data || !users.data.length">
                                <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                                    <i class="fas fa-inbox text-2xl mb-2 block"></i>
                                    Không có người dùng nào
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="users.links && users.links.length > 3" class="flex justify-end p-4 border-t border-slate-100">
                    <div class="flex flex-wrap gap-1">
                        <template v-for="(link, i) in users.links" :key="i">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                v-html="link.label"
                                class="px-3 py-1.5 text-sm rounded-lg border"
                                :class="
                                    link.active
                                        ? 'bg-indigo-600 text-white border-indigo-600'
                                        : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                                "
                            />
                            <span
                                v-else
                                v-html="link.label"
                                class="px-3 py-1.5 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-300"
                            />
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
