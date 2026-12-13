<?php

namespace App\Services\Contracts;

use App\Repositories\CategoryRepositoryInterface;
use App\Services\CategoryServiceInterface;

class CategoryService extends BaseService implements CategoryServiceInterface
{
    protected $repository;

    public function __construct(CategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
