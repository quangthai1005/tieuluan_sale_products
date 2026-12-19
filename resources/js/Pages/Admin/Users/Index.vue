<script setup>
import { computed, ref } from "vue";
import { Link, router, useForm } from "@inertiajs/vue3";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const users = computed(() => props.data.users || {});
const roles = computed(() => props.data.roles || []);
const search = ref(props.data.search || "");

const showModal = ref(false);

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
    phone: "",
    address: "",
    roles: [],
    is_active: true,
});

const openCreate = () => {
    form.reset();
    form.clearErrors();
    form.is_active = true;
    form.roles = [];
    showModal.value = true;
};

const close = () => {
    showModal.value = false;
};

const submit = () => {
    form.post(route("admin.users.store"), { onSuccess: close });
};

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
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold text-slate-800">Người dùng</h1>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700"
                    @click="openCreate"
                >
                    <i class="fas fa-plus"></i> Thêm người dùng
                </button>
            </div>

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
                                class="px-3 py-1.5 text-sm rounded-lg border"
                                :class="
                                    link.active
                                        ? 'bg-indigo-600 text-white border-indigo-600'
                                        : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'
                                "
                            >
                                <i v-if="i === 0" class="fas fa-chevron-left"></i>
                                <i v-else-if="i === users.links.length - 1" class="fas fa-chevron-right"></i>
                                <span v-else v-html="link.label"></span>
                            </Link>
                            <span
                                v-else
                                class="px-3 py-1.5 text-sm rounded-lg border border-slate-200 bg-slate-50 text-slate-300"
                            >
                                <i v-if="i === 0" class="fas fa-chevron-left"></i>
                                <i v-else-if="i === users.links.length - 1" class="fas fa-chevron-right"></i>
                                <span v-else v-html="link.label"></span>
                            </span>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div
            v-if="showModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
            @click.self="close"
        >
            <div class="w-full max-w-lg bg-white rounded-xl shadow-xl max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                    <h2 class="text-lg font-semibold text-slate-800">Thêm người dùng</h2>
                    <button type="button" class="text-slate-400 hover:text-slate-600" @click="close">
                        <i class="fas fa-xmark text-lg"></i>
                    </button>
                </div>

                <form class="p-5 space-y-4" @submit.prevent="submit">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tên <span class="text-rose-500">*</span></label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                        />
                        <p v-if="form.errors.name" class="text-xs text-rose-500 mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
                        <input
                            v-model="form.email"
                            type="email"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                        />
                        <p v-if="form.errors.email" class="text-xs text-rose-500 mt-1">{{ form.errors.email }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Mật khẩu <span class="text-rose-500">*</span></label>
                            <input
                                v-model="form.password"
                                type="password"
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                            />
                            <p v-if="form.errors.password" class="text-xs text-rose-500 mt-1">{{ form.errors.password }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Xác nhận mật khẩu <span class="text-rose-500">*</span></label>
                            <input
                                v-model="form.password_confirmation"
                                type="password"
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                            />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Điện thoại</label>
                        <input
                            v-model="form.phone"
                            type="text"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                        />
                        <p v-if="form.errors.phone" class="text-xs text-rose-500 mt-1">{{ form.errors.phone }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ</label>
                        <input
                            v-model="form.address"
                            type="text"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                        />
                        <p v-if="form.errors.address" class="text-xs text-rose-500 mt-1">{{ form.errors.address }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Vai trò</label>
                        <div class="flex flex-wrap gap-3">
                            <label
                                v-for="role in roles"
                                :key="role.id"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 text-sm cursor-pointer hover:bg-slate-50"
                            >
                                <input type="checkbox" :value="role.id" v-model="form.roles" class="rounded border-slate-300" />
                                {{ role.name }}
                            </label>
                            <span v-if="!roles.length" class="text-sm text-slate-400">Chưa có vai trò</span>
                        </div>
                        <p v-if="form.errors.roles" class="text-xs text-rose-500 mt-1">{{ form.errors.roles }}</p>
                    </div>

                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" v-model="form.is_active" class="rounded border-slate-300" />
                        <span class="text-sm text-slate-700">Kích hoạt tài khoản</span>
                    </label>

                    <div class="flex justify-end gap-2 pt-2">
                        <button
                            type="button"
                            class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50"
                            @click="close"
                        >
                            Huỷ
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 disabled:opacity-60"
                            :disabled="form.processing"
                        >
                            Lưu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
