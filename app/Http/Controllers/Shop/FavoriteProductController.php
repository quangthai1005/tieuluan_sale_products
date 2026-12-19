<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\InertiaResponseBuilder;
use App\Http\Utils\LogUtil;
use App\Http\Utils\ResponseBuilder;
use App\Services\FavoriteProductServiceInterface;
use Illuminate\Http\Request;

class FavoriteProductController extends Controller
{
    protected $favoriteService;

    public function __construct(FavoriteProductServiceInterface $favoriteService)
    {
        $this->favoriteService = $favoriteService;
    }

    public function index(Request $request)
    {
        try {
            return InertiaResponseBuilder::Success('Favorites/Index', [
                'items' => $this->favoriteService->getByUser($request->user()->id),
            ]);
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'FavoriteProductController@index');
            return InertiaResponseBuilder::Fail($th->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'product_id' => 'required|exists:products,id',
                'variant_id' => 'nullable|exists:variants,id',
            ]);

            $favorited = $this->favoriteService->toggle(
                $request->user()->id,
                $data['product_id'],
                $data['variant_id'] ?? null
            );

            return ResponseBuilder::Success([
                'favorited' => $favorited,
                'count' => $this->favoriteService->countItems($request->user()->id),
            ], $favorited ? 'Đã thêm vào sản phẩm yêu thích' : 'Đã bỏ khỏi sản phẩm yêu thích');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'FavoriteProductController@store');
            return ResponseBuilder::Fail($th->getMessage(), null, 500);
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $this->favoriteService->removeItem($request->user()->id, (int) $id);

            return ResponseBuilder::Success(null, 'Đã bỏ khỏi sản phẩm yêu thích');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'FavoriteProductController@destroy');
            return ResponseBuilder::Fail($th->getMessage(), null, 500);
        }
    }
}
