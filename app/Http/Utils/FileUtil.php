<?php

namespace App\Http\Utils;

class FileUtil
{
    /**
     * Bỏ giới hạn memory và thời gian thực thi khi xử lý file lớn
     *
     * @return void
     */
    public function unlimitProcess()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', -1);
    }

    /**
     * Kiểm tra header file có đúng template không
     *
     * @param array $templateHeader
     * @param array $keys
     * @return bool
     */
    public static function ValidateTemplate(array $templateHeader, array $keys): bool
    {
        return array_diff($templateHeader, $keys) || array_diff($keys, $templateHeader);
    }

    /**
     * Kiểm tra file có chứa đủ các key trong template
     *
     * @param array $templateHeader
     * @param array $keys
     * @return bool
     */
    public static function ValidateTemplateContain(array $templateHeader, array $keys): bool
    {
        return empty(array_diff($templateHeader, $keys));
    }
}
