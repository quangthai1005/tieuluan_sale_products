<?php

namespace App\Services\Contracts;

use App\Repositories\ProductRepositoryInterface;
use App\Services\ProductServiceInterface;

class ProductService extends BaseService implements ProductServiceInterface
{
    protected $repository;

    public function __construct(ProductRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getFeatured(int $limit = 8)
    {
        return $this->repository
            ->where([['is_featured', '=', true]])
            ->with(['images', 'brand', 'category'])
            ->orderBy('id', 'desc')
            ->paginate($limit);
    }

    public function getNewest(int $limit = 8)
    {
        return $this->repository
            ->with(['images', 'brand', 'category'])
            ->orderBy('id', 'desc')
            ->paginate($limit);
    }

    public function filter(array $filters = [], int $limit = 12)
    {
        $query = $this->repository->getBuilder()->newQuery()->with(['images', 'brand', 'category']);

        if (!empty($filters['search'])) {
            $keyword = $filters['search'];
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('sku', 'like', "%{$keyword}%");
            });
        }

        if (!empty($filters['category'])) {
            $query->whereHas('category', function ($q) use ($filters) {
                $q->where('slug', $filters['category']);
            });
        }

        if (!empty($filters['brand'])) {
            $query->whereHas('brand', function ($q) use ($filters) {
                $q->where('slug', $filters['brand']);
            });
        }

        if (!empty($filters['min_price'])) {
            $query->where('original_price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('original_price', '<=', $filters['max_price']);
        }

        switch ($filters['sort'] ?? 'newest') {
            case 'price_asc':
                $query->orderBy('original_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('original_price', 'desc');
                break;
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        return $query->paginate($limit)->withQueryString();
    }

    public function findBySlug(string $slug)
    {
        return $this->repository->getBuilder()->newQuery()
            ->with(['images', 'brand', 'category', 'variants', 'reviews.customer'])
            ->where('slug', $slug)
            ->firstOrFail();
    }
}
