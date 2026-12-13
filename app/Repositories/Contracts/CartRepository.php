<?php

namespace App\Repositories\Contracts;

use App\Models\Cart;
use App\Repositories\CartRepositoryInterface;
use Illuminate\Foundation\Application;

class CartRepository extends BaseRepository implements CartRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Cart::class;
    }
}
