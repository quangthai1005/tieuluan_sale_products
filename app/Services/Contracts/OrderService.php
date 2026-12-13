<?php

namespace App\Services\Contracts;

use App\Models\Cart;
use App\Models\CartDetail;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Repositories\OrderRepositoryInterface;
use App\Services\OrderServiceInterface;
use Illuminate\Support\Facades\DB;

class OrderService extends BaseService implements OrderServiceInterface
{
    protected $repository;

    public function __construct(OrderRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createFromCart(int $userId, array $data)
    {
        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {
            throw new \Exception('Giỏ hàng của bạn đang trống.');
        }

        $details = CartDetail::with('product')->where('cart_id', $cart->id)->get();

        if ($details->isEmpty()) {
            throw new \Exception('Giỏ hàng của bạn đang trống.');
        }

        $shippingFee = (float) ($data['shipping_fee'] ?? 0);
        $subtotal = $details->sum(function ($item) {
            return $item->final_price * $item->qty;
        });

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => $userId,
                'shipping_address_id' => $data['shipping_address_id'] ?? null,
                'province_id' => $data['province_id'] ?? null,
                'district_id' => $data['district_id'] ?? null,
                'ward_id' => $data['ward_id'] ?? null,
                'order_code' => 'ORD' . now()->format('YmdHis') . rand(10, 99),
                'billing_full_name' => $data['full_name'] ?? '',
                'billing_email' => $data['email'] ?? '',
                'billing_address' => $data['address'] ?? '',
                'billing_telephone' => $data['telephone'] ?? '',
                'payment_method' => $data['payment_method'] ?? 'cod',
                'note' => $data['note'] ?? null,
                'shipping_fee' => $shippingFee,
                'total_amount' => $subtotal + $shippingFee,
                'status' => 'pending',
            ]);

            foreach ($details as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'product_name' => $item->product->title ?? '',
                    'price' => $item->final_price,
                    'quantity' => $item->qty,
                    'total_price' => $item->final_price * $item->qty,
                ]);
            }

            CartDetail::where('cart_id', $cart->id)->delete();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return $order;
    }

    public function getUserOrders(int $userId)
    {
        return Order::with(['details'])
            ->where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->get();
    }

    public function findWithDetails(int $id)
    {
        return Order::with(['details', 'province', 'district', 'ward'])->findOrFail($id);
    }

    public function findByCode(string $orderCode)
    {
        return Order::where('order_code', $orderCode)->first();
    }

    public function updatePaymentStatus(int $orderId, string $paymentStatus, ?string $transactionNo = null)
    {
        $order = Order::findOrFail($orderId);

        $order->payment_status = $paymentStatus;

        if ($transactionNo) {
            $order->payment_transaction_no = $transactionNo;
        }

        if ($paymentStatus === 'paid') {
            $order->paid_at = now();
        }

        $order->save();

        return $order;
    }
}
