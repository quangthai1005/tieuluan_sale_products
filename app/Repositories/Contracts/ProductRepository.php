<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use App\Repositories\ProductRepositoryInterface;
use Illuminate\Foundation\Application;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Product::class;
    }
}
