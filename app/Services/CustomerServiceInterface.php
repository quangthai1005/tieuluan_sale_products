<?php

namespace App\Services;

interface CustomerServiceInterface extends BaseServiceInterface
{
    /**
     * Cập nhật thông tin cá nhân (số điện thoại, địa chỉ).
     *
     * @param int $customerId
     * @param array $data
     * @return bool
     */
    public function updateProfile(int $customerId, array $data): bool;

    /**
     * Đổi mật khẩu khi khách hàng đã đăng nhập (kiểm tra mật khẩu hiện tại).
     *
     * @param int $customerId
     * @param string $currentPassword
     * @param string $newPassword
     * @return bool
     */
    public function changePassword(int $customerId, string $currentPassword, string $newPassword): bool;

    /**
     * Đặt lại mật khẩu theo email (dùng cho chức năng quên mật khẩu).
     *
     * @param string $email
     * @param string $newPassword
     * @return bool
     */
    public function resetPassword(string $email, string $newPassword): bool;
}
