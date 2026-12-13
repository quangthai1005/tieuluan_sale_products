<?php

namespace App\Services\Contracts;

use App\Models\Order;
use Carbon\Carbon;
use App\Services\VnpayServiceInterface;

class VnpayService implements VnpayServiceInterface
{
    /**
     * Kiểm tra thông tin cấu hình VNPay đã đầy đủ chưa.
     */
    public function isConfigured(): bool
    {
        return !empty(config('vnpay.tmn_code')) && !empty(config('vnpay.hash_secret'));
    }

    /**
     * Tạo URL thanh toán VNPay cho đơn hàng.
     */
    public function createPaymentUrl(Order $order, ?string $ipAddress = null): string
    {
        if (!$this->isConfigured()) {
            throw new \Exception('Cổng thanh toán VNPay chưa được cấu hình (VNPAY_TMN_CODE, VNPAY_HASH_SECRET).');
        }

        $now = Carbon::now(config('vnpay.timezone', 'Asia/Ho_Chi_Minh'));

        $params = [
            'vnp_Version' => config('vnpay.version'),
            'vnp_Command' => config('vnpay.command'),
            'vnp_TmnCode' => config('vnpay.tmn_code'),
            'vnp_Locale' => config('vnpay.locale'),
            'vnp_CurrCode' => config('vnpay.curr_code'),
            'vnp_TxnRef' => $order->order_code,
            'vnp_OrderInfo' => 'Thanh toan don hang ' . $order->order_code,
            'vnp_OrderType' => config('vnpay.order_type'),
            // VNPay yêu cầu số tiền nhân 100 (đơn vị nhỏ nhất)
            'vnp_Amount' => (int) round($order->total_amount * 100),
            'vnp_ReturnUrl' => config('vnpay.return_url'),
            'vnp_IpAddr' => $ipAddress ?: request()->ip(),
            'vnp_CreateDate' => $now->format('YmdHis'),
            'vnp_ExpireDate' => $now->copy()->addMinutes(15)->format('YmdHis'),
        ];

        ksort($params);

        $params['vnp_SecureHash'] = hash_hmac('sha512', $this->buildHashData($params), config('vnpay.hash_secret'));

        return config('vnpay.url') . '?' . http_build_query($params, '', '&');
    }

    /**
     * Kiểm tra chữ ký của dữ liệu VNPay gửi về.
     */
    public function verifySignature(array $params): bool
    {
        if (empty($params['vnp_SecureHash'])) {
            return false;
        }

        $secureHash = $params['vnp_SecureHash'];
        unset($params['vnp_SecureHash'], $params['vnp_SecureHashType']);

        ksort($params);

        $calculated = hash_hmac('sha512', $this->buildHashData($params), config('vnpay.hash_secret'));

        return hash_equals($calculated, $secureHash);
    }

    /**
     * Kiểm tra giao dịch thành công (mã phản hồi 00).
     */
    public function isSuccessResponse(array $params): bool
    {
        if (($params['vnp_ResponseCode'] ?? null) !== '00') {
            return false;
        }

        $transactionStatus = $params['vnp_TransactionStatus'] ?? null;

        return $transactionStatus === null || $transactionStatus === '00';
    }

    /**
     * Dựng chuỗi dữ liệu để băm theo đúng chuẩn VNPay.
     */
    protected function buildHashData(array $params): string
    {
        $data = [];

        foreach ($params as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $data[] = urlencode($key) . '=' . urlencode($value);
        }

        return implode('&', $data);
    }
}
