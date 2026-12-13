<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\SubCategoryServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubCategoryController extends Controller
{
    protected $subCategoryService;

    public function __construct(SubCategoryServiceInterface $subCategoryService)
    {
        $this->subCategoryService = $subCategoryService;
    }

    public function index()
    {
        return InertiaResponseBuilder::Success('Admin/SubCategories/Index', [
            'subCategories' => $this->subCategoryService->get([], -1, [], ['id' => 'desc']),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255',
                'status' => 'nullable|boolean',
            ]);

            $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
            $data['status'] = $request->boolean('status', true);

            $this->subCategoryService->create($data);

            return InertiaResponseBuilder::Success(null, null, 'Thêm danh mục con thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'SubCategoryController@store');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255',
                'status' => 'nullable|boolean',
            ]);

            $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
            $data['status'] = $request->boolean('status');

            $this->subCategoryService->update($data, $id);

            return InertiaResponseBuilder::Success(null, null, 'Cập nhật danh mục con thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'SubCategoryController@update');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->subCategoryService->delete($id);

            return InertiaResponseBuilder::Success(null, null, 'Xoá danh mục con thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'SubCategoryController@destroy');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }
}
