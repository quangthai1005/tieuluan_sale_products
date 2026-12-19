<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Http\Utils\ResponseBuilder;
use App\Services\CustomerServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    protected $customerService;

    public function __construct(CustomerServiceInterface $customerService)
    {
        $this->customerService = $customerService;
    }

    public function index(Request $request)
    {
        try {
            $user = $request->user();

            return InertiaResponseBuilder::Success('Profile/Index', [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'address' => $user->address,
                ],
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ProfileController@index');
            return InertiaResponseBuilder::Fail('Không thể tải thông tin cá nhân');
        }
    }

    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
            ], [
                'phone.max' => 'Số điện thoại tối đa 20 ký tự.',
                'address.max' => 'Địa chỉ tối đa 255 ký tự.',
            ]);

            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first(), $validator->errors(), 422);
            }

            $this->customerService->updateProfile($request->user()->id, $validator->validated());

            return ResponseBuilder::Success(null, 'Cập nhật thông tin cá nhân thành công.');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ProfileController@update');
            return ResponseBuilder::Fail('Không thể cập nhật thông tin, vui lòng thử lại sau.', null, 500);
        }
    }
}
