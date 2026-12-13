<?php

namespace App\Repositories\Contracts;

use App\Models\SubCategory;
use App\Repositories\SubCategoryRepositoryInterface;
use Illuminate\Foundation\Application;

class SubCategoryRepository extends BaseRepository implements SubCategoryRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return SubCategory::class;
    }
}
