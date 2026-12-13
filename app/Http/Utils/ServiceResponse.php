<?php

namespace App\Http\Utils;

class ServiceResponse
{
    const FAIL    = 0;
    const SUCCESS = 1;

    const BACK_WITH_DATA = 2;

    const TYPE_INFO = 'info';
    const TYPE_SUCCESS = 'success';
    const TYPE_ERROR = 'error';
    const TYPE_WARNING = 'warning';
    public $success;
    public $message;
    public $data;
    public $code;
    public $type;

    public function __construct($success, $message = '', $data = null, $type = self::TYPE_SUCCESS, $code = 200)
    {
        $this->success = $success;
        $this->message = $message;
        $this->data = $data;
        $this->type = $type;
        $this->code = $code;
    }
}
