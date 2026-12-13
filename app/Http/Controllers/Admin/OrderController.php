<?php

namespace App\Http\Controllers\Admin;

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
            $filters = [];
            if ($request->filled('status')) {
                $filters[] = ['status', '=', $request->get('status')];
            }

            return InertiaResponseBuilder::Success('Admin/Orders/Index', [
                'orders' => $this->orderService->get($filters, 10, ['user'], ['id' => 'desc']),
                'status' => $request->get('status'),
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'OrderController@index');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function show($id)
    {
        try {
            return InertiaResponseBuilder::Success('Admin/Orders/Show', [
                'order' => $this->orderService->findWithDetails($id),
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'OrderController@show');
            return InertiaResponseBuilder::Fail('Không tìm thấy đơn hàng');
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'status' => 'required|in:pending,confirmed,shipping,completed,cancelled',
            ]);

            $this->orderService->update(['status' => $data['status']], $id);

            return InertiaResponseBuilder::Success(null, null, 'Cập nhật trạng thái đơn hàng thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'OrderController@updateStatus');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }
}
