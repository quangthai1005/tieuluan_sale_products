<script setup>
import { computed, ref } from "vue";
import { Link, router } from "@inertiajs/vue3";
import axios from "axios";
import ShopLayout from "@/Layouts/ShopLayout.vue";

const step = ref(1);
const loading = ref(false);

const form = ref({
    email: "",
    code: "",
    password: "",
    password_confirmation: "",
});

const maskedEmail = computed(() => form.value.email);

const sendCode = async () => {
    if (loading.value) return;
    loading.value = true;
    try {
        const res = await axios.post(route("password.sendCode"), { email: form.value.email });
        if (res.data.status === 1) {
            step.value = 2;
            window.Toast.fire({ icon: "success", text: res.data.message });
        } else {
            window.Toast.fire({ icon: "error", text: res.data.message });
        }
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Không thể gửi mã, vui lòng thử lại.",
        });
    } finally {
        loading.value = false;
    }
};

const resendCode = async () => {
    if (loading.value) return;
    loading.value = true;
    try {
        const res = await axios.post(route("password.sendCode"), { email: form.value.email });
        window.Toast.fire({
            icon: res.data.status === 1 ? "success" : "error",
            text: res.data.message,
        });
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Không thể gửi lại mã, vui lòng thử lại.",
        });
    } finally {
        loading.value = false;
    }
};

const submitReset = async () => {
    if (loading.value) return;
    loading.value = true;
    try {
        const res = await axios.post(route("password.reset"), {
            email: form.value.email,
            code: form.value.code,
            password: form.value.password,
            password_confirmation: form.value.password_confirmation,
        });
        if (res.data.status === 1) {
            window.Toast.fire({ icon: "success", text: res.data.message });
            setTimeout(() => router.visit(route("login")), 800);
        } else {
            window.Toast.fire({ icon: "error", text: res.data.message });
        }
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Không thể đặt lại mật khẩu, vui lòng thử lại.",
        });
    } finally {
        loading.value = false;
    }
};

const backToEmail = () => {
    step.value = 1;
    form.value.code = "";
    form.value.password = "";
    form.value.password_confirmation = "";
};
</script>

<template>
    <ShopLayout title="Quên mật khẩu">
        <div class="max-w-md mx-auto px-4 sm:px-6 py-12">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
                <div class="text-center mb-6">
                    <div class="w-14 h-14 mx-auto rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-2xl">
                        <i class="fas fa-key"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-800 mt-4">Quên mật khẩu</h1>
                    <p class="text-sm text-slate-400 mt-1">
                        {{ step === 1 ? "Nhập email để nhận mã đặt lại mật khẩu" : "Nhập mã xác nhận và mật khẩu mới" }}
                    </p>
                </div>

                <!-- Bước 1: Nhập email -->
                <form v-if="step === 1" class="space-y-4" @submit.prevent="sendCode">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Email</label>
                        <input
                            v-model="form.email"
                            type="email"
                            autocomplete="username"
                            placeholder="you@example.com"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60"
                        :disabled="loading"
                    >
                        <i class="fas fa-paper-plane"></i> {{ loading ? "Đang gửi..." : "Gửi mã xác nhận" }}
                    </button>
                </form>

                <!-- Bước 2: Nhập mã + mật khẩu mới -->
                <form v-else class="space-y-4" @submit.prevent="submitReset">
                    <p class="text-sm text-slate-500">
                        Mã xác nhận đã được gửi tới <span class="font-semibold text-slate-700">{{ maskedEmail }}</span>.
                        Vui lòng kiểm tra email của bạn.
                    </p>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Mã xác nhận</label>
                        <input
                            v-model="form.code"
                            type="text"
                            inputmode="numeric"
                            maxlength="6"
                            placeholder="Nhập 6 chữ số"
                            class="w-full text-center tracking-[6px] font-semibold rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-lg"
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
                        <i class="fas fa-check"></i> {{ loading ? "Đang xử lý..." : "Đặt lại mật khẩu" }}
                    </button>

                    <div class="flex items-center justify-between text-sm">
                        <button type="button" class="font-medium text-indigo-600 hover:text-indigo-700" @click="backToEmail">
                            <i class="fas fa-arrow-left mr-1"></i>Đổi email khác
                        </button>
                        <button type="button" class="font-medium text-slate-500 hover:text-slate-700" :disabled="loading" @click="resendCode">
                            Gửi lại mã
                        </button>
                    </div>
                </form>

                <p class="text-center text-sm text-slate-500 mt-6">
                    <Link :href="route('login')" class="font-semibold text-indigo-600 hover:text-indigo-700">
                        Quay lại đăng nhập
                    </Link>
                </p>
            </div>
        </div>
    </ShopLayout>
</template>
