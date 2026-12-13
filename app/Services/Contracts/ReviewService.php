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
}
