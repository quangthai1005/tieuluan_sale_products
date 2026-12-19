<?php

namespace App\Services\Contracts;

use App\Repositories\ReviewRepositoryInterface;
use App\Services\ReviewServiceInterface;

class ReviewService extends BaseService implements ReviewServiceInterface
{
    protected $repository;

    public function __construct(ReviewRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createForUser(int $userId, array $data)
    {
        $review = $this->updateOrCreate(
            ['customer_id' => $userId, 'product_id' => $data['product_id']],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null]
        );

        return $review->load('customer');
    }
}
