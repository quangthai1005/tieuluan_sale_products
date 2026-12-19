<?php

namespace App\Services;

interface ReviewServiceInterface extends BaseServiceInterface
{
    /**
     * Tạo mới hoặc cập nhật đánh giá của người dùng cho sản phẩm.
     *
     * @param int $userId
     * @param array $data ['product_id', 'rating', 'comment']
     * @return mixed
     */
    public function createForUser(int $userId, array $data);
}
