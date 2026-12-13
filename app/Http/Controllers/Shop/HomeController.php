<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\CategoryServiceInterface;
use App\Services\ProductServiceInterface;

class HomeController extends Controller
{
    protected $productService;
    protected $categoryService;

    public function __construct(ProductServiceInterface $productService, CategoryServiceInterface $categoryService)
    {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        try {
            return InertiaResponseBuilder::Success('Home', [
                'featured' => $this->productService->getFeatured(8)->items(),
                'newest' => $this->productService->getNewest(8)->items(),
                'categories' => $this->categoryService->get([['status', '=', true]], -1, [], ['sort' => 'asc']),
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'HomeController@index');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }
}
