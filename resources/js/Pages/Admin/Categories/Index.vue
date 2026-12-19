<script setup>
import { computed, ref } from "vue";
import { router, useForm } from "@inertiajs/vue3";
import axios from "axios";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const categories = computed(() => props.data.categories || []);

const showModal = ref(false);
const editing = ref(false);
const currentId = ref(null);

const form = useForm({
    name: "",
    slug: "",
    image: "",
    sort: 0,
    status: true,
});

// Chọn ảnh trực tiếp từ máy tính -> tải lên rồi điền đường dẫn vào form
const fileInput = ref(null);
const uploading = ref(false);
const MAX_IMAGE_MB = 5;

const pickImage = () => fileInput.value?.click();

const uploadErrorMessage = (err) => {
    const data = err?.response?.data;
    if (data?.errors) {
        const first = Object.values(data.errors)[0];
        if (Array.isArray(first) && first.length) return first[0];
    }
    return data?.message || "Tải ảnh thất bại";
};

const onFileChange = async (e) => {
    const file = e.target.files?.[0];
    if (!file) return;

    if (file.size > MAX_IMAGE_MB * 1024 * 1024) {
        window.Toast.fire({
            icon: "error",
            text: `Ảnh "${file.name}" vượt quá ${MAX_IMAGE_MB}MB`,
        });
        if (fileInput.value) fileInput.value.value = "";
        return;
    }

    uploading.value = true;
    try {
        const fd = new FormData();
        fd.append("file", file);
        fd.append("folder", "categories");
        const res = await axios.post(route("admin.uploads.image"), fd);
        form.image = res.data.data.path;
        window.Toast.fire({ icon: "success", text: "Tải ảnh thành công" });
    } catch (err) {
        window.Toast.fire({ icon: "error", text: uploadErrorMessage(err) });
    } finally {
        uploading.value = false;
        if (fileInput.value) fileInput.value.value = "";
    }
};

const openCreate = () => {
    editing.value = false;
    currentId.value = null;
    form.reset();
    form.clearErrors();
    showModal.value = true;
};

const openEdit = (item) => {
    editing.value = true;
    currentId.value = item.id;
    form.clearErrors();
    form.name = item.name;
    form.slug = item.slug || "";
    form.image = item.image || "";
    form.sort = item.sort || 0;
    form.status = !!item.status;
    showModal.value = true;
};

const close = () => {
    showModal.value = false;
};

const submit = () => {
    if (editing.value) {
        form.put(route("admin.categories.update", currentId.value), { onSuccess: close });
    } else {
        form.post(route("admin.categories.store"), { onSuccess: close });
    }
};

const destroy = (item) => {
    window.Swal.fire({
        title: "Xoá danh mục?",
        text: `Bạn có chắc muốn xoá "${item.name}"?`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Xoá",
        cancelButtonText: "Huỷ",
        confirmButtonColor: "#e11d48",
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route("admin.categories.destroy", item.id));
        }
    });
};
</script>

<template>
    <AdminLayout title="Danh mục">
        <div class="space-y-5">
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold text-slate-800">Danh mục</h1>
                <button
                    type="button"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700"
                    @click="openCreate"
                >
                    <i class="fas fa-plus"></i> Thêm danh mục
                </button>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold">Ảnh</th>
                                <th class="px-5 py-3 text-left font-semibold">Tên</th>
                                <th class="px-5 py-3 text-left font-semibold">Slug</th>
                                <th class="px-5 py-3 text-left font-semibold">Sắp xếp</th>
                                <th class="px-5 py-3 text-left font-semibold">Trạng thái</th>
                                <th class="px-5 py-3 text-right font-semibold">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="item in categories" :key="item.id" class="hover:bg-slate-50">
                                <td class="px-5 py-3">
                                    <img
                                        v-if="item.image"
                                        :src="item.image"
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
                                <td class="px-5 py-3 font-medium text-slate-800">{{ item.name }}</td>
                                <td class="px-5 py-3 text-slate-500">{{ item.slug }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ item.sort }}</td>
                                <td class="px-5 py-3">
                                    <span
                                        class="px-2.5 py-1 rounded-full text-xs font-medium"
                                        :class="item.status ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                                    >
                                        {{ item.status ? "Hiển thị" : "Ẩn" }}
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-3">
                                        <button
                                            type="button"
                                            class="text-indigo-600 hover:text-indigo-700"
                                            @click="openEdit(item)"
                                        >
                                            <i class="fas fa-pen-to-square"></i>
                                        </button>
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
                            <tr v-if="!categories.length">
                                <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                    <i class="fas fa-inbox text-2xl mb-2 block"></i>
                                    Chưa có danh mục nào
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div
            v-if="showModal"
            class="fixed inset-0 z-50 flex items-start justify-center p-4 bg-black/40 overflow-y-auto"
            @click.self="close"
        >
            <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mt-10">
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                    <h2 class="font-semibold text-slate-800">
                        {{ editing ? "Sửa danh mục" : "Thêm danh mục" }}
                    </h2>
                    <button type="button" class="text-slate-400 hover:text-slate-600" @click="close">
                        <i class="fas fa-xmark"></i>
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
                        <p v-if="form.errors.name" class="mt-1 text-xs text-rose-600">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Slug</label>
                        <input
                            v-model="form.slug"
                            type="text"
                            placeholder="Để trống sẽ tự tạo từ tên"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                        />
                        <p v-if="form.errors.slug" class="mt-1 text-xs text-rose-600">{{ form.errors.slug }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Ảnh</label>
                        <div class="flex items-center gap-2">
                            <input
                                v-model="form.image"
                                type="text"
                                placeholder="Đường dẫn ảnh hoặc chọn ảnh từ máy tính"
                                class="flex-1 px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                            />
                            <button
                                type="button"
                                :disabled="uploading"
                                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-indigo-500 text-indigo-600 text-sm font-medium hover:bg-indigo-50 disabled:opacity-60"
                                @click="pickImage"
                            >
                                <i class="fas" :class="uploading ? 'fa-spinner fa-spin' : 'fa-upload'"></i>
                                {{ uploading ? "Đang tải..." : "Chọn ảnh" }}
                            </button>
                        </div>
                        <input
                            ref="fileInput"
                            type="file"
                            accept="image/*"
                            class="hidden"
                            @change="onFileChange"
                        />
                        <img
                            v-if="form.image"
                            :src="form.image"
                            alt="Xem trước"
                            class="mt-2 h-20 w-20 object-cover rounded-lg border border-slate-200"
                        />
                        <p v-if="form.errors.image" class="mt-1 text-xs text-rose-600">{{ form.errors.image }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Sắp xếp</label>
                        <input
                            v-model="form.sort"
                            type="number"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                        />
                        <p v-if="form.errors.sort" class="mt-1 text-xs text-rose-600">{{ form.errors.sort }}</p>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input v-model="form.status" type="checkbox" class="rounded border-slate-300 text-indigo-600" />
                        <span class="text-sm text-slate-700">Hiển thị</span>
                    </label>

                    <div class="flex justify-end gap-3 pt-2">
                        <button
                            type="button"
                            class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50"
                            @click="close"
                        >
                            Huỷ
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 disabled:opacity-60"
                        >
                            {{ editing ? "Cập nhật" : "Thêm mới" }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
