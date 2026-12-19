<?php

namespace App\Services\Contracts;

use App\Http\Utils\LogUtil;
use App\Mail\ContactMail;
use App\Repositories\ContactRepositoryInterface;
use App\Services\ContactServiceInterface;
use Illuminate\Support\Facades\Mail;

class ContactService extends BaseService implements ContactServiceInterface
{
    public function __construct(ContactRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Lưu nội dung liên hệ của khách hàng vào bảng contacts rồi gửi email
     * tới địa chỉ hỗ trợ được cấu hình trong config/mail.php.
     */
    public function send(array $data): void
    {
        $this->repository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'],
        ]);

        try {
            Mail::to(config('mail.contact_to.address'))
                ->send(new ContactMail($data));
        } catch (\Throwable $th) {
            // Nội dung đã được lưu, chỉ ghi log khi gửi mail thất bại.
            LogUtil::logError($th, 'ContactService@send');
        }
    }
}
