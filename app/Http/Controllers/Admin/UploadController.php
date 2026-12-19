<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Utils\LogUtil;
use App\Http\Utils\ResponseBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    /**
     * Nhận ảnh tải lên từ máy tính và trả về đường dẫn (dùng chung cho sản phẩm, danh mục...).
     */
    public function image(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'folder' => 'nullable|in:products,categories,sub-categories,brands',
        ], [
            'file.required' => 'Vui lòng chọn ảnh',
            'file.image' => 'Tệp tải lên không phải là ảnh',
            'file.mimes' => 'Ảnh phải có định dạng jpg, jpeg, png, gif hoặc webp',
            'file.max' => 'Ảnh không được vượt quá 5MB',
            'file.uploaded' => 'Tải ảnh thất bại. Ảnh có thể vượt quá dung lượng máy chủ cho phép (tối đa 5MB).',
        ]);

        try {
            $folder = $request->input('folder', 'products');
            $file = $request->file('file');

            $filename = Str::random(20) . '.' . strtolower($file->getClientOriginalExtension());
            $destination = public_path('images/' . $folder);

            File::ensureDirectoryExists($destination);
            $file->move($destination, $filename);

            return ResponseBuilder::Success([
                'path' => '/images/' . $folder . '/' . $filename,
            ], 'Tải ảnh thành công');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'UploadController@image');
            return ResponseBuilder::Fail($th->getMessage());
        }
    }
}
