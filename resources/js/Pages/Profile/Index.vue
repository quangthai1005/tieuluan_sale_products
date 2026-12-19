<script setup>
import { ref } from "vue";
import { Link } from "@inertiajs/vue3";
import axios from "axios";
import ShopLayout from "@/Layouts/ShopLayout.vue";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const user = props.data.user || {};

const form = ref({
    phone: user.phone || "",
    address: user.address || "",
});

const loading = ref(false);

const submit = async () => {
    if (loading.value) return;
    loading.value = true;
    try {
        const res = await axios.put(route("profile.update"), {
            phone: form.value.phone,
            address: form.value.address,
        });
        if (res.data.status === 1) {
            window.Toast.fire({ icon: "success", text: res.data.message });
        } else {
            window.Toast.fire({ icon: "error", text: res.data.message });
        }
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Không thể cập nhật thông tin, vui lòng thử lại.",
        });
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <ShopLayout title="Thông tin cá nhân">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 py-12">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
                <div class="flex items-center gap-4 mb-6 pb-6 border-b border-slate-100">
                    <div class="w-16 h-16 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-xl font-bold text-slate-800 truncate">{{ user.name }}</h1>
                        <p class="text-sm text-slate-400 truncate">{{ user.email }}</p>
                    </div>
                </div>

                <form class="space-y-5" @submit.prevent="submit">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Họ tên</label>
                        <input
                            :value="user.name"
                            type="text"
                            disabled
                            class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm text-slate-500"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Email</label>
                        <input
                            :value="user.email"
                            type="email"
                            disabled
                            class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm text-slate-500"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Số điện thoại</label>
                        <input
                            v-model="form.phone"
                            type="text"
                            placeholder="VD: 0327734818"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Địa chỉ</label>
                        <textarea
                            v-model="form.address"
                            rows="3"
                            placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        ></textarea>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60"
                            :disabled="loading"
                        >
                            <i class="fas fa-floppy-disk"></i> {{ loading ? "Đang lưu..." : "Lưu thay đổi" }}
                        </button>
                        <Link
                            :href="route('password.change')"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-lg border border-slate-300 text-slate-600 font-medium hover:bg-slate-50"
                        >
                            <i class="fas fa-lock"></i> Đổi mật khẩu
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </ShopLayout>
</template>
