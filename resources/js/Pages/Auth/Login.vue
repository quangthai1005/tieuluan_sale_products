<script setup>
import { Link, useForm } from "@inertiajs/vue3";
import ShopLayout from "@/Layouts/ShopLayout.vue";

const form = useForm({
    email: "",
    password: "",
    remember: false,
});

const submit = () => {
    form.post(route("login.store"), {
        onFinish: () => form.reset("password"),
    });
};
</script>

<template>
    <ShopLayout title="Đăng nhập">
        <div class="max-w-md mx-auto px-4 sm:px-6 py-12">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
                <div class="text-center mb-6">
                    <div class="w-14 h-14 mx-auto rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-2xl">
                        <i class="fas fa-right-to-bracket"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-800 mt-4">Đăng nhập</h1>
                    <p class="text-sm text-slate-400 mt-1">Đăng nhập để tiếp tục mua sắm</p>
                </div>

                <form class="space-y-4" @submit.prevent="submit">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Email</label>
                        <input
                            v-model="form.email"
                            type="email"
                            autocomplete="username"
                            placeholder="you@example.com"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                        <p v-if="form.errors.email" class="text-rose-500 text-xs mt-1">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-sm font-medium text-slate-600">Mật khẩu</label>
                            <Link :href="route('password.forgot')" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">
                                Quên mật khẩu?
                            </Link>
                        </div>
                        <input
                            v-model="form.password"
                            type="password"
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                        <p v-if="form.errors.password" class="text-rose-500 text-xs mt-1">{{ form.errors.password }}</p>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input
                            v-model="form.remember"
                            type="checkbox"
                            class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                        />
                        Ghi nhớ đăng nhập
                    </label>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60"
                        :disabled="form.processing"
                    >
                        <i class="fas fa-right-to-bracket"></i> Đăng nhập
                    </button>
                </form>

                <p class="text-center text-sm text-slate-500 mt-6">
                    Chưa có tài khoản?
                    <Link :href="route('register')" class="font-semibold text-indigo-600 hover:text-indigo-700">Đăng ký ngay</Link>
                </p>
            </div>
        </div>
    </ShopLayout>
</template>
