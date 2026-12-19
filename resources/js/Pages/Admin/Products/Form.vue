<script setup>
import { computed, ref } from "vue";
import { Link, useForm } from "@inertiajs/vue3";
import axios from "axios";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const product = props.data.product;
const categories = computed(() => props.data.categories || []);
const subCategories = computed(() => props.data.subCategories || []);
const brands = computed(() => props.data.brands || []);

const isEdit = !!product;

const form = useForm({
    title: "",
    slug: "",
    category_id: "",
    sub_category_id: "",
    brand_id: "",
    description: "",
    original_price: "",
    sku: "",
    barcode: "",
    qty: "",
    specifications: "",
    warranty_period: "",
    warranty_policy: "",
    is_featured: false,
    images: [],
    variants: [],
});

if (product) {
    form.title = product.title || "";
    form.slug = product.slug || "";
    form.category_id = product.category_id ?? "";
    form.sub_category_id = product.sub_category_id ?? "";
    form.brand_id = product.brand_id ?? "";
    form.description = product.description || "";
    form.original_price = product.original_price ?? "";
    form.sku = product.sku || "";
    form.barcode = product.barcode || "";
    form.qty = product.qty ?? "";
    form.specifications = product.specifications || "";
    form.warranty_period = product.warranty_period || "";
    form.warranty_policy = product.warranty_policy || "";
    form.is_featured = !!product.is_featured;
    form.images = (product.images || []).map((img) => img.image);
    form.variants = (product.variants || []).map((v) => ({
        variant_name: v.variant_name || "",
        price: v.price ?? "",
        original_price: v.original_price ?? "",
        discount_percentage: v.discount_percentage ?? "",
        sku: v.sku || "",
        qty: v.qty ?? "",
    }));
}

const addImage = () => {
    form.images.push("");
};

const removeImage = (index) => {
    form.images.splice(index, 1);
};

// Chọn ảnh trực tiếp từ máy tính -> tải lên rồi thêm đường dẫn vào danh sách ảnh
const fileInput = ref(null);
const uploading = ref(false);
const MAX_IMAGE_MB = 5;

const pickImages = () => fileInput.value?.click();

const uploadErrorMessage = (err) => {
    const data = err?.response?.data;
    if (data?.errors) {
        const first = Object.values(data.errors)[0];
        if (Array.isArray(first) && first.length) return first[0];
    }
    return data?.message || "Tải ảnh thất bại";
};

const onFilesChange = async (e) => {
    const files = Array.from(e.target.files || []);
    if (!files.length) return;

    uploading.value = true;
    let hasError = false;
    try {
        for (const file of files) {
            if (file.size > MAX_IMAGE_MB * 1024 * 1024) {
                hasError = true;
                window.Toast.fire({
                    icon: "error",
                    text: `Ảnh "${file.name}" vượt quá ${MAX_IMAGE_MB}MB`,
                });
                continue;
            }
            const fd = new FormData();
            fd.append("file", file);
            fd.append("folder", "products");
            const res = await axios.post(route("admin.uploads.image"), fd);
            form.images.push(res.data.data.path);
        }
        if (!hasError) window.Toast.fire({ icon: "success", text: "Tải ảnh thành công" });
    } catch (err) {
        window.Toast.fire({ icon: "error", text: uploadErrorMessage(err) });
    } finally {
        uploading.value = false;
        if (fileInput.value) fileInput.value.value = "";
    }
};

const addVariant = () => {
    form.variants.push({
        variant_name: "",
        price: "",
        original_price: "",
        discount_percentage: "",
        sku: "",
        qty: "",
    });
};

const removeVariant = (index) => {
    form.variants.splice(index, 1);
};

const submit = () => {
    if (isEdit) {
        form.put(route("admin.products.update", product.id));
    } else {
        form.post(route("admin.products.store"));
    }
};
</script>

<template>
    <AdminLayout :title="isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm'">
        <form class="space-y-5" @submit.prevent="submit">
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-bold text-slate-800">
                    {{ isEdit ? "Sửa sản phẩm" : "Thêm sản phẩm" }}
                </h1>
                <Link
                    :href="route('admin.products.index')"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50"
                >
                    <i class="fas fa-arrow-left"></i> Quay lại
                </Link>
            </div>

            <!-- Thông tin chung -->
            <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">
                <h2 class="font-semibold text-slate-800 border-b border-slate-100 pb-3">Thông tin chung</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tên sản phẩm <span class="text-rose-500">*</span></label>
                        <input v-model="form.title" type="text" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                        <p v-if="form.errors.title" class="mt-1 text-xs text-rose-600">{{ form.errors.title }}</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Slug</label>
                        <input v-model="form.slug" type="text" placeholder="Để trống sẽ tự tạo từ tên" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                        <p v-if="form.errors.slug" class="mt-1 text-xs text-rose-600">{{ form.errors.slug }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Danh mục</label>
                        <select v-model="form.category_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none">
                            <option value="">-- Chọn danh mục --</option>
                            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                        </select>
                        <p v-if="form.errors.category_id" class="mt-1 text-xs text-rose-600">{{ form.errors.category_id }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Danh mục con</label>
                        <select v-model="form.sub_category_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none">
                            <option value="">-- Chọn danh mục con --</option>
                            <option v-for="s in subCategories" :key="s.id" :value="s.id">{{ s.name }}</option>
                        </select>
                        <p v-if="form.errors.sub_category_id" class="mt-1 text-xs text-rose-600">{{ form.errors.sub_category_id }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Thương hiệu</label>
                        <select v-model="form.brand_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none">
                            <option value="">-- Chọn thương hiệu --</option>
                            <option v-for="b in brands" :key="b.id" :value="b.id">{{ b.name }}</option>
                        </select>
                        <p v-if="form.errors.brand_id" class="mt-1 text-xs text-rose-600">{{ form.errors.brand_id }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Giá gốc</label>
                        <input v-model="form.original_price" type="number" min="0" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                        <p v-if="form.errors.original_price" class="mt-1 text-xs text-rose-600">{{ form.errors.original_price }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">SKU</label>
                        <input v-model="form.sku" type="text" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                        <p v-if="form.errors.sku" class="mt-1 text-xs text-rose-600">{{ form.errors.sku }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Barcode</label>
                        <input v-model="form.barcode" type="text" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                        <p v-if="form.errors.barcode" class="mt-1 text-xs text-rose-600">{{ form.errors.barcode }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Số lượng</label>
                        <input v-model="form.qty" type="number" min="0" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                        <p v-if="form.errors.qty" class="mt-1 text-xs text-rose-600">{{ form.errors.qty }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Thời gian bảo hành</label>
                        <input v-model="form.warranty_period" type="text" placeholder="VD: 12 tháng" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                        <p v-if="form.errors.warranty_period" class="mt-1 text-xs text-rose-600">{{ form.errors.warranty_period }}</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Mô tả</label>
                        <textarea v-model="form.description" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"></textarea>
                        <p v-if="form.errors.description" class="mt-1 text-xs text-rose-600">{{ form.errors.description }}</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Thông số kỹ thuật</label>
                        <textarea v-model="form.specifications" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"></textarea>
                        <p v-if="form.errors.specifications" class="mt-1 text-xs text-rose-600">{{ form.errors.specifications }}</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Chính sách bảo hành</label>
                        <textarea v-model="form.warranty_policy" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"></textarea>
                        <p v-if="form.errors.warranty_policy" class="mt-1 text-xs text-rose-600">{{ form.errors.warranty_policy }}</p>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer md:col-span-2">
                        <input v-model="form.is_featured" type="checkbox" class="rounded border-slate-300 text-indigo-600" />
                        <span class="text-sm text-slate-700">Sản phẩm nổi bật</span>
                    </label>
                </div>
            </div>

            <!-- Hình ảnh -->
            <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="font-semibold text-slate-800">Hình ảnh</h2>
                    <div class="flex items-center gap-4">
                        <button
                            type="button"
                            :disabled="uploading"
                            class="inline-flex items-center gap-2 text-sm font-medium text-indigo-600 hover:text-indigo-700 disabled:opacity-60"
                            @click="pickImages"
                        >
                            <i class="fas" :class="uploading ? 'fa-spinner fa-spin' : 'fa-upload'"></i>
                            {{ uploading ? "Đang tải..." : "Chọn ảnh từ máy" }}
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-700"
                            @click="addImage"
                        >
                            <i class="fas fa-plus"></i> Thêm ảnh
                        </button>
                    </div>
                </div>

                <input
                    ref="fileInput"
                    type="file"
                    accept="image/*"
                    multiple
                    class="hidden"
                    @change="onFilesChange"
                />

                <div v-if="form.images.length" class="space-y-2">
                    <div v-for="(img, index) in form.images" :key="index" class="flex items-center gap-2">
                        <img
                            v-if="img"
                            :src="img"
                            alt="Xem trước"
                            class="h-10 w-10 object-cover rounded-lg border border-slate-200 shrink-0"
                        />
                        <input
                            v-model="form.images[index]"
                            type="text"
                            placeholder="Đường dẫn ảnh hoặc chọn ảnh từ máy tính"
                            class="flex-1 px-3 py-2 rounded-lg border border-slate-300 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none"
                        />
                        <button
                            type="button"
                            class="px-3 py-2 rounded-lg text-rose-600 hover:bg-rose-50"
                            @click="removeImage(index)"
                        >
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <p v-else class="text-sm text-slate-400">Chưa có hình ảnh nào.</p>
            </div>

            <!-- Biến thể -->
            <div class="bg-white rounded-xl shadow-sm p-5 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="font-semibold text-slate-800">Biến thể</h2>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 text-sm font-medium text-indigo-600 hover:text-indigo-700"
                        @click="addVariant"
                    >
                        <i class="fas fa-plus"></i> Thêm biến thể
                    </button>
                </div>

                <div v-if="form.variants.length" class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold">Tên biến thể</th>
                                <th class="px-3 py-2 text-left font-semibold">Giá</th>
                                <th class="px-3 py-2 text-left font-semibold">Giá gốc</th>
                                <th class="px-3 py-2 text-left font-semibold">% giảm</th>
                                <th class="px-3 py-2 text-left font-semibold">SKU</th>
                                <th class="px-3 py-2 text-left font-semibold">SL</th>
                                <th class="px-3 py-2"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="(v, index) in form.variants" :key="index">
                                <td class="px-3 py-2">
                                    <input v-model="form.variants[index].variant_name" type="text" class="w-40 px-2 py-1.5 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none" />
                                </td>
                                <td class="px-3 py-2">
                                    <input v-model="form.variants[index].price" type="number" min="0" class="w-28 px-2 py-1.5 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none" />
                                </td>
                                <td class="px-3 py-2">
                                    <input v-model="form.variants[index].original_price" type="number" min="0" class="w-28 px-2 py-1.5 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none" />
                                </td>
                                <td class="px-3 py-2">
                                    <input v-model="form.variants[index].discount_percentage" type="number" min="0" class="w-20 px-2 py-1.5 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none" />
                                </td>
                                <td class="px-3 py-2">
                                    <input v-model="form.variants[index].sku" type="text" class="w-32 px-2 py-1.5 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none" />
                                </td>
                                <td class="px-3 py-2">
                                    <input v-model="form.variants[index].qty" type="number" min="0" class="w-20 px-2 py-1.5 rounded-lg border border-slate-300 focus:border-indigo-500 outline-none" />
                                </td>
                                <td class="px-3 py-2 text-right">
                                    <button
                                        type="button"
                                        class="text-rose-600 hover:text-rose-700"
                                        @click="removeVariant(index)"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="text-sm text-slate-400">Chưa có biến thể nào.</p>
            </div>

            <div class="flex justify-end gap-3">
                <Link
                    :href="route('admin.products.index')"
                    class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50"
                >
                    Huỷ
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 disabled:opacity-60"
                >
                    <i class="fas fa-floppy-disk"></i>
                    {{ isEdit ? "Cập nhật" : "Lưu" }}
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
