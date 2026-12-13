<?php

return [

    /*
    |--------------------------------------------------------------------------
    | VNPay
    |--------------------------------------------------------------------------
    |
    | Thông tin cấu hình cổng thanh toán VNPay.
    | Mặc định trỏ tới cổng SANDBOX (thử nghiệm).
    | Đăng ký tài khoản test tại: https://sandbox.vnpayment.vn
    |
    */

    'tmn_code' => env('VNPAY_TMN_CODE', ''),

    'hash_secret' => env('VNPAY_HASH_SECRET', ''),

    // Cổng thanh toán (sandbox mặc định)
    'url' => env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),

    // URL VNPay redirect trình duyệt về sau khi thanh toán
    'return_url' => env('VNPAY_RETURN_URL', rtrim(env('APP_URL', 'http://localhost:8000'), '/') . '/payment/vnpay/return'),

    // URL VNPay gọi server-to-server để xác nhận (cần URL public, không dùng được với localhost)
    'ipn_url' => env('VNPAY_IPN_URL', rtrim(env('APP_URL', 'http://localhost:8000'), '/') . '/payment/vnpay/ipn'),

    'version' => env('VNPAY_VERSION', '2.1.0'),

    'command' => env('VNPAY_COMMAND', 'pay'),

    'curr_code' => env('VNPAY_CURR_CODE', 'VND'),

    'locale' => env('VNPAY_LOCALE', 'vn'),

    'order_type' => env('VNPAY_ORDER_TYPE', 'other'),

    // Múi giờ dùng cho vnp_CreateDate / vnp_ExpireDate
    'timezone' => env('VNPAY_TIMEZONE', 'Asia/Ho_Chi_Minh'),

];
