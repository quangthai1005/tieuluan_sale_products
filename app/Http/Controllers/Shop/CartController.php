<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Http\Utils\ResponseBuilder;
use App\Services\CartServiceInterface;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartServiceInterface $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(Request $request)
    {
        try {
            return InertiaResponseBuilder::Success('Cart/Index', $this->cartService->getTotals($request->user()->id));
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'CartController@index');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'product_id' => 'required|exists:products,id',
                'variant_id' => 'nullable|exists:variants,id',
                'qty' => 'nullable|integer|min:1',
            ]);

            $this->cartService->addItem($request->user()->id, $data);

            return ResponseBuilder::Success(
                ['count' => $this->cartService->countItems($request->user()->id)],
                'Đã thêm sản phẩm vào giỏ hàng'
            );
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'CartController@store');
            return ResponseBuilder::Fail($th->getMessage(), null, 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'qty' => 'required|integer|min:1',
            ]);

            $this->cartService->updateItem($id, $data['qty']);

            return ResponseBuilder::Success(null, 'Đã cập nhật giỏ hàng');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'CartController@update');
            return ResponseBuilder::Fail($th->getMessage(), null, 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->cartService->removeItem($id);

            return ResponseBuilder::Success(null, 'Đã xoá sản phẩm khỏi giỏ hàng');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'CartController@destroy');
            return ResponseBuilder::Fail($th->getMessage(), null, 500);
        }
    }
}
