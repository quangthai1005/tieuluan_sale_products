import { ref } from "vue";
import { router } from "@inertiajs/vue3";
import axios from "axios";

const CANCEL_REASONS = [
    "Tôi đổi ý, không muốn mua nữa",
    "Đặt nhầm sản phẩm / số lượng",
    "Muốn thay đổi địa chỉ hoặc thông tin giao hàng",
    "Tìm được sản phẩm khác với giá tốt hơn",
    "Khác",
];

const readValue = (id) => {
    const el = document.getElementById(id);
    return el ? el.value.trim() : "";
};

// Hỏi lý do huỷ đơn: chọn từ danh sách có sẵn hoặc tự nhập.
export function askCancelReason() {
    const options = CANCEL_REASONS.map((r) => `<option value="${r}">${r}</option>`).join("");

    return window.Swal.fire({
        title: "Lý do huỷ đơn hàng",
        html: `
            <select id="swal-cancel-reason" class="swal2-select" style="display:flex;width:100%;margin:0 0 12px;">
                ${options}
            </select>
            <textarea id="swal-cancel-reason-other" class="swal2-textarea" placeholder="Nhập lý do khác..." style="display:none;margin:0;"></textarea>
        `,
        showCancelButton: true,
        confirmButtonText: "Tiếp tục",
        cancelButtonText: "Đóng",
        confirmButtonColor: "#4f46e5",
        focusConfirm: false,
        didOpen: () => {
            const select = document.getElementById("swal-cancel-reason");
            const other = document.getElementById("swal-cancel-reason-other");
            select.addEventListener("change", () => {
                other.style.display = select.value === "Khác" ? "block" : "none";
                if (select.value === "Khác") other.focus();
            });
        },
        preConfirm: () => {
            const reason = readValue("swal-cancel-reason");
            if (!reason) {
                window.Swal.showValidationMessage("Vui lòng chọn lý do huỷ đơn hàng.");
                return false;
            }
            if (reason === "Khác") {
                const other = readValue("swal-cancel-reason-other");
                if (!other) {
                    window.Swal.showValidationMessage("Vui lòng nhập lý do huỷ đơn hàng.");
                    return false;
                }
                return other;
            }
            return reason;
        },
    }).then((res) => (res.isConfirmed ? res.value : null));
}

export function useCancelOrder() {
    const cancellingId = ref(null);

    const cancelOrder = async (order) => {
        if (!order || order.status !== "pending") return;

        const reason = await askCancelReason();
        if (!reason) return;

        const confirm = await window.Swal.fire({
            title: "Xác nhận huỷ đơn hàng?",
            html: `Bạn có chắc muốn huỷ đơn hàng <b>#${order.order_code}</b>?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Huỷ đơn",
            cancelButtonText: "Đóng",
            confirmButtonColor: "#e11d48",
        });
        if (!confirm.isConfirmed) return;

        cancellingId.value = order.id;
        try {
            const res = await axios.put(route("orders.cancel", order.id), { reason });
            if (res.data?.status === 1) {
                window.Toast.fire({
                    icon: "success",
                    text: res.data.message || "Huỷ đơn hàng thành công",
                });
                router.reload();
            } else {
                window.Toast.fire({
                    icon: "error",
                    text: res.data?.message || "Không thể huỷ đơn hàng.",
                });
            }
        } catch (e) {
            window.Toast.fire({
                icon: "error",
                text: e?.response?.data?.message || "Không thể huỷ đơn hàng.",
            });
        } finally {
            cancellingId.value = null;
        }
    };

    return { cancelOrder, cancellingId };
}
