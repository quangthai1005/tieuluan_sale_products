<?php

namespace App\Services\Contracts;

use App\Models\Cart;
use App\Models\CartDetail;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Variant;
use App\Repositories\OrderRepositoryInterface;
use App\Services\CartServiceInterface;
use App\Services\OrderServiceInterface;
use Illuminate\Support\Facades\DB;

class OrderService extends BaseService implements OrderServiceInterface
{
    protected $repository;
    protected $cartService;

    public function __construct(OrderRepositoryInterface $repository, CartServiceInterface $cartService)
    {
        $this->repository = $repository;
        $this->cartService = $cartService;
    }

    public function createFromCart(int $userId, array $data)
    {
        $cart = Cart::where('customer_id', $userId)->first();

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
                'customer_id' => $userId,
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
            ->where('customer_id', $userId)
            ->orderBy('id', 'desc')
            ->get();
    }

    public function findWithDetails(int $id)
    {
        return Order::with(['details.product:id,title,slug', 'customer', 'province', 'district', 'ward'])->findOrFail($id);
    }

    public function findByCode(string $orderCode)
    {
        return Order::where('order_code', $orderCode)->first();
    }

    public function cancelByUser(int $id, int $userId, ?string $reason = null)
    {
        $order = Order::findOrFail($id);

        if ($order->customer_id !== $userId) {
            throw new \Exception('Bạn không có quyền huỷ đơn hàng này.');
        }

        if ($order->status !== 'pending') {
            throw new \Exception('Chỉ có thể huỷ đơn hàng đang ở trạng thái chờ xử lý.');
        }

        $order->status = 'cancelled';
        $order->cancel_reason = $reason;
        $order->save();

        return $order;
    }

    public function reorder(int $orderId, int $userId)
    {
        $order = Order::with('details')->findOrFail($orderId);

        if ($order->customer_id !== $userId) {
            throw new \Exception('Bạn không có quyền đặt lại đơn hàng này.');
        }

        if ($order->details->isEmpty()) {
            throw new \Exception('Đơn hàng không có sản phẩm để đặt lại.');
        }

        $added = 0;
        foreach ($order->details as $detail) {
            $product = Product::find($detail->product_id);
            if (!$product) {
                continue;
            }

            $variantId = null;
            if ($detail->variant_id && Variant::whereKey($detail->variant_id)->exists()) {
                $variantId = $detail->variant_id;
            }

            $this->cartService->addItem($userId, [
                'product_id' => $product->id,
                'variant_id' => $variantId,
                'qty' => max(1, (int) $detail->quantity),
            ]);
            $added++;
        }

        if ($added === 0) {
            throw new \Exception('Các sản phẩm trong đơn hàng không còn khả dụng.');
        }

        return [
            'added' => $added,
            'count' => $this->cartService->countItems($userId),
        ];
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

    public function updateReceiverInfo(int $orderId, array $data)
    {
        $order = Order::findOrFail($orderId);

        $order->billing_full_name = $data['billing_full_name'] ?? $order->billing_full_name;
        $order->billing_telephone = $data['billing_telephone'] ?? $order->billing_telephone;
        $order->billing_address = $data['billing_address'] ?? $order->billing_address;

        $order->save();

        return $order;
    }
}
