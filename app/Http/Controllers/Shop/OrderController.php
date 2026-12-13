<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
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

            if ($order->user_id !== $request->user()->id) {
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
}
