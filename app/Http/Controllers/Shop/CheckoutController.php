<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\CartServiceInterface;
use App\Services\OrderServiceInterface;
use App\Services\ProvinceServiceInterface;
use App\Services\VnpayServiceInterface;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected $cartService;
    protected $orderService;
    protected $provinceService;
    protected $vnpayService;

    public function __construct(
        CartServiceInterface $cartService,
        OrderServiceInterface $orderService,
        ProvinceServiceInterface $provinceService,
        VnpayServiceInterface $vnpayService
    ) {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
        $this->provinceService = $provinceService;
        $this->vnpayService = $vnpayService;
    }

    public function index(Request $request)
    {
        try {
            return InertiaResponseBuilder::Success('Checkout/Index', [
                'cart' => $this->cartService->getTotals($request->user()->id),
                'provinces' => $this->provinceService->get([['is_active', '=', true]]),
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'CheckoutController@index');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function store(Request $request)
    {
        // Validate tách khỏi try/catch để ValidationException được xử lý theo chuẩn Inertia:
        // trả về lỗi theo từng trường (form.errors) thay vì bị biến thành toast chung chung.
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'address' => 'required|string',
            'telephone' => 'required|string|max:20',
            'province_id' => 'nullable|exists:provinces,id',
            'district_id' => 'nullable|exists:districts,id',
            'ward_id' => 'nullable|exists:wards,id',
            'payment_method' => 'nullable|in:cod,vnpay',
            'note' => 'nullable|string',
        ], [
            'address.required' => 'Vui lòng nhập đầy đủ địa chỉ giao hàng',
        ]);

        $paymentMethod = $data['payment_method'] ?? 'cod';

        try {
            if ($paymentMethod === 'vnpay' && !$this->vnpayService->isConfigured()) {
                return InertiaResponseBuilder::Fail('Cổng thanh toán VNPay chưa được cấu hình. Vui lòng liên hệ quản trị viên.');
            }

            $order = $this->orderService->createFromCart($request->user()->id, $data);

            // Chuyển khoản: chuyển hướng người dùng sang cổng thanh toán VNPay
            if ($paymentMethod === 'vnpay') {
                return InertiaResponseBuilder::SuccessLocation($this->vnpayService->createPaymentUrl($order, $request->ip()));
            }

            return InertiaResponseBuilder::Success('Checkout/Success', [
                'order' => $order,
            ], 'Đặt hàng thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'CheckoutController@store');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }
}
