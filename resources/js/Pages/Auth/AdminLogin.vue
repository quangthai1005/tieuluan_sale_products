<script setup>
import { Head, useForm } from "@inertiajs/vue3";

const form = useForm({
    email: "",
    password: "",
    remember: false,
});

const submit = () => {
    form.post(route("admin.login.store"), {
        onFinish: () => form.reset("password"),
    });
};
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-slate-900 px-4">
        <Head title="Đăng nhập quản trị" />

        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
            <div class="text-center mb-6">
                <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-600 text-white text-2xl">
                    <i class="fas fa-microchip"></i>
                </span>
                <h1 class="text-2xl font-bold text-slate-800 mt-4">ThaiHQDevShop</h1>
                <p class="text-sm text-slate-400 mt-1">Đăng nhập khu vực quản trị</p>
            </div>

            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        autocomplete="username"
                        placeholder="admin@example.com"
                        class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                    />
                    <p v-if="form.errors.email" class="text-rose-500 text-xs mt-1">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Mật khẩu</label>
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
        </div>
    </div>
</template>
