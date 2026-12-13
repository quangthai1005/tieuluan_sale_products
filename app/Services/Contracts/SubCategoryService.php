<?php

namespace App\Services\Contracts;

use App\Repositories\SubCategoryRepositoryInterface;
use App\Services\SubCategoryServiceInterface;

class SubCategoryService extends BaseService implements SubCategoryServiceInterface
{
    protected $repository;

    public function __construct(SubCategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
