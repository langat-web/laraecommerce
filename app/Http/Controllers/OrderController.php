<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductCart;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function confirmOrder(Request $request)
    {
        // Normalize phone
        $phone = $request->receiver_phone;
        if (substr($phone, 0, 1) === '0') {
            $phone = '254' . substr($phone, 1);
        }

        // Create order row
        $order = Order::create([
            'receiver_phone' => $phone,
            'receiver_address' => $request->receiver_address,
            'user_id' => auth()->id(),
            'status' => 'pending',   // 👈 no payment yet
            'payment_method' => 'Cash on Delivery', // 👈 or "Manual"
        ]);

        // Save all cart products into order_items
        $cart = ProductCart::where('user_id', auth()->id())->get();
        foreach ($cart as $cart_product) {
            $order->items()->create([
                'product_id' => $cart_product->product->id,
                'quantity' => 1,
            ]);
        }

        // Optionally clear cart
        ProductCart::where('user_id', auth()->id())->delete();

        return redirect()->back()->with('confirm_order', 'Order confirmed successfully!');
    }
}