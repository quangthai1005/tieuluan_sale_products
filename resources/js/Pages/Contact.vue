<script setup>
import { ref } from "vue";
import { Link } from "@inertiajs/vue3";
import axios from "axios";
import ShopLayout from "@/Layouts/ShopLayout.vue";

const contactInfo = [
    {
        icon: "fa-phone",
        color: "bg-indigo-50 text-indigo-600",
        label: "Hotline",
        value: "0327 734 818",
        href: "tel:0327734818",
    },
    {
        icon: "fa-envelope",
        color: "bg-emerald-50 text-emerald-600",
        label: "Email",
        value: "hotro@thaihqdevshop.vn",
        href: "mailto:hotro@thaihqdevshop.vn",
    },
    {
        icon: "fa-location-dot",
        color: "bg-amber-50 text-amber-600",
        label: "Địa chỉ",
        value: "Khu II, Đại học Cần Thơ, đường 3/2, Q. Ninh Kiều, TP. Cần Thơ",
        href: null,
    },
    {
        icon: "fa-clock",
        color: "bg-rose-50 text-rose-600",
        label: "Giờ làm việc",
        value: "8:00 - 21:00 (Thứ 2 - Chủ nhật)",
        href: null,
    },
];

const stats = [
    { icon: "fa-box-open", value: "5.000+", label: "Sản phẩm chính hãng" },
    { icon: "fa-users", value: "10.000+", label: "Khách hàng tin dùng" },
    { icon: "fa-truck-fast", value: "Toàn quốc", label: "Giao hàng tận nơi" },
    { icon: "fa-star", value: "4.9/5", label: "Đánh giá hài lòng" },
];

const form = ref({
    name: "",
    email: "",
    phone: "",
    message: "",
});

const loading = ref(false);

const submitContact = async () => {
    if (loading.value) return;
    loading.value = true;
    try {
        const res = await axios.post(route("contact.send"), form.value);
        if (res.data.status === 1) {
            window.Toast.fire({ icon: "success", text: res.data.message });
            form.value = { name: "", email: "", phone: "", message: "" };
        } else {
            window.Toast.fire({ icon: "error", text: res.data.message });
        }
    } catch (e) {
        window.Toast.fire({
            icon: "error",
            text: e?.response?.data?.message || "Không thể gửi liên hệ, vui lòng thử lại.",
        });
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <ShopLayout title="Liên hệ">
        <!-- Banner -->
        <section class="bg-gradient-to-r from-indigo-600 to-indigo-500 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
                <div class="max-w-2xl">
                    <p class="text-indigo-100 font-medium mb-2">
                        <i class="fas fa-headset mr-1"></i> ThaiHQDevShop
                    </p>
                    <h1 class="text-3xl sm:text-4xl font-bold leading-tight">Liên hệ với chúng tôi</h1>
                    <p class="mt-4 text-indigo-100 text-base sm:text-lg">
                        Cần tư vấn sản phẩm hay hỗ trợ đơn hàng? Đội ngũ ThaiHQDevShop luôn sẵn sàng phục vụ bạn nhiệt tình.
                    </p>
                </div>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
            <!-- Giới thiệu cửa hàng -->
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        <i class="fas fa-store text-indigo-600 mr-2"></i>Cửa hàng công nghệ uy tín
                    </h2>
                    <p class="mt-4 text-slate-600 leading-relaxed">
                        <strong>ThaiHQDevShop</strong> là cửa hàng chuyên cung cấp điện thoại, laptop và phụ kiện công nghệ
                        chính hãng. Chúng tôi cam kết mang đến sản phẩm chất lượng với giá tốt mỗi ngày.
                    </p>
                    <p class="mt-3 text-slate-600 leading-relaxed">
                        Mỗi đơn hàng đều được kiểm tra kỹ trước khi giao, bảo hành 1 đổi 1, giao hàng tận nơi và hỗ trợ đổi trả
                        trong 7 ngày. Sự hài lòng của khách hàng là ưu tiên hàng đầu của chúng tôi.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <Link
                            :href="route('policy')"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700"
                        >
                            <i class="fas fa-file-shield"></i>
                            Xem chính sách của shop
                        </Link>
                        <Link
                            :href="route('products.index')"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-50"
                        >
                            <i class="fas fa-bag-shopping"></i>
                            Mua sắm ngay
                        </Link>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div
                        v-for="(s, i) in stats"
                        :key="i"
                        class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 text-center"
                    >
                        <i class="fas text-2xl text-indigo-600" :class="s.icon"></i>
                        <p class="mt-2 text-xl font-bold text-slate-800">{{ s.value }}</p>
                        <p class="text-xs text-slate-500">{{ s.label }}</p>
                    </div>
                </div>
            </section>

            <!-- Thông tin liên hệ -->
            <section>
                <h2 class="text-2xl font-bold text-slate-800 mb-6">
                    <i class="fas fa-address-book text-indigo-600 mr-2"></i>Thông tin liên hệ
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div
                        v-for="(c, i) in contactInfo"
                        :key="i"
                        class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 flex items-start gap-4"
                    >
                        <span class="shrink-0 w-11 h-11 rounded-lg flex items-center justify-center text-lg" :class="c.color">
                            <i class="fas" :class="c.icon"></i>
                        </span>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400 font-semibold">{{ c.label }}</p>
                            <a
                                v-if="c.href"
                                :href="c.href"
                                class="mt-1 block text-slate-700 font-medium hover:text-indigo-600"
                            >
                                {{ c.value }}
                            </a>
                            <p v-else class="mt-1 text-slate-700 font-medium">{{ c.value }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Form gửi liên hệ -->
            <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <h2 class="text-2xl font-bold text-slate-800">
                    <i class="fas fa-paper-plane text-indigo-600 mr-2"></i>Gửi nội dung cần hỗ trợ
                </h2>
                <p class="mt-2 text-slate-500 text-sm">
                    Điền thông tin bên dưới, chúng tôi sẽ phản hồi qua email của bạn trong thời gian sớm nhất.
                </p>

                <form class="mt-6 space-y-4" @submit.prevent="submitContact">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Họ tên <span class="text-rose-500">*</span></label>
                            <input
                                v-model="form.name"
                                type="text"
                                maxlength="100"
                                placeholder="Nguyễn Văn A"
                                class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-1">Email <span class="text-rose-500">*</span></label>
                            <input
                                v-model="form.email"
                                type="email"
                                maxlength="255"
                                placeholder="you@example.com"
                                class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Số điện thoại</label>
                        <input
                            v-model="form.phone"
                            type="text"
                            maxlength="20"
                            placeholder="Không bắt buộc"
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">Nội dung cần hỗ trợ <span class="text-rose-500">*</span></label>
                        <textarea
                            v-model="form.message"
                            rows="5"
                            maxlength="2000"
                            placeholder="Mô tả chi tiết vấn đề hoặc câu hỏi của bạn..."
                            class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        ></textarea>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60"
                        :disabled="loading"
                    >
                        <i class="fas fa-paper-plane"></i>
                        {{ loading ? "Đang gửi..." : "Gửi liên hệ" }}
                    </button>
                </form>
            </section>
        </div>
    </ShopLayout>
</template>
