<?php

namespace App\Services\Contracts;

use App\Models\FavoriteProduct;
use App\Repositories\FavoriteProductRepositoryInterface;
use App\Services\FavoriteProductServiceInterface;

class FavoriteProductService extends BaseService implements FavoriteProductServiceInterface
{
    protected $repository;

    public function __construct(FavoriteProductRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getByUser(int $userId)
    {
        return FavoriteProduct::with(['product.images', 'product.brand', 'product.category'])
            ->where('customer_id', $userId)
            ->latest()
            ->get();
    }

    public function productIds(int $userId): array
    {
        return FavoriteProduct::where('customer_id', $userId)->pluck('product_id')->all();
    }

    public function countItems(int $userId): int
    {
        return (int) FavoriteProduct::where('customer_id', $userId)->count();
    }

    public function isFavorited(int $userId, int $productId): bool
    {
        return FavoriteProduct::where('customer_id', $userId)
            ->where('product_id', $productId)
            ->exists();
    }

    public function toggle(int $userId, int $productId, ?int $variantId = null): bool
    {
        $existing = FavoriteProduct::where('customer_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->delete();

            return false;
        }

        FavoriteProduct::create([
            'customer_id' => $userId,
            'product_id' => $productId,
            'variant_id' => $variantId,
        ]);

        return true;
    }

    public function removeItem(int $userId, int $favoriteId): bool
    {
        return (bool) FavoriteProduct::where('customer_id', $userId)
            ->where('id', $favoriteId)
            ->delete();
    }
}
