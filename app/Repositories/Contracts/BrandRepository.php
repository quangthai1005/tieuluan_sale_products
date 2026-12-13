<?php

namespace App\Repositories\Contracts;

use App\Models\Brand;
use App\Repositories\BrandRepositoryInterface;
use Illuminate\Foundation\Application;

class BrandRepository extends BaseRepository implements BrandRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Brand::class;
    }
}
