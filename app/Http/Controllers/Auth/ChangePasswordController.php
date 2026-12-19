<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Http\Utils\ResponseBuilder;
use App\Services\CustomerServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChangePasswordController extends Controller
{
    protected $customerService;

    public function __construct(CustomerServiceInterface $customerService)
    {
        $this->customerService = $customerService;
    }

    public function show()
    {
        return InertiaResponseBuilder::Success('Auth/ChangePassword');
    }

    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'current_password' => 'required',
                'password' => 'required|string|min:6|confirmed',
            ], [
                'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
                'password.required' => 'Vui lòng nhập mật khẩu mới.',
                'password.min' => 'Mật khẩu mới tối thiểu 6 ký tự.',
                'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            ]);

            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first(), $validator->errors(), 422);
            }

            $data = $validator->validated();

            $changed = $this->customerService->changePassword(
                $request->user()->id,
                $data['current_password'],
                $data['password']
            );

            if (!$changed) {
                return ResponseBuilder::Fail('Mật khẩu hiện tại không đúng.');
            }

            return ResponseBuilder::Success(null, 'Đổi mật khẩu thành công.');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ChangePasswordController@update');
            return ResponseBuilder::Fail('Không thể đổi mật khẩu, vui lòng thử lại sau.', null, 500);
        }
    }
}
