<script setup>
import { Link } from "@inertiajs/vue3";
import ShopLayout from "@/Layouts/ShopLayout.vue";

const policies = [
    {
        icon: "fa-shield-halved",
        color: "bg-emerald-50 text-emerald-600",
        title: "Bảo hành 1 đổi 1",
        desc: "Sản phẩm lỗi do nhà sản xuất trong thời gian bảo hành sẽ được đổi ngay 1-1 sản phẩm mới cùng loại, không mất phí.",
        points: [
            "Áp dụng cho sản phẩm còn nguyên hộp và đầy đủ phụ kiện.",
            "Không áp dụng cho sản phẩm hư hỏng do rơi vỡ, vào nước.",
            "Hỗ trợ nhanh trong 1 - 2 ngày làm việc.",
        ],
    },
    {
        icon: "fa-truck-fast",
        color: "bg-indigo-50 text-indigo-600",
        title: "Giao hàng tận nơi",
        desc: "Giao tận nhà trên toàn quốc, đóng gói cẩn thận và kiểm tra hàng trước khi thanh toán.",
        points: [
            "Nội thành: giao trong ngày, phí ship ưu đãi.",
            "Tỉnh thành khác: 1 - 3 ngày làm việc.",
            "Miễn phí vận chuyển cho đơn hàng từ 1.000.000đ.",
        ],
    },
    {
        icon: "fa-rotate-left",
        color: "bg-amber-50 text-amber-600",
        title: "Đổi trả trong 7 ngày",
        desc: "Đổi mới hoặc hoàn tiền trong vòng 7 ngày nếu sản phẩm không đúng mô tả hoặc bạn đổi ý.",
        points: [
            "Sản phẩm còn nguyên tem, hộp và phụ kiện đi kèm.",
            "Hoàn tiền 100% nếu lỗi thuộc về shop.",
            "Hỗ trợ đổi sang sản phẩm khác cùng giá trị.",
        ],
    },
    {
        icon: "fa-credit-card",
        color: "bg-sky-50 text-sky-600",
        title: "Thanh toán linh hoạt",
        desc: "Bạn có thể chọn thanh toán khi nhận hàng (COD) hoặc thanh toán online qua cổng VNPay an toàn.",
        points: [
            "COD: kiểm tra hàng rồi mới trả tiền.",
            "VNPay: hỗ trợ thẻ ATM, Visa, MasterCard.",
            "Bảo mật giao dịch theo tiêu chuẩn của VNPay.",
        ],
    },
    {
        icon: "fa-user-lock",
        color: "bg-rose-50 text-rose-600",
        title: "Bảo mật thông tin",
        desc: "Thông tin cá nhân và dữ liệu đơn hàng của bạn được bảo mật tuyệt đối, không chia sẻ cho bên thứ ba.",
        points: [
            "Chỉ dùng thông tin để xử lý đơn hàng và giao hàng.",
            "Mật khẩu tài khoản được mã hoá một chiều.",
            "Không lưu thông tin thẻ thanh toán của khách.",
        ],
    },
    {
        icon: "fa-heart",
        color: "bg-fuchsia-50 text-fuchsia-600",
        title: "Cam kết dịch vụ",
        desc: "Đội ngũ ThaiHQDevShop luôn tư vấn nhiệt tình, hỗ trợ khách hàng trước - trong - sau khi mua.",
        points: [
            "Tư vấn chọn sản phẩm phù hợp nhu cầu và ngân sách.",
            "Hỗ trợ kỹ thuật, cài đặt và hướng dẫn sử dụng.",
            "Phản hồi nhanh qua hotline và fanpage.",
        ],
    },
];
</script>

<template>
    <ShopLayout title="Chính sách của shop">
        <!-- Banner -->
        <section class="bg-gradient-to-r from-indigo-600 to-indigo-500 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
                <div class="max-w-2xl">
                    <p class="text-indigo-100 font-medium mb-2">
                        <i class="fas fa-file-shield mr-1"></i> ThaiHQDevShop
                    </p>
                    <h1 class="text-3xl sm:text-4xl font-bold leading-tight">Chính sách của shop</h1>
                    <p class="mt-4 text-indigo-100 text-base sm:text-lg">
                        Mua sắm an tâm với chính sách bảo hành 1 đổi 1, giao hàng tận nơi và dịch vụ hỗ trợ nhiệt tình.
                    </p>
                </div>
            </div>
        </section>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <!-- Cam kết nhanh -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-10">
                <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 text-center">
                    <i class="fas fa-shield-halved text-2xl text-emerald-500"></i>
                    <p class="mt-2 text-sm font-semibold text-slate-700">Bảo hành 1 đổi 1</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 text-center">
                    <i class="fas fa-truck-fast text-2xl text-indigo-500"></i>
                    <p class="mt-2 text-sm font-semibold text-slate-700">Giao hàng tận nơi</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 text-center">
                    <i class="fas fa-rotate-left text-2xl text-amber-500"></i>
                    <p class="mt-2 text-sm font-semibold text-slate-700">Đổi trả 7 ngày</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 text-center">
                    <i class="fas fa-headset text-2xl text-rose-500"></i>
                    <p class="mt-2 text-sm font-semibold text-slate-700">Hỗ trợ nhiệt tình</p>
                </div>
            </div>

            <!-- Nội dung chính sách -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div
                    v-for="(p, index) in policies"
                    :key="index"
                    class="bg-white rounded-xl border border-slate-100 shadow-sm p-6 flex gap-4"
                >
                    <span
                        class="shrink-0 w-12 h-12 rounded-lg flex items-center justify-center text-xl"
                        :class="p.color"
                    >
                        <i class="fas" :class="p.icon"></i>
                    </span>
                    <div>
                        <h2 class="text-lg font-semibold text-slate-800">{{ p.title }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ p.desc }}</p>
                        <ul class="mt-3 space-y-1.5">
                            <li v-for="(item, i) in p.points" :key="i" class="flex items-start gap-2 text-sm text-slate-600">
                                <i class="fas fa-circle-check text-emerald-500 mt-0.5"></i>
                                <span>{{ item }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="mt-10 bg-slate-800 rounded-2xl p-8 text-center text-white">
                <h2 class="text-xl sm:text-2xl font-bold">Cần hỗ trợ thêm?</h2>
                <p class="mt-2 text-slate-300">
                    Xem chính sách chưa rõ chỗ nào? Liên hệ ngay để được tư vấn miễn phí.
                </p>
                <div class="mt-5 flex flex-wrap justify-center gap-3">
                    <Link
                        :href="route('contact')"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700"
                    >
                        <i class="fas fa-headset"></i>
                        Liên hệ với shop
                    </Link>
                    <Link
                        :href="route('products.index')"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-white text-slate-800 font-semibold hover:bg-slate-100"
                    >
                        <i class="fas fa-bag-shopping"></i>
                        Tiếp tục mua sắm
                    </Link>
                </div>
            </div>
        </div>
    </ShopLayout>
</template>
