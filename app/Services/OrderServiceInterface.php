<?php

namespace App\Services;

interface OrderServiceInterface extends BaseServiceInterface
{
    public function createFromCart(int $userId, array $data);

    public function getUserOrders(int $userId);

    public function findWithDetails(int $id);
}
