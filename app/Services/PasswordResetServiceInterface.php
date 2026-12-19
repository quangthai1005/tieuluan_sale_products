<?php

namespace App\Services;

interface PasswordResetServiceInterface extends BaseServiceInterface
{
    /**
     * Sinh mã xác nhận, lưu lại và gửi tới email người dùng.
     *
     * @param string $email
     * @return void
     */
    public function sendCode(string $email): void;

    /**
     * Kiểm tra mã xác nhận còn hiệu lực hay không.
     *
     * @param string $email
     * @param string $code
     * @return bool
     */
    public function verifyCode(string $email, string $code): bool;

    /**
     * Xoá mã xác nhận sau khi đặt lại mật khẩu thành công.
     *
     * @param string $email
     * @return void
     */
    public function clearCode(string $email): void;
}
