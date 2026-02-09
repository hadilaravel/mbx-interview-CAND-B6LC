<?php

namespace Modules\Order\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Order\Models\Order;
use Modules\Order\Services\OrderServices;

class OrderController extends Controller
{


    protected $orderService;

    public function __construct(OrderServices $orderService) {
        $this->orderService = $orderService;
    }

    public function index()
    {
        $user = auth()->user();
        $orders = Order::query()->with('user')->where('user_id' , $user->id)->get();
        return response()->json($orders);
    }

    public function store(Request $request) {

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'exists:products,id',
            'items.*.quantity' => 'integer|min:1'
        ]);

        try {
            $order = $this->orderService->createOrder(auth()->id(), $request->items);
            return response()->json($order, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function changeStatus(Request $request, Order $order) {
        try {
            $updatedOrder = $this->orderService->changeStatus($order, $request->status);
            return response()->json($updatedOrder);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }


    public function getOrders()
    {
        $orders = Order::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return Inertia::render('Orders/Index', [
            'orders' => $orders
        ]);
    }

}
