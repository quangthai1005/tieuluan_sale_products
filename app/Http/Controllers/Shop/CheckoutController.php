<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\CartServiceInterface;
use App\Services\OrderServiceInterface;
use App\Services\ProvinceServiceInterface;
use App\Services\ShippingAddressServiceInterface;
use App\Services\VnpayServiceInterface;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected $cartService;
    protected $orderService;
    protected $provinceService;
    protected $vnpayService;
    protected $shippingAddressService;

    public function __construct(
        CartServiceInterface $cartService,
        OrderServiceInterface $orderService,
        ProvinceServiceInterface $provinceService,
        VnpayServiceInterface $vnpayService,
        ShippingAddressServiceInterface $shippingAddressService
    ) {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
        $this->provinceService = $provinceService;
        $this->vnpayService = $vnpayService;
        $this->shippingAddressService = $shippingAddressService;
    }

    public function index(Request $request)
    {
        try {
            return InertiaResponseBuilder::Success('Checkout/Index', [
                'cart' => $this->cartService->getTotals($request->user()->id),
                'provinces' => $this->provinceService->get([['is_active', '=', true]]),
                'addresses' => $this->shippingAddressService->getByCustomer($request->user()->id),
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
        // - Nếu chọn địa chỉ đã lưu (address_id) thì không cần nhập lại thông tin người nhận.
        // - Nếu nhập địa chỉ mới thì bắt buộc có tên, số điện thoại, địa chỉ.
        $data = $request->validate([
            'address_id' => 'nullable|integer',
            'full_name' => 'nullable|string|max:255|required_without:address_id',
            'email' => 'nullable|email',
            'address' => 'nullable|string|required_without:address_id',
            'telephone' => 'nullable|string|max:20|required_without:address_id',
            'province_id' => 'nullable|exists:provinces,id',
            'district_id' => 'nullable|exists:districts,id',
            'ward_id' => 'nullable|exists:wards,id',
            'payment_method' => 'nullable|in:cod,vnpay',
            'note' => 'nullable|string',
            'save_address' => 'nullable|boolean',
        ], [
            'full_name.required_without' => 'Vui lòng nhập tên người nhận',
            'telephone.required_without' => 'Vui lòng nhập số điện thoại',
            'address.required_without' => 'Vui lòng nhập đầy đủ địa chỉ giao hàng',
        ]);

        $paymentMethod = $data['payment_method'] ?? 'cod';
        $customerId = $request->user()->id;

        try {
            if ($paymentMethod === 'vnpay' && !$this->vnpayService->isConfigured()) {
                return InertiaResponseBuilder::Fail('Cổng thanh toán VNPay chưa được cấu hình. Vui lòng liên hệ quản trị viên.');
            }

            // Địa chỉ đã lưu được chọn (nếu có)
            $address = null;
            if (!empty($data['address_id'])) {
                $address = $this->shippingAddressService->findForCustomer($customerId, (int) $data['address_id']);
                if (!$address) {
                    return InertiaResponseBuilder::Fail('Địa chỉ giao hàng không hợp lệ.');
                }
            }

            $orderData = [
                'full_name' => $address->full_name ?? $data['full_name'],
                'email' => $address->email ?? ($data['email'] ?? null),
                'address' => $address->address ?? $data['address'],
                'telephone' => $address->telephone ?? $data['telephone'],
                'province_id' => $address->province_id ?? ($data['province_id'] ?? null),
                'district_id' => $address->district_id ?? ($data['district_id'] ?? null),
                'ward_id' => $address->ward_id ?? ($data['ward_id'] ?? null),
                'shipping_address_id' => $address->id ?? null,
                'payment_method' => $paymentMethod,
                'note' => $data['note'] ?? null,
            ];

            // Nhập địa chỉ mới và chọn lưu lại -> thêm vào sổ địa chỉ của khách
            if (!$address && !empty($data['save_address'])) {
                $saved = $this->shippingAddressService->storeForCustomer($customerId, [
                    'full_name' => $data['full_name'],
                    'email' => $data['email'] ?? null,
                    'address' => $data['address'],
                    'telephone' => $data['telephone'],
                    'province_id' => $data['province_id'] ?? null,
                    'district_id' => $data['district_id'] ?? null,
                    'ward_id' => $data['ward_id'] ?? null,
                ]);
                $orderData['shipping_address_id'] = $saved->id;
            }

            $order = $this->orderService->createFromCart($customerId, $orderData);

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
