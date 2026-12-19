<script setup>
import { computed, ref, watch } from "vue";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import axios from "axios";
import ShopLayout from "@/Layouts/ShopLayout.vue";
import { useCartCount } from "@/composables/useCartCount";

const props = defineProps({
    data: { type: Object, default: () => ({}) },
});

const page = usePage();
const auth = page.props.$auth || {};
const { setCount } = useCartCount();

const cart = computed(() => props.data.cart || { subtotal: 0, quantity: 0, items: [] });
const items = computed(() => cart.value.items || []);
const provinces = computed(() => props.data.provinces || []);
const addresses = computed(() => props.data.addresses || []);

const formatMoney = (v) =>
    new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(v || 0);

const fullAddress = (a) =>
    [a.address, a.ward?.name, a.district?.name, a.province?.name]
        .filter(Boolean)
        .join(", ");

const form = useForm({
    address_id: "",
    full_name: auth.name || "",
    email: auth.email || "",
    telephone: auth.phone || "",
    address: "",
    province_id: "",
    district_id: "",
    ward_id: "",
    payment_method: "cod",
    note: "",
    save_address: true,
});

// Địa chỉ đang chọn khi đặt hàng: id địa chỉ đã lưu, hoặc "new" để nhập địa chỉ mới
const selectedAddressId = ref(addresses.value.length ? addresses.value[0].id : "new");
const isNewAddress = computed(() => selectedAddressId.value === "new");

watch(
    selectedAddressId,
    (val) => {
        if (val === "new") {
            form.address_id = "";
        } else {
            form.address_id = val;
        }
    },
    { immediate: true }
);

const districts = ref([]);
const wards = ref([]);
const loadingDistricts = ref(false);
const loadingWards = ref(false);

watch(
    () => form.province_id,
    async (id) => {
        form.district_id = "";
        form.ward_id = "";
        districts.value = [];
        wards.value = [];
        if (!id) return;

        const province = provinces.value.find((p) => p.id === id);
        if (!province) return;

        loadingDistricts.value = true;
        try {
            const res = await axios.get(`/api/provinces/${province.code}/districts`);
            districts.value = res.data.data || [];
        } catch (e) {
            window.Toast.fire({ icon: "error", text: "Không tải được danh sách quận/huyện" });
        } finally {
            loadingDistricts.value = false;
        }
    }
);

watch(
    () => form.district_id,
    async (id) => {
        form.ward_id = "";
        wards.value = [];
        if (!id) return;

        const district = districts.value.find((d) => d.id === id);
        if (!district) return;

        loadingWards.value = true;
        try {
            const res = await axios.get(`/api/districts/${district.code}/wards`);
            wards.value = res.data.data || [];
        } catch (e) {
            window.Toast.fire({ icon: "error", text: "Không tải được danh sách phường/xã" });
        } finally {
            loadingWards.value = false;
        }
    }
);

const submit = () => {
    if (!items.value.length) return;
    form.post(route("checkout.store"), {
        // Đặt hàng thành công -> giỏ hàng đã được xoá ở server, cập nhật lại số lượng ngay
        onSuccess: () => setCount(0),
    });
};
</script>

<template>
    <ShopLayout title="Thanh toán">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                <i class="fas fa-credit-card text-indigo-600"></i> Thanh toán
            </h1>

            <div v-if="!items.length" class="bg-white border border-dashed border-slate-200 rounded-xl p-12 text-center">
                <i class="fas fa-cart-shopping text-slate-300 text-5xl mb-4"></i>
                <p class="text-lg font-medium text-slate-600">Không có sản phẩm để thanh toán</p>
                <Link
                    :href="route('products.index')"
                    class="inline-flex items-center gap-2 mt-5 px-6 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700"
                >
                    <i class="fas fa-bag-shopping"></i> Mua sắm ngay
                </Link>
            </div>

            <form v-else class="grid grid-cols-1 lg:grid-cols-3 gap-6" @submit.prevent="submit">
                <!-- Thông tin giao hàng -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6">
                        <h2 class="font-bold text-slate-800 mb-4">Địa chỉ giao hàng</h2>

                        <!-- Danh sách địa chỉ đã lưu của khách hàng -->
                        <div v-if="addresses.length" class="space-y-3 mb-5">
                            <label
                                v-for="addr in addresses"
                                :key="addr.id"
                                class="flex items-start gap-3 p-3 rounded-lg border cursor-pointer transition"
                                :class="selectedAddressId === addr.id ? 'border-indigo-500 bg-indigo-50' : 'border-slate-200 hover:bg-slate-50'"
                            >
                                <input
                                    v-model="selectedAddressId"
                                    type="radio"
                                    name="shipping_address"
                                    :value="addr.id"
                                    class="mt-1 text-indigo-600 focus:ring-indigo-500"
                                />
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 flex flex-wrap items-center gap-2">
                                        {{ addr.full_name }} - {{ addr.telephone }}
                                        <span v-if="addr.is_default" class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">Mặc định</span>
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ fullAddress(addr) }}</p>
                                </div>
                            </label>

                            <label
                                class="flex items-center gap-3 p-3 rounded-lg border cursor-pointer transition"
                                :class="selectedAddressId === 'new' ? 'border-indigo-500 bg-indigo-50' : 'border-slate-200 hover:bg-slate-50'"
                            >
                                <input
                                    v-model="selectedAddressId"
                                    type="radio"
                                    name="shipping_address"
                                    value="new"
                                    class="text-indigo-600 focus:ring-indigo-500"
                                />
                                <span class="flex items-center gap-2 text-sm text-slate-700">
                                    <i class="fas fa-plus text-indigo-600"></i> Thêm địa chỉ mới
                                </span>
                            </label>
                        </div>

                        <p v-if="isNewAddress && addresses.length" class="text-sm font-semibold text-slate-700 mb-3">Thông tin địa chỉ mới</p>

                        <div v-if="isNewAddress" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1">Họ và tên <span class="text-rose-500">*</span></label>
                                <input
                                    v-model="form.full_name"
                                    type="text"
                                    class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                />
                                <p v-if="form.errors.full_name" class="text-rose-500 text-xs mt-1">{{ form.errors.full_name }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1">Số điện thoại <span class="text-rose-500">*</span></label>
                                <input
                                    v-model="form.telephone"
                                    type="text"
                                    class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                />
                                <p v-if="form.errors.telephone" class="text-rose-500 text-xs mt-1">{{ form.errors.telephone }}</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-slate-600 mb-1">Email</label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                />
                                <p v-if="form.errors.email" class="text-rose-500 text-xs mt-1">{{ form.errors.email }}</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-slate-600 mb-1">Địa chỉ <span class="text-rose-500">*</span></label>
                                <input
                                    v-model="form.address"
                                    type="text"
                                    placeholder="Số nhà, tên đường..."
                                    class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                />
                                <p v-if="form.errors.address" class="text-rose-500 text-xs mt-1">{{ form.errors.address }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1">Tỉnh / Thành phố</label>
                                <select
                                    v-model="form.province_id"
                                    class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                >
                                    <option value="">Chọn Tỉnh / Thành phố</option>
                                    <option v-for="p in provinces" :key="p.id" :value="p.id">{{ p.name }}</option>
                                </select>
                                <p v-if="form.errors.province_id" class="text-rose-500 text-xs mt-1">{{ form.errors.province_id }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-1">Quận / Huyện</label>
                                <select
                                    v-model="form.district_id"
                                    :disabled="!form.province_id"
                                    class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm bg-slate-50 disabled:opacity-60"
                                >
                                    <option value="">Chọn Quận / Huyện</option>
                                    <option v-for="d in districts" :key="d.id" :value="d.id">{{ d.name }}</option>
                                </select>
                                <p v-if="loadingDistricts" class="text-xs text-slate-400 mt-1">Đang tải dữ liệu...</p>
                                <p v-else-if="form.province_id && !districts.length" class="text-xs text-slate-400 mt-1">Không có dữ liệu.</p>
                                <p v-if="form.errors.district_id" class="text-rose-500 text-xs mt-1">{{ form.errors.district_id }}</p>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-slate-600 mb-1">Phường / Xã</label>
                                <select
                                    v-model="form.ward_id"
                                    :disabled="!form.district_id"
                                    class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm bg-slate-50 disabled:opacity-60"
                                >
                                    <option value="">Chọn Phường / Xã</option>
                                    <option v-for="w in wards" :key="w.id" :value="w.id">{{ w.name }}</option>
                                </select>
                                <p v-if="loadingWards" class="text-xs text-slate-400 mt-1">Đang tải dữ liệu...</p>
                                <p v-else-if="form.district_id && !wards.length" class="text-xs text-slate-400 mt-1">Không có dữ liệu.</p>
                                <p v-if="form.errors.ward_id" class="text-rose-500 text-xs mt-1">{{ form.errors.ward_id }}</p>
                            </div>
                        </div>

                        <label v-if="isNewAddress" class="flex items-center gap-2 mt-4 cursor-pointer">
                            <input
                                v-model="form.save_address"
                                type="checkbox"
                                class="rounded text-indigo-600 focus:ring-indigo-500"
                            />
                            <span class="text-sm text-slate-600">Lưu địa chỉ này vào sổ địa chỉ</span>
                        </label>
                    </div>

                    <!-- Phương thức thanh toán -->
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6">
                        <h2 class="font-bold text-slate-800 mb-4">Phương thức thanh toán</h2>
                        <div class="space-y-3">
                            <label class="flex items-center gap-3 p-3 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                                <input
                                    v-model="form.payment_method"
                                    type="radio"
                                    value="cod"
                                    class="text-indigo-600 focus:ring-indigo-500"
                                />
                                <span class="flex items-center gap-2 text-sm text-slate-700">
                                    <i class="fas fa-truck text-indigo-600"></i> Thanh toán khi nhận hàng (COD)
                                </span>
                            </label>
                            <label class="flex items-center gap-3 p-3 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                                <input
                                    v-model="form.payment_method"
                                    type="radio"
                                    value="vnpay"
                                    class="text-indigo-600 focus:ring-indigo-500"
                                />
                                <span class="flex items-center gap-2 text-sm text-slate-700">
                                    <i class="fas fa-building-columns text-indigo-600"></i> Chuyển khoản / Thanh toán qua VNPay
                                </span>
                            </label>
                        </div>

                        <div
                            v-if="form.payment_method === 'vnpay'"
                            class="mt-4 flex items-start gap-2 rounded-lg bg-indigo-50 border border-indigo-100 p-3 text-xs text-indigo-700"
                        >
                            <i class="fas fa-circle-info mt-0.5"></i>
                            <span>
                                Sau khi bấm <b>Đặt hàng</b>, bạn sẽ được chuyển đến cổng thanh toán
                                <b>VNPay</b> để hoàn tất giao dịch (thẻ ATM, thẻ quốc tế, QR...).
                            </span>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-slate-600 mb-1">Ghi chú</label>
                            <textarea
                                v-model="form.note"
                                rows="3"
                                placeholder="Ghi chú cho đơn hàng (không bắt buộc)"
                                class="w-full rounded-lg border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            ></textarea>
                            <p v-if="form.errors.note" class="text-rose-500 text-xs mt-1">{{ form.errors.note }}</p>
                        </div>
                    </div>
                </div>

                <!-- Tóm tắt đơn -->
                <aside class="lg:col-span-1">
                    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 lg:sticky lg:top-20">
                        <h2 class="font-bold text-slate-800 mb-4">Đơn hàng ({{ cart.quantity }})</h2>

                        <div class="space-y-3 max-h-64 overflow-y-auto pr-1">
                            <div v-for="item in items" :key="item.id" class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-slate-100 overflow-hidden shrink-0">
                                    <img
                                        v-if="item.product?.images?.length"
                                        :src="item.product.images[0].image"
                                        :alt="item.product.title"
                                        class="w-full h-full object-cover"
                                    />
                                    <div v-else class="w-full h-full flex items-center justify-center text-slate-300 text-xs">
                                        <i class="fas fa-image"></i>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-slate-700 truncate">{{ item.product?.title }}</p>
                                    <p class="text-xs text-slate-400">
                                        {{ formatMoney(item.final_price) }} × {{ item.qty }}
                                    </p>
                                </div>
                                <p class="text-sm font-medium text-slate-700">{{ formatMoney(item.final_price * item.qty) }}</p>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 my-4"></div>
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-slate-800">Tổng cộng</span>
                            <span class="text-xl font-bold text-indigo-600">{{ formatMoney(cart.subtotal) }}</span>
                        </div>

                        <button
                            type="submit"
                            class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 disabled:opacity-60"
                            :disabled="form.processing"
                        >
                            <i :class="form.payment_method === 'vnpay' ? 'fas fa-credit-card' : 'fas fa-check'"></i>
                            {{ form.payment_method === "vnpay" ? "Thanh toán qua VNPay" : "Đặt hàng" }}
                        </button>

                        <Link
                            :href="route('cart.index')"
                            class="mt-3 block text-center text-sm font-medium text-indigo-600 hover:text-indigo-700"
                        >
                            <i class="fas fa-arrow-left mr-1"></i> Quay lại giỏ hàng
                        </Link>
                    </div>
                </aside>
            </form>
        </div>
    </ShopLayout>
</template>
