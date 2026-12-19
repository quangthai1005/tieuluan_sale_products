<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Http\Utils\ResponseBuilder;
use App\Services\OrderServiceInterface;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderServiceInterface $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request)
    {
        try {
            return InertiaResponseBuilder::Success('Orders/Index', [
                'orders' => $this->orderService->getUserOrders($request->user()->id),
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'OrderController@index');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        try {
            $order = $this->orderService->findWithDetails($id);

            if ($order->customer_id !== $request->user()->id) {
                abort(403);
            }

            return InertiaResponseBuilder::Success('Orders/Show', [
                'order' => $order,
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'OrderController@show');
            return InertiaResponseBuilder::Fail('Không tìm thấy đơn hàng');
        }
    }

    public function cancel(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'reason' => 'required|string|max:255',
            ], [
                'reason.required' => 'Vui lòng nhập lý do huỷ đơn hàng.',
                'reason.max' => 'Lý do huỷ đơn không được vượt quá 255 ký tự.',
            ]);

            $this->orderService->cancelByUser((int) $id, $request->user()->id, $data['reason']);

            return ResponseBuilder::Success(null, 'Huỷ đơn hàng thành công');
        } catch (\Illuminate\Validation\ValidationException $th) {
            return ResponseBuilder::Fail(collect($th->errors())->flatten()->first());
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'OrderController@cancel');
            return ResponseBuilder::Fail($th->getMessage());
        }
    }

    public function reorder(Request $request, $id)
    {
        try {
            $result = $this->orderService->reorder((int) $id, $request->user()->id);

            return ResponseBuilder::Success($result, 'Đã thêm sản phẩm vào giỏ hàng');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'OrderController@reorder');
            return ResponseBuilder::Fail($th->getMessage());
        }
    }
}
