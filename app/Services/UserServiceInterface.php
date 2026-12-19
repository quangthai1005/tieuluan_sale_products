<?php

namespace App\Services;

interface UserServiceInterface extends BaseServiceInterface
{
    /**
     * Cập nhật thông tin cá nhân (số điện thoại, địa chỉ).
     *
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updateProfile(int $userId, array $data): bool;

    /**
     * Đổi mật khẩu khi người dùng đã đăng nhập (kiểm tra mật khẩu hiện tại).
     *
     * @param int $userId
     * @param string $currentPassword
     * @param string $newPassword
     * @return bool
     */
    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool;

    /**
     * Đặt lại mật khẩu theo email (dùng cho chức năng quên mật khẩu).
     *
     * @param string $email
     * @param string $newPassword
     * @return bool
     */
    public function resetPassword(string $email, string $newPassword): bool;
}
