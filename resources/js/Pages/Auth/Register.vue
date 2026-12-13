<script setup>
import { Link, useForm } from "@inertiajs/vue3";
import ShopLayout from "@/Layouts/ShopLayout.vue";

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
    phone: "",
});

const submit = () => {
    form.post(route("register.store"), {
        onFinish: () => form.reset("password", "password_confirmation"),
    });
};
</script>

<template>
    <ShopLayout title="Đăng ký">
        <div class="max-w-md mx-auto px-4 sm:px-6 py-12">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
                <div class="text-center mb-6">
                    <div class="w-14 h-14 mx-auto rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-2xl">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-800 mt-4">Đăng ký</h1>
                    <p class="text-sm text-slate-400 mt-1">Tạo tài khoản để bắt đầu mua sắm</p>
                </div>

                <form class="space-y-4" @submit.prevent="submit">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Họ và tên</label>
                        <input
                            v-model="form.name"
                            type="text"
                            autocomplete="name"
                            placeholder="Nguyễn Văn A"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                        <p v-if="form.errors.name" class="text-rose-500 text-xs mt-1">{{ form.errors.name }}</p>
                    </div>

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
                        <label class="block text-sm font-medium text-slate-600 mb-1">Số điện thoại</label>
                        <input
                            v-model="form.phone"
                            type="text"
                            autocomplete="tel"
                            placeholder="09xxxxxxxx"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                        <p v-if="form.errors.phone" class="text-rose-500 text-xs mt-1">{{ form.errors.phone }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Mật khẩu</label>
                        <input
                            v-model="form.password"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Tối thiểu 6 ký tự"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                        <p v-if="form.errors.password" class="text-rose-500 text-xs mt-1">{{ form.errors.password }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Nhập lại mật khẩu</label>
                        <input
                            v-model="form.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            placeholder="Nhập lại mật khẩu"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60"
                        :disabled="form.processing"
                    >
                        <i class="fas fa-user-plus"></i> Đăng ký
                    </button>
                </form>

                <p class="text-center text-sm text-slate-500 mt-6">
                    Đã có tài khoản?
                    <Link :href="route('login')" class="font-semibold text-indigo-600 hover:text-indigo-700">Đăng nhập</Link>
                </p>
            </div>
        </div>
    </ShopLayout>
</template>
