<?php

namespace App\Services\Contracts;

use App\Repositories\FavoriteProductRepositoryInterface;
use App\Services\FavoriteProductServiceInterface;

class FavoriteProductService extends BaseService implements FavoriteProductServiceInterface
{
    protected $repository;

    public function __construct(FavoriteProductRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
