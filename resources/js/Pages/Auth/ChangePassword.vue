<script setup>
import { ref } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import axios from "axios";
import ShopLayout from "@/Layouts/ShopLayout.vue";

const page = usePage();
const auth = page.props.$auth;

const loading = ref(false);

const form = ref({
    current_password: "",
    password: "",
    password_confirmation: "",
});

const submit = async () => {
    if (loading.value) return;
    loading.value = true;
    try {
        const res = await axios.post(route("password.update"), {
            current_password: form.value.current_password,
            password: form.value.password,
            password_confirmation: form.value.password_confirmation,
        });
        if (res.data.status === 1) {
            window.Toast.fire({ icon: "success", text: res.data.message });
            form.value = { current_password: "", password: "", password_confirmation: "" };
        } else {
            window.Toast.fire({ icon: "error", text: res.data.message });
        }
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Không thể đổi mật khẩu, vui lòng thử lại.",
        });
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <ShopLayout title="Đổi mật khẩu">
        <div class="max-w-md mx-auto px-4 sm:px-6 py-12">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
                <div class="text-center mb-6">
                    <div class="w-14 h-14 mx-auto rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-2xl">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-800 mt-4">Đổi mật khẩu</h1>
                    <p class="text-sm text-slate-400 mt-1" v-if="auth">
                        Tài khoản: <span class="font-medium text-slate-600">{{ auth.email }}</span>
                    </p>
                </div>

                <form class="space-y-4" @submit.prevent="submit">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Mật khẩu hiện tại</label>
                        <input
                            v-model="form.current_password"
                            type="password"
                            autocomplete="current-password"
                            placeholder="Nhập mật khẩu hiện tại"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Mật khẩu mới</label>
                        <input
                            v-model="form.password"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Tối thiểu 6 ký tự"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Nhập lại mật khẩu mới</label>
                        <input
                            v-model="form.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Nhập lại mật khẩu mới"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60"
                        :disabled="loading"
                    >
                        <i class="fas fa-lock"></i> {{ loading ? "Đang xử lý..." : "Đổi mật khẩu" }}
                    </button>
                </form>

                <p class="text-center text-sm text-slate-500 mt-6">
                    <Link :href="route('home')" class="font-semibold text-indigo-600 hover:text-indigo-700">
                        Về trang chủ
                    </Link>
                </p>
            </div>
        </div>
    </ShopLayout>
</template>
