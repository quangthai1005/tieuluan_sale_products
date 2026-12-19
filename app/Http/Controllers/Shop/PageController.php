<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Http\Utils\ResponseBuilder;
use App\Services\ContactServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    protected $contactService;

    public function __construct(ContactServiceInterface $contactService)
    {
        $this->contactService = $contactService;
    }

    /*
    | Trang "Chính sách của shop" (giao diện tĩnh)
    */
    public function policy()
    {
        try {
            return InertiaResponseBuilder::Success('Policy');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'PageController@policy');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    /*
    | Trang "Liên hệ" (giao diện tĩnh)
    */
    public function contact()
    {
        try {
            return InertiaResponseBuilder::Success('Contact');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'PageController@contact');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    /*
    | Nhận nội dung liên hệ của khách hàng và gửi tới email hỗ trợ của shop.
    */
    public function sendContact(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:100',
                'email' => 'required|email|max:255',
                'phone' => 'nullable|string|max:20',
                'message' => 'required|string|min:10|max:2000',
            ], [
                'name.required' => 'Vui lòng nhập họ tên.',
                'name.max' => 'Họ tên tối đa 100 ký tự.',
                'email.required' => 'Vui lòng nhập email.',
                'email.email' => 'Email không hợp lệ.',
                'phone.max' => 'Số điện thoại tối đa 20 ký tự.',
                'message.required' => 'Vui lòng nhập nội dung cần hỗ trợ.',
                'message.min' => 'Nội dung cần hỗ trợ tối thiểu 10 ký tự.',
                'message.max' => 'Nội dung cần hỗ trợ tối đa 2000 ký tự.',
            ]);

            if ($validator->fails()) {
                return ResponseBuilder::Fail($validator->errors()->first(), $validator->errors(), 422);
            }

            $this->contactService->send($validator->validated());

            return ResponseBuilder::Success(null, 'Cảm ơn bạn! Chúng tôi đã nhận được nội dung và sẽ phản hồi sớm nhất.');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'PageController@sendContact');
            return ResponseBuilder::Fail('Không thể gửi liên hệ, vui lòng thử lại sau.', null, 500);
        }
    }
}
