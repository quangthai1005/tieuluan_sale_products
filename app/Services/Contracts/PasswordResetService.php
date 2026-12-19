<?php

namespace App\Services\Contracts;

use App\Mail\ResetPasswordCodeMail;
use App\Repositories\PasswordResetCodeRepositoryInterface;
use App\Services\PasswordResetServiceInterface;
use Illuminate\Support\Facades\Mail;

class PasswordResetService extends BaseService implements PasswordResetServiceInterface
{
    /**
     * Số phút mã xác nhận còn hiệu lực.
     */
    const CODE_TTL_MINUTES = 10;

    protected $repository;

    public function __construct(PasswordResetCodeRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function sendCode(string $email): void
    {
        $code = (string) random_int(100000, 999999);

        $this->repository->updateOrCreate(
            ['email' => $email],
            [
                'code' => $code,
                'expires_at' => now()->addMinutes(self::CODE_TTL_MINUTES),
            ]
        );

        Mail::to($email)->send(new ResetPasswordCodeMail($code));
    }

    public function verifyCode(string $email, string $code): bool
    {
        $record = $this->repository->findByField('email', $email)->first();

        if (!$record) {
            return false;
        }

        return $record->code === $code && $record->expires_at->isFuture();
    }

    public function clearCode(string $email): void
    {
        $this->repository->deleteWhere(['email' => $email]);
    }
}
