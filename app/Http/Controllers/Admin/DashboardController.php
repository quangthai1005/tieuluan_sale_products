<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\CategoryServiceInterface;
use App\Services\OrderServiceInterface;
use App\Services\ProductServiceInterface;
use App\Services\UserServiceInterface;

class DashboardController extends Controller
{
    protected $userService;
    protected $productService;
    protected $orderService;
    protected $categoryService;

    public function __construct(
        UserServiceInterface $userService,
        ProductServiceInterface $productService,
        OrderServiceInterface $orderService,
        CategoryServiceInterface $categoryService
    ) {
        $this->userService = $userService;
        $this->productService = $productService;
        $this->orderService = $orderService;
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        try {
            $orders = $this->orderService->get([], 5, ['customer', 'user'], ['id' => 'desc'])->items();

            return InertiaResponseBuilder::Success('Admin/Dashboard', [
                'stats' => [
                    'users' => $this->userService->all()->count(),
                    'products' => $this->productService->all()->count(),
                    'categories' => $this->categoryService->all()->count(),
                    'orders' => $this->orderService->all()->count(),
                    'revenue' => (float) $this->orderService->all()->sum('total_amount'),
                ],
                'recentOrders' => $orders,
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'DashboardController@index');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }
}
