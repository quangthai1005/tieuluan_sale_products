<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\LogUtil;
use App\Services\OrderServiceInterface;
use App\Services\VnpayServiceInterface;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $orderService;
    protected $vnpayService;

    public function __construct(
        OrderServiceInterface $orderService,
        VnpayServiceInterface $vnpayService
    ) {
        $this->orderService = $orderService;
        $this->vnpayService = $vnpayService;
    }

    /**
     * VNPay chuyển hướng trình duyệt về đây sau khi người dùng thanh toán.
     */
    public function vnpayReturn(Request $request)
    {
        try {
            $params = $request->all();

            if (!$this->vnpayService->verifySignature($params)) {
                return redirect()->route('orders.index')->with('error', 'Chữ ký thanh toán VNPay không hợp lệ.');
            }

            $order = $this->orderService->findByCode($params['vnp_TxnRef'] ?? '');

            if (!$order) {
                return redirect()->route('orders.index')->with('error', 'Không tìm thấy đơn hàng tương ứng.');
            }

            if (!$this->vnpayService->isSuccessResponse($params)) {
                $this->orderService->updatePaymentStatus($order->id, 'failed', $params['vnp_TransactionNo'] ?? null);

                return redirect()->route('orders.show', $order->id)
                    ->with('error', 'Thanh toán VNPay không thành công hoặc đã bị hủy.');
            }

            if ($order->payment_status === 'paid') {
                return redirect()->route('orders.show', $order->id)
                    ->with('info', 'Đơn hàng này đã được thanh toán trước đó.');
            }

            $this->orderService->updatePaymentStatus($order->id, 'paid', $params['vnp_TransactionNo'] ?? null);

            return redirect()->route('orders.show', $order->id)->with('success', 'Thanh toán VNPay thành công!');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'PaymentController@vnpayReturn');

            return redirect()->route('orders.index')->with('error', 'Có lỗi xảy ra khi xử lý kết quả thanh toán.');
        }
    }

    /**
     * VNPay gọi server-to-server (IPN) để xác nhận kết quả giao dịch.
     */
    public function vnpayIpn(Request $request)
    {
        try {
            $params = $request->all();

            if (!$this->vnpayService->verifySignature($params)) {
                return response()->json(['RspCode' => '97', 'Message' => 'Invalid signature']);
            }

            $order = $this->orderService->findByCode($params['vnp_TxnRef'] ?? '');

            if (!$order) {
                return response()->json(['RspCode' => '01', 'Message' => 'Order not found']);
            }

            $expectedAmount = (int) round($order->total_amount * 100);

            if ((int) ($params['vnp_Amount'] ?? 0) !== $expectedAmount) {
                return response()->json(['RspCode' => '04', 'Message' => 'Invalid amount']);
            }

            if ($order->payment_status === 'paid') {
                return response()->json(['RspCode' => '02', 'Message' => 'Order already confirmed']);
            }

            if ($this->vnpayService->isSuccessResponse($params)) {
                $this->orderService->updatePaymentStatus($order->id, 'paid', $params['vnp_TransactionNo'] ?? null);
            } else {
                $this->orderService->updatePaymentStatus($order->id, 'failed', $params['vnp_TransactionNo'] ?? null);
            }

            return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success']);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'PaymentController@vnpayIpn');

            return response()->json(['RspCode' => '99', 'Message' => 'Unknown error']);
        }
    }
}
