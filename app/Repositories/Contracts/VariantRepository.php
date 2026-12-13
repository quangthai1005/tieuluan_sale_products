<?php

namespace App\Repositories\Contracts;

use App\Models\Variant;
use App\Repositories\VariantRepositoryInterface;
use Illuminate\Foundation\Application;

class VariantRepository extends BaseRepository implements VariantRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return Variant::class;
    }
}
