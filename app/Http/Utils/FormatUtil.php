<?php

namespace App\Http\Utils;


use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Str;

class FormatUtil
{

    /**
     * formatStudentCode
     *
     * @param  string $studentCode student code
     * @param  string

     */
    public static function formatStudentCode(string $studentCode)
    {
        return strtoupper(preg_replace('/\s+/', '', $studentCode));
    }
    /**
     * format valid string
     * @param  string $string
     * @param  string
     */
    public static function formatValidString(string $string)
    {
        // Remove extra spaces and replace newlines with spaces
        $string = preg_replace('/\s+/', ' ', trim($string));

        return $string;
    }

    /**
     * check param search and filter is valid
     *
     * @param  mixed $param int string date
     * @param  boolean
     */ public static function isValidParam(mixed  $param, bool $date = false)
    {

        //TODO check if valdid date

        if ($param != null && $param != '' && !empty($param)) {
            return true;
        }
        return false;
    }

    /**
     * Check if the parameter is valid
     *
     * @param  mixed $param int|string|date|array
     * @param  boolean $date Optional flag to check if the parameter is a valid date
     * @return boolean
     */
    public static function isValidParamArray(mixed $param, bool $date = false): bool
    {
        // Check if the parameter is an array
        if (is_array($param)) {
            // Check if the array is not empty and all elements are valid
            foreach ($param as $item) {
                if (!self::isValidParamArray($item, $date)) {
                    return false;
                }
            }
            return true;
        }

        // If the parameter is not an array, perform existing checks
        if ($date) {
            // Add your date validation logic here if required
            // For now, just checking if it's a valid date string
            return (bool) strtotime($param);
        }

        return $param !== null && $param !== '' && !empty($param);
    }
    /**
     * fomat date dd/mm/yyyy to yyyy/mm/dd
     *
     * @param  string date(dd/mm/yyyy)
     * @param  string new date (yyyy/mm/dd)

     */
    public static function formatDate($dateString)
    {
        // Tách phần ngày tháng từ chuỗi
        $dateParts = explode(' ', $dateString);
        $dateOnly = $dateParts[0]; // Lấy phần ngày tháng

        // Chuyển đổi chuỗi ngày tháng thành đối tượng Carbon
        $date = Carbon::createFromFormat('d/m/Y', $dateOnly);

        // Định dạng lại ngày tháng theo định dạng "yyyy/mm/dd"
        $formattedDate = $date->format('Y/m/d');

        return $formattedDate;
    }

    /**
     * fomat date yyyy/mm/dd to dd/mm/yyyy
     *
     * @param  string date (yyyy/mm/dd)
     * @param  string new  date(dd/mm/yyyy)

     */
    public static function formatDateExcel($dateString)
    {
        if ($dateString == null || $dateString == '') {
            return null;
        }
        $date = Carbon::createFromFormat('Y-m-d\TH:i:s.u\Z', $dateString);
        // Định dạng lại ngày tháng theo định dạng "d/m/y giờ:phút"
        $formattedDate = $date->format('d-m-Y H:i:s');

        return $formattedDate;
    }

    /**
     * Format date custom
     *
     * @param   string $dateString default is Y-m-d H:i:s
     * @param   string $forrmatInput default is Y-m-d H:i:s
     * @param   string $formatOutput default is d/m/Y H:i:s
     * @return  string new string date

     */
    public static function formatDateCustom(string $dateString, string $forrmatInput = 'Y-m-d H:i:s', string $formatOutput = 'd/m/Y H:i:s')
    {
        if ($dateString == null || $dateString == '') {
            return null;
        }
        $date = Carbon::createFromFormat($forrmatInput, $dateString);
        // Định dạng lại ngày tháng theo định dạng "d/m/y giờ:phút"
        return $date->format($formatOutput);
    }
    /**
     * Remove null and empty attribute of array param
     *
     * @param  array array param
     * @return   array new array param
     */
    public static function formatParams(array $params)
    {
        $newParams = [];
        foreach ($params as $key => $value) {
            if (self::isValidParam($value)) {
                $newParams[$key] = $value;
            }
        }
        return $newParams;
    }

    /**
     * Remove null and empty attribute of array param
     *
     * @param  array array param
     * @return   string new string param
     */
    public static function formatArrayToString(array $array)
    {
        if (!is_array($array)) {
            return $array;
        }

        return implode(', ', array_column($array, 'support_staff'));
    }

    /**
     * Check not assign
     */
    public static function isNotAssign(?string $string = null): bool
    {
        $notAssignKey = "not assign";
        return FormatUtil::isValidParam($string) && Str::lower($string) == $notAssignKey;
    }

    /**
     * Normalize a string by removing accents, converting to lowercase
     * @param string $string
     * @return string
     */
    public static function formatVietnamese(string $string): string
    {
        // Replace Vietnamese characters with their ASCII equivalents using regex
        $vietnameseMap = [
            '/[àáạảãâầấậẩẫăằắặẳẵ]/u' => 'a',
            '/[èéẹẻẽêềếệểễ]/u' => 'e',
            '/[ìíịỉĩ]/u' => 'i',
            '/[òóọỏõôồốộổỗơờớợởỡ]/u' => 'o',
            '/[ùúụủũưừứựửữ]/u' => 'u',
            '/[ỳýỵỷỹ]/u' => 'y',
            '/[đ]/u' => 'd',
            '/[ÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴ]/u' => 'A',
            '/[ÈÉẸẺẼÊỀẾỆỂỄ]/u' => 'E',
            '/[ÌÍỊỈĨ]/u' => 'I',
            '/[ÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠ]/u' => 'O',
            '/[ÙÚỤỦŨƯỪỨỰỬỮ]/u' => 'U',
            '/[ỲÝỴỶỸ]/u' => 'Y',
            '/[Đ]/u' => 'D'
        ];

        foreach ($vietnameseMap as $pattern => $replacement) {
            $string = preg_replace($pattern, $replacement, $string);
        }

        // Convert to lowercase and replace spaces with underscores
        return strtolower($string);
    }
}
