<?php

namespace App\Services;

interface OrderServiceInterface extends BaseServiceInterface
{
    public function createFromCart(int $userId, array $data);

    public function getUserOrders(int $userId);

    public function findWithDetails(int $id);

    public function findByCode(string $orderCode);

    public function cancelByUser(int $id, int $userId, ?string $reason = null);

    /**
     * Đặt lại đơn hàng: thêm toàn bộ sản phẩm của đơn cũ vào giỏ hàng hiện tại.
     *
     * @param int $orderId
     * @param int $userId
     * @return array
     */
    public function reorder(int $orderId, int $userId);

    public function updatePaymentStatus(int $orderId, string $paymentStatus, ?string $transactionNo = null);

    /**
     * Cập nhật thông tin người nhận của đơn hàng (tên, số điện thoại, địa chỉ).
     *
     * @param int $orderId
     * @param array $data
     * @return \App\Models\Order
     */
    public function updateReceiverInfo(int $orderId, array $data);
}
