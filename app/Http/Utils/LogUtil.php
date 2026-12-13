<?php

namespace App\Http\Utils;

use Illuminate\Support\Facades\Log;

class LogUtil
{

    /**
     * LogError
     *
     * @param  object $th exception
     * @param  string $where happend exception

     */
    public static function logError(object $th,  string $where = "")
    {
        Log::channel("totalError")->info($th->getFile() . " - " . $th->getLine() . " - " .
            $where .  " - " . $th->getMessage());
        Log::channel("dailyError")->info($th->getFile() . " - " . $th->getLine() . " - " .
            $where .  " - " . $th->getMessage());
    }

    /**
     * Log info for api
     *
     * @param  object $response
     * @param  string $where happend exception

     */
    public static function logApi(object $response,  string $where = "")
    {

        $logMessage = "Response status: ";
        $logMessage .= " | Code: " . json_encode($response->json()['status'] ?? "");
        $logMessage .= " | Message: " . json_encode($response->json()['message'] ?? "");
        $logMessage .= " | Status: " . json_encode($response->json()['status'] ?? "");
        $logMessage .= " | Where: $where";

        Log::channel("api")->info($logMessage);
    }


    /**
     * Log email attributes
     *
     * @param array $emailAttribute
     * @param string $where
     */
    public static function logEmailAttribute(array $emailAttribute, string $where = "")
    {
        $logMessage = "Logging email attributes at: " . $where;
        $logMessage .= "\nDetails:\n" . print_r($emailAttribute, true);

        Log::channel('email')->info($logMessage);
    }
}
