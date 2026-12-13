<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\BrandServiceInterface;
use App\Services\CategoryServiceInterface;
use App\Services\ProductServiceInterface;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;
    protected $categoryService;
    protected $brandService;

    public function __construct(
        ProductServiceInterface $productService,
        CategoryServiceInterface $categoryService,
        BrandServiceInterface $brandService
    ) {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->brandService = $brandService;
    }

    public function index(Request $request)
    {
        try {
            $filters = $request->only(['search', 'category', 'brand', 'min_price', 'max_price', 'sort']);

            return InertiaResponseBuilder::Success('Products/Index', [
                'products' => $this->productService->filter($filters, 12),
                'categories' => $this->categoryService->get([['status', '=', true]]),
                'brands' => $this->brandService->get([['status', '=', true]]),
                'filters' => $filters,
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ProductController@index');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function show(string $slug)
    {
        try {
            return InertiaResponseBuilder::Success('Products/Show', [
                'product' => $this->productService->findBySlug($slug),
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ProductController@show');
            return InertiaResponseBuilder::Fail('Không tìm thấy sản phẩm');
        }
    }
}
