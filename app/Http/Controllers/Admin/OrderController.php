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
                'orders' => $this->orderService->get($filters, 10, ['customer', 'user'], ['id' => 'desc']),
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

            // Gán nhân viên đang xử lý đơn (user_id) để truy vết.
            $this->orderService->update([
                'status' => $data['status'],
                'user_id' => $request->user()->id,
            ], $id);

            return InertiaResponseBuilder::Success(null, null, 'Cập nhật trạng thái đơn hàng thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'OrderController@updateStatus');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function updateInfo(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'billing_full_name' => 'required|string|max:255',
                'billing_telephone' => 'required|string|max:20',
                'billing_address' => 'required|string|max:255',
            ], [
                'billing_full_name.required' => 'Vui lòng nhập tên người nhận.',
                'billing_telephone.required' => 'Vui lòng nhập số điện thoại người nhận.',
                'billing_address.required' => 'Vui lòng nhập địa chỉ giao hàng.',
            ]);

            $this->orderService->updateReceiverInfo($id, $data);
            $this->orderService->update(['user_id' => $request->user()->id], $id);

            return InertiaResponseBuilder::Success(null, null, 'Cập nhật thông tin người nhận thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'OrderController@updateInfo');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }
}
