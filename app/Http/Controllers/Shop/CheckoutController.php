<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\CartServiceInterface;
use App\Services\OrderServiceInterface;
use App\Services\ProvinceServiceInterface;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected $cartService;
    protected $orderService;
    protected $provinceService;

    public function __construct(
        CartServiceInterface $cartService,
        OrderServiceInterface $orderService,
        ProvinceServiceInterface $provinceService
    ) {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
        $this->provinceService = $provinceService;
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
        try {
            $data = $request->validate([
                'full_name' => 'required|string|max:255',
                'email' => 'nullable|email',
                'address' => 'required|string',
                'telephone' => 'required|string|max:20',
                'province_id' => 'nullable|exists:provinces,id',
                'district_id' => 'nullable|exists:districts,id',
                'ward_id' => 'nullable|exists:wards,id',
                'payment_method' => 'nullable|string',
                'note' => 'nullable|string',
            ], [
                'address.required' => 'Vui lòng nhập đầy đủ địa chỉ giao hàng',
            ]);

            $order = $this->orderService->createFromCart($request->user()->id, $data);

            return InertiaResponseBuilder::Success('Checkout/Success', [
                'order' => $order,
            ], 'Đặt hàng thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'CheckoutController@store');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }
}
