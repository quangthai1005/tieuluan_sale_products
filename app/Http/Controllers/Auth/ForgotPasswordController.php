<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Http\Utils\ResponseBuilder;
use App\Services\CustomerServiceInterface;
use App\Services\PasswordResetServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
    protected $passwordResetService;
    protected $customerService;

    public function __construct(
        PasswordResetServiceInterface $passwordResetService,
        CustomerServiceInterface $customerService
    ) {
        $this->passwordResetService = $passwordResetService;
        $this->customerService = $customerService;
    }

    public function show()
    {
        return InertiaResponseBuilder::Success('Auth/ForgotPassword');
    }

    public function sendCode(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|exists:customers,email',
            ], [
                'email.required' => 'Vui lòng nhập email.',
                'email.email' => 'Email không hợp lệ.',
                'email.exists' => 'Không tìm thấy tài khoản với email này.',
            ]);

            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first(), $validator->errors(), 422);
            }

            $this->passwordResetService->sendCode($validator->validated()['email']);

            return ResponseBuilder::Success(null, 'Mã đặt lại mật khẩu đã được gửi tới email của bạn.');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ForgotPasswordController@sendCode');
            return ResponseBuilder::Fail('Không thể gửi mã, vui lòng thử lại sau.', null, 500);
        }
    }

    public function reset(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|exists:customers,email',
                'code' => 'required|digits:6',
                'password' => 'required|string|min:6|confirmed',
            ], [
                'email.required' => 'Vui lòng nhập email.',
                'email.email' => 'Email không hợp lệ.',
                'email.exists' => 'Không tìm thấy tài khoản với email này.',
                'code.required' => 'Vui lòng nhập mã xác nhận.',
                'code.digits' => 'Mã xác nhận gồm 6 chữ số.',
                'password.required' => 'Vui lòng nhập mật khẩu mới.',
                'password.min' => 'Mật khẩu tối thiểu 6 ký tự.',
                'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            ]);

            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first(), $validator->errors(), 422);
            }

            $data = $validator->validated();

            if (!$this->passwordResetService->verifyCode($data['email'], $data['code'])) {
                return ResponseBuilder::Fail('Mã xác nhận không đúng hoặc đã hết hạn.');
            }

            $this->customerService->resetPassword($data['email'], $data['password']);
            $this->passwordResetService->clearCode($data['email']);

            return ResponseBuilder::Success(null, 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập lại.');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ForgotPasswordController@reset');
            return ResponseBuilder::Fail('Không thể đặt lại mật khẩu, vui lòng thử lại sau.', null, 500);
        }
    }
}
