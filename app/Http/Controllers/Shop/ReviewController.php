<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Utils\LogUtil;
use App\Http\Utils\ResponseBuilder;
use App\Services\ReviewServiceInterface;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    protected $reviewService;

    public function __construct(ReviewServiceInterface $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'product_id' => 'required|exists:products,id',
                'rating' => 'required|integer|min:1|max:5',
                'comment' => 'nullable|string|max:1000',
            ]);

            $review = $this->reviewService->createForUser($request->user()->id, $data);

            return ResponseBuilder::Success($review, 'Cảm ơn bạn đã đánh giá sản phẩm');
        } catch (\Throwable $th) {
            LogUtil::logError($th, 'ReviewController@store');
            return ResponseBuilder::Fail($th->getMessage(), null, 500);
        }
    }
}
