<?php

namespace App\Http\Utils;

use Inertia\Inertia;

class InertiaResponseBuilder
{
    const FAIL    = 0;
    const SUCCESS = 1;

    const TYPE_INFO = 'info';
    const TYPE_SUCCESS = 'success';
    const TYPE_ERROR = 'error';
    const TYPE_WARNING = 'warning';

    /**
     * Success
     *
     * @param  string $path
     * @param  mixed $data
     * @param  string $message
     * @param  integer $code
     * @param  string $type [success, error, warning, info]
     * @return mixed
     */
    public static function Success($path = null, $data = null, $message = 'OK', $code = 200, $type = 'info')
    {
        if ($path == null) {
            return redirect()->back()->with($type, $message);
        } else {
            $res = [
                'status'  => self::SUCCESS,
                'code'    => $code,
                'message' => $message,
                'data'    => $data,
                $type   => $message
            ];
            return Inertia::render($path, $res);
        }
    }

    /**
     * Fail
     *
     * @param  string $message
     * @param  integer $errorCode
     * @return mixed
     */
    public static function Fail($message = 'Có lỗi xảy ra')
    {
        return redirect()->back()->with('error', $message);
    }


    /**
     * Return InertiaResponseBuilder
     * @param  string $path
     * @param ServiceResponse $serviceResponse
     */
    public static function Build(ServiceResponse $serviceResponse, string $path = null)
    {
        if ($serviceResponse->success) {
            return InertiaResponseBuilder::Success(path: $path, data: $serviceResponse->data, message: $serviceResponse->message, type: $serviceResponse->type);
        } else {

            return InertiaResponseBuilder::Fail($serviceResponse->message);
        }
    }

    /**
     * Fail Validation
     *
     * @param  string $message
     * @param object $validation
     * @return mixed
     */
    public static function FaildValidation($validation = null, $message = 'Vui lòng nhập đủ thông tin và chính xác')
    {
        return redirect()->back()->withErrors($validation)->with('error', $message);
    }

    /**
     * Success and back with data
     *
     * @param  mixed $data
     * @param  string $message
     * @param  string $type [success, error, warning, info]
     * @return mixed
     */
    public static function SuccessBackData($data = null, $message = null, $type = 'info')
    {
        $flashData = ['data' => $data];

        if ($message !== null) {
            $flashData[$type] = $message;
        }

        return redirect()->back()->with($flashData);
    }

    /**
     * Go to error page
     *
     * @param  mixed $data
     * @param  string $message
     * @param  string $type [success, error, warning, info]
     * @return mixed
     */
    public static function ErrorPage(string $message, int $status = 500)
    {
        return InertiaResponseBuilder::Success(
            'Error/ErrorPage',
            [
                'status' => $status,
                'message' => $message,
            ]
        );
    }


    /**
     * Success with Location
     *
     * @param  string $url
     * @return mixed
     */
    public static function SuccessLocation($url, $message = "", $type = 'info')
    {

        $res = [
            'message' => $message,
            $type   => $message
        ];
        return Inertia::location($url, $res);
    }
}
