<?php

namespace App\Repositories\Contracts;

use App\Models\CartDetail;
use App\Repositories\CartDetailRepositoryInterface;
use Illuminate\Foundation\Application;

class CartDetailRepository extends BaseRepository implements CartDetailRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return CartDetail::class;
    }
}
