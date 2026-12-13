<?php

namespace App\Services;

interface CartServiceInterface extends BaseServiceInterface
{
    public function getOrCreate(int $userId);

    public function getDetails(int $userId);

    public function addItem(int $userId, array $data);

    public function updateItem(int $cartDetailId, int $qty);

    public function removeItem(int $cartDetailId);

    public function clear(int $userId);

    public function countItems(int $userId);

    public function getTotals(int $userId);
}
