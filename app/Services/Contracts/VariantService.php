<?php

namespace App\Services\Contracts;

use App\Repositories\VariantRepositoryInterface;
use App\Services\VariantServiceInterface;

class VariantService extends BaseService implements VariantServiceInterface
{
    protected $repository;

    public function __construct(VariantRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
