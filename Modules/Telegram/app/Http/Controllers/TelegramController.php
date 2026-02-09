<?php

namespace Modules\Telegram\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Telegram\Bot\Laravel\Facades\Telegram;
use Modules\Order\Models\Order;

class TelegramController extends Controller
{

    public function handle()
    {
        $updates = Telegram::getWebhookUpdate();
        $message = $updates->getMessage();
        $chatId = $message->getChat()->getId();
        $text = $message->getText();

        if ($text == '/start') {
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text' => "سلام هادی! به سیستم مدیریت سفارشات خوش آمدی.\n\nدستورات:\n/orders - لیست آخرین سفارش‌ها\n/order {id} - جزئیات سفارش"
            ]);
        }

        elseif ($text == '/orders') {
            $orders = Order::query()->latest()->take(5)->get();
            $response = "📦 آخرین ۵ سفارش:\n\n";
            foreach ($orders as $order) {
                $response .= "🆔 ID: {$order->id} | 💰 Price: {$order->total_price}\n";
            }
            Telegram::sendMessage(['chat_id' => $chatId, 'text' => $response]);
        }

        elseif (preg_match('/\/order (\d+)/', $text, $matches)) {
            $orderId = $matches[1];
            $order = Order::query()->find($orderId);
            if ($order) {
                $response = "📄 جزئیات سفارش #{$orderId}\n\n";
                $response .= "👤 مشتری: {$order->user->name}\n";
                $response .= "💵 مبلغ: {$order->total_price}\n";
                $response .= "📅 تاریخ: {$order->created_at}";
            } else {
                $response = "❌ سفارش مورد نظر پیدا نشد.";
            }
            Telegram::sendMessage(['chat_id' => $chatId, 'text' => $response]);
        }
    }

}
