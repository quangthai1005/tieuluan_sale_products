import { ref } from "vue";
import { router } from "@inertiajs/vue3";
import axios from "axios";

// Đặt lại đơn hàng đã huỷ: thêm lại sản phẩm vào giỏ rồi chuyển tới giỏ hàng.
export function useReorderOrder() {
    const reorderingId = ref(null);

    const reorderOrder = async (order) => {
        if (!order || order.status !== "cancelled") return;

        const confirm = await window.Swal.fire({
            title: "Đặt lại đơn hàng?",
            html: `Thêm các sản phẩm của đơn <b>#${order.order_code}</b> vào giỏ hàng?`,
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Đặt lại",
            cancelButtonText: "Đóng",
            confirmButtonColor: "#4f46e5",
        });
        if (!confirm.isConfirmed) return;

        reorderingId.value = order.id;
        try {
            const res = await axios.post(route("orders.reorder", order.id));
            if (res.data?.status === 1) {
                window.Toast.fire({
                    icon: "success",
                    text: res.data?.message || "Đã thêm sản phẩm vào giỏ hàng",
                });
                router.visit(route("cart.index"));
            } else {
                window.Toast.fire({
                    icon: "error",
                    text: res.data?.message || "Không thể đặt lại đơn hàng.",
                });
            }
        } catch (e) {
            window.Toast.fire({
                icon: "error",
                text: e?.response?.data?.message || "Không thể đặt lại đơn hàng.",
            });
        } finally {
            reorderingId.value = null;
        }
    };

    return { reorderOrder, reorderingId };
}
