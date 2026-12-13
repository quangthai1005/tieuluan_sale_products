<?php

namespace App\Repositories\Contracts;

use App\Models\Review;
use App\Repositories\ReviewRepositoryInterface;
use Illuminate\Foundation\Application;

class ReviewRepository extends BaseRepository implements ReviewRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Review::class;
    }
}
