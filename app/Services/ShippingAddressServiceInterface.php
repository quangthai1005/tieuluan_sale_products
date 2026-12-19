<?php

namespace App\Services;

use App\Models\ShippingAddress;

interface ShippingAddressServiceInterface extends BaseServiceInterface
{
    /**
     * Lấy danh sách địa chỉ giao hàng của khách hàng (địa chỉ mặc định lên đầu).
     *
     * @param int $customerId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByCustomer(int $customerId);

    /**
     * Lấy 1 địa chỉ thuộc sở hữu của khách hàng.
     * Trả về null nếu địa chỉ không tồn tại hoặc không thuộc khách hàng.
     *
     * @param int $customerId
     * @param int $addressId
     * @return ShippingAddress|null
     */
    public function findForCustomer(int $customerId, int $addressId): ?ShippingAddress;

    /**
     * Thêm địa chỉ mới cho khách hàng.
     * Địa chỉ đầu tiên của khách sẽ tự động được đặt làm mặc định.
     *
     * @param int $customerId
     * @param array $data
     * @return ShippingAddress
     */
    public function storeForCustomer(int $customerId, array $data): ShippingAddress;
}
