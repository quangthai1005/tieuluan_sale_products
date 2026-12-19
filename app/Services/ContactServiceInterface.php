<?php

namespace App\Services;

interface ContactServiceInterface extends BaseServiceInterface
{
    /**
     * Gửi nội dung liên hệ của khách hàng tới email hỗ trợ của shop.
     *
     * @param array $data
     * @return void
     */
    public function send(array $data): void;
}
