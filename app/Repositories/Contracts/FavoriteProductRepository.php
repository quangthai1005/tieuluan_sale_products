<?php

namespace App\Repositories\Contracts;

use App\Models\FavoriteProduct;
use App\Repositories\FavoriteProductRepositoryInterface;
use Illuminate\Foundation\Application;

class FavoriteProductRepository extends BaseRepository implements FavoriteProductRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return FavoriteProduct::class;
    }
}
