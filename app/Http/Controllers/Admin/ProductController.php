<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\BrandServiceInterface;
use App\Services\CategoryServiceInterface;
use App\Services\ProductServiceInterface;
use App\Services\SubCategoryServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    protected $productService;
    protected $categoryService;
    protected $subCategoryService;
    protected $brandService;

    public function __construct(
        ProductServiceInterface $productService,
        CategoryServiceInterface $categoryService,
        SubCategoryServiceInterface $subCategoryService,
        BrandServiceInterface $brandService
    ) {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->subCategoryService = $subCategoryService;
        $this->brandService = $brandService;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->get('search');

            $products = $search
                ? $this->productService->search($search, 10, ['title', 'sku'])
                : $this->productService->get([], 10, ['category', 'brand'], ['id' => 'desc']);

            $products->getCollection()->load(['category', 'brand', 'images']);

            return InertiaResponseBuilder::Success('Admin/Products/Index', [
                'products' => $products,
                'search' => $search,
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ProductController@index');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function create()
    {
        return InertiaResponseBuilder::Success('Admin/Products/Form', $this->formData(null));
    }

    public function store(Request $request)
    {
        try {
            $data = $this->validateData($request);

            DB::beginTransaction();
            $product = $this->productService->create($data);
            $this->saveImages($product, $request);
            $this->saveVariants($product, $request);
            DB::commit();

            return InertiaResponseBuilder::Success(null, null, 'Thêm sản phẩm thành công', 200, 'success');
        } catch (\Throwable $th) {
            DB::rollBack();
            LogUtil::logError($th, 'ProductController@store');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $product = $this->productService->show($id)->load(['images', 'variants']);

            return InertiaResponseBuilder::Success('Admin/Products/Form', $this->formData($product));
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ProductController@edit');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $data = $this->validateData($request);

            DB::beginTransaction();
            $product = $this->productService->update($data, $id);
            $this->saveImages($product, $request);
            $this->saveVariants($product, $request);
            DB::commit();

            return InertiaResponseBuilder::Success(null, null, 'Cập nhật sản phẩm thành công', 200, 'success');
        } catch (\Throwable $th) {
            DB::rollBack();
            LogUtil::logError($th, 'ProductController@update');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->productService->delete($id);

            return InertiaResponseBuilder::Success(null, null, 'Xoá sản phẩm thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ProductController@destroy');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    private function formData($product)
    {
        return [
            'product' => $product,
            'categories' => $this->categoryService->get([], -1, [], ['sort' => 'asc']),
            'subCategories' => $this->subCategoryService->get([], -1, [], ['id' => 'desc']),
            'brands' => $this->brandService->get([], -1, [], ['id' => 'desc']),
        ];
    }

    private function validateData(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'description' => 'nullable|string',
            'original_price' => 'nullable|numeric|min:0',
            'product_type' => 'nullable|string',
            'sku' => 'nullable|string',
            'barcode' => 'nullable|string',
            'qty' => 'nullable|integer|min:0',
            'specifications' => 'nullable|string',
            'warranty_period' => 'nullable|string',
            'warranty_policy' => 'nullable|string',
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['original_price'] = $data['original_price'] ?? 0;
        $data['qty'] = $data['qty'] ?? 0;

        return $data;
    }

    private function saveImages($product, Request $request)
    {
        $images = $request->input('images', []);

        $product->images()->delete();

        foreach (array_values($images) as $index => $image) {
            if (empty($image)) {
                continue;
            }
            $product->images()->create([
                'image' => $image,
                'type' => 'gallery',
                'sort_order' => $index,
            ]);
        }
    }

    private function saveVariants($product, Request $request)
    {
        $variants = $request->input('variants', []);

        $product->variants()->delete();

        foreach (array_values($variants) as $variant) {
            if (empty($variant['variant_name'])) {
                continue;
            }
            $product->variants()->create([
                'variant_name' => $variant['variant_name'],
                'price' => $variant['price'] ?? 0,
                'original_price' => $variant['original_price'] ?? ($variant['price'] ?? 0),
                'discount_percentage' => $variant['discount_percentage'] ?? 0,
                'sku' => $variant['sku'] ?? null,
                'qty' => $variant['qty'] ?? 0,
            ]);
        }
    }
}
