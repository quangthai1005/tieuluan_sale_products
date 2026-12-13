<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\CategoryServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryServiceInterface $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        return InertiaResponseBuilder::Success('Admin/Categories/Index', [
            'categories' => $this->categoryService->get([], -1, [], ['sort' => 'asc']),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255',
                'image' => 'nullable|string',
                'sort' => 'nullable|integer',
                'status' => 'nullable|boolean',
            ]);

            $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
            $data['status'] = $request->boolean('status', true);
            $data['sort'] = $data['sort'] ?? 0;

            $this->categoryService->create($data);

            return InertiaResponseBuilder::Success(null, null, 'Thêm danh mục thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'CategoryController@store');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255',
                'image' => 'nullable|string',
                'sort' => 'nullable|integer',
                'status' => 'nullable|boolean',
            ]);

            $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
            $data['status'] = $request->boolean('status');

            $this->categoryService->update($data, $id);

            return InertiaResponseBuilder::Success(null, null, 'Cập nhật danh mục thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'CategoryController@update');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->categoryService->delete($id);

            return InertiaResponseBuilder::Success(null, null, 'Xoá danh mục thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'CategoryController@destroy');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }
}
