<?php

namespace App\Repositories\Contracts;

use App\Models\PasswordResetCode;
use App\Repositories\PasswordResetCodeRepositoryInterface;
use Illuminate\Foundation\Application;

class PasswordResetCodeRepository extends BaseRepository implements PasswordResetCodeRepositoryInterface
{
    public function __construct(Application $app)
    {
        parent::__construct($app);
    }

    public function model()
    {
        return PasswordResetCode::class;
    }
}
