<?php

namespace App\Repositories\Contracts;

use App\Models\Category;
use App\Repositories\CategoryRepositoryInterface;
use Illuminate\Foundation\Application;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Category::class;
    }
}
