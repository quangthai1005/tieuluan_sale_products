<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Utils\ResponseBuilder;
use App\Services\DistrictServiceInterface;
use App\Services\ProvinceServiceInterface;
use App\Services\WardServiceInterface;

class LocationController extends Controller
{
    public function provinces(ProvinceServiceInterface $provinceService)
    {
        return ResponseBuilder::Success(
            $provinceService->get([['is_active', '=', true]], -1, [], ['name' => 'asc']),
            'Lấy danh sách tỉnh/thành thành công'
        );
    }

    public function districts(string $provinceCode, DistrictServiceInterface $districtService)
    {
        return ResponseBuilder::Success(
            $districtService->get([['city_code', '=', $provinceCode]], -1, [], ['name' => 'asc']),
            'Lấy danh sách quận/huyện thành công'
        );
    }

    public function wards(string $districtCode, WardServiceInterface $wardService)
    {
        return ResponseBuilder::Success(
            $wardService->get([['city_code', '=', $districtCode]], -1, [], ['name' => 'asc']),
            'Lấy danh sách phường/xã thành công'
        );
    }
}
