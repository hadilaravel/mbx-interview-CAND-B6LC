<?php

namespace Modules\Order\Services;

use Illuminate\Support\Facades\DB;
use Modules\Order\app\Enum\OrderEnum;
use Modules\Order\Models\Order;
use Modules\Product\Models\Product;

class OrderServices
{

    public function createOrder($userId , $orderItems)
    {

        return DB::transaction(function () use ($userId, $orderItems) {

            $order = Order::query()->create(['user_id' => $userId , 'status' => OrderEnum::Pending ]);
            foreach ($orderItems as $orderItem) {
                $this->addItems($order , $orderItem['product_id'] , $orderItem['quantity'] , );
            }

            return $order->load('orderItems');

        });

    }

    public function addItems(Order $order ,$productId , $quantity )
    {

        if (!$order->isEditable()) {
            throw new \Exception("سفارش ارسال شده قابل تغییر نیست.");
        }

        $product = Product::query()->lockForUpdate()->find($productId);

        if ($product->stock_count < $quantity) {
            throw new \Exception("موجودی محصول {$product->name} کافی نیست.");
        }

        $product->decrement('stock_count', $quantity);

        $order->orderItems()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->price
        ]);

        $order->finalPrice();

    }

    public function changeStatus(Order $order, $newStatus) {
        if ($order->status === OrderEnum::Shipped) {
            throw new \Exception("وضعیت سفارش نهایی شده است.");
        }

        $order->update(['status' => $newStatus]);
        return $order;
    }

}
