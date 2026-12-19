<?php

namespace App\Services;

interface FavoriteProductServiceInterface extends BaseServiceInterface
{
    /**
     * Danh sách sản phẩm yêu thích của người dùng (kèm ảnh, thương hiệu, danh mục).
     *
     * @param int $userId
     * @return mixed
     */
    public function getByUser(int $userId);

    /**
     * Danh sách id sản phẩm đã yêu thích (dùng để đánh dấu trạng thái tim).
     *
     * @param int $userId
     * @return array
     */
    public function productIds(int $userId): array;

    /**
     * Đếm số sản phẩm yêu thích.
     *
     * @param int $userId
     * @return int
     */
    public function countItems(int $userId): int;

    /**
     * Kiểm tra người dùng đã yêu thích sản phẩm hay chưa.
     *
     * @param int $userId
     * @param int $productId
     * @return bool
     */
    public function isFavorited(int $userId, int $productId): bool;

    /**
     * Bật/tắt yêu thích. Trả về true nếu vừa thêm, false nếu vừa bỏ.
     *
     * @param int $userId
     * @param int $productId
     * @param int|null $variantId
     * @return bool
     */
    public function toggle(int $userId, int $productId, ?int $variantId = null): bool;

    /**
     * Bỏ yêu thích theo id bản ghi.
     *
     * @param int $userId
     * @param int $favoriteId
     * @return bool
     */
    public function removeItem(int $userId, int $favoriteId): bool;
}
