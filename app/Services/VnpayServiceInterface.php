<?php

namespace App\Services;

use App\Models\Order;

interface VnpayServiceInterface
{
    /**
     * Kiểm tra đã cấu hình thông tin VNPay (TmnCode, HashSecret) chưa.
     */
    public function isConfigured(): bool;

    /**
     * Tạo URL chuyển hướng người dùng sang cổng thanh toán VNPay.
     */
    public function createPaymentUrl(Order $order, ?string $ipAddress = null): string;

    /**
     * Kiểm tra chữ ký (checksum) của dữ liệu VNPay gửi về.
     */
    public function verifySignature(array $params): bool;

    /**
     * Kiểm tra giao dịch VNPay có thành công hay không.
     */
    public function isSuccessResponse(array $params): bool;
}
