<?php

namespace App\Services\Contracts;

use App\Models\Cart;
use App\Models\CartDetail;
use App\Models\Product;
use App\Models\Variant;
use App\Repositories\CartRepositoryInterface;
use App\Services\CartServiceInterface;

class CartService extends BaseService implements CartServiceInterface
{
    protected $repository;

    public function __construct(CartRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getOrCreate(int $customerId)
    {
        $cart = $this->repository->findWhere([['customer_id', '=', $customerId]])->first();

        if (!$cart) {
            $cart = $this->repository->create(['customer_id' => $customerId]);
        }

        return $cart;
    }

    public function getDetails(int $customerId)
    {
        $cart = $this->getOrCreate($customerId);

        return CartDetail::with(['product.images', 'variant'])
            ->where('cart_id', $cart->id)
            ->get();
    }

    public function addItem(int $customerId, array $data)
    {
        $cart = $this->getOrCreate($customerId);
        $product = Product::findOrFail($data['product_id']);
        $variantId = $data['variant_id'] ?? null;
        $qty = $data['qty'] ?? 1;

        $price = $product->original_price;
        if ($variantId) {
            $variant = Variant::find($variantId);
            if ($variant) {
                $price = $variant->price > 0 ? $variant->price : $variant->original_price;
            }
        }

        $detail = CartDetail::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('variant_id', $variantId)
            ->first();

        if ($detail) {
            $detail->qty += $qty;
            $detail->final_price = $price;
            $detail->save();
        } else {
            $detail = CartDetail::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'variant_id' => $variantId,
                'qty' => $qty,
                'original_price' => $price,
                'final_price' => $price,
            ]);
        }

        return $detail;
    }

    public function updateItem(int $cartDetailId, int $qty)
    {
        $detail = CartDetail::findOrFail($cartDetailId);
        $detail->qty = max(1, $qty);
        $detail->save();

        return $detail;
    }

    public function removeItem(int $cartDetailId)
    {
        return CartDetail::destroy($cartDetailId);
    }

    public function clear(int $userId)
    {
        $cart = $this->getOrCreate($userId);

        return CartDetail::where('cart_id', $cart->id)->delete();
    }

    public function countItems(int $userId)
    {
        $cart = $this->getOrCreate($userId);

        return (int) CartDetail::where('cart_id', $cart->id)->sum('qty');
    }

    public function getTotals(int $userId)
    {
        $details = $this->getDetails($userId);

        $subtotal = $details->sum(function ($item) {
            return $item->final_price * $item->qty;
        });

        return [
            'subtotal' => (float) $subtotal,
            'quantity' => (int) $details->sum('qty'),
            'items' => $details,
        ];
    }
}
