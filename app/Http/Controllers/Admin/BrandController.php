<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Services\BrandServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    protected $brandService;

    public function __construct(BrandServiceInterface $brandService)
    {
        $this->brandService = $brandService;
    }

    public function index()
    {
        return InertiaResponseBuilder::Success('Admin/Brands/Index', [
            'brands' => $this->brandService->get([], -1, [], ['id' => 'desc']),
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

            $this->brandService->create($data);

            return InertiaResponseBuilder::Success(null, null, 'Thêm thương hiệu thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'BrandController@store');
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

            $this->brandService->update($data, $id);

            return InertiaResponseBuilder::Success(null, null, 'Cập nhật thương hiệu thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'BrandController@update');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->brandService->delete($id);

            return InertiaResponseBuilder::Success(null, null, 'Xoá thương hiệu thành công', 200, 'success');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'BrandController@destroy');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }
}
