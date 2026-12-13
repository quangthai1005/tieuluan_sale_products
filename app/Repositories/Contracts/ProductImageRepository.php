<?php

namespace App\Repositories\Contracts;

use App\Models\ProductImage;
use App\Repositories\ProductImageRepositoryInterface;
use Illuminate\Foundation\Application;

class ProductImageRepository extends BaseRepository implements ProductImageRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return ProductImage::class;
    }
}
