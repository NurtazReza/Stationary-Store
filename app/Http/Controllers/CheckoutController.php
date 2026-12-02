<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart.index');
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $subtotal = 0;
        foreach ($cart as $id => $item) if (isset($products[$id])) $subtotal += $products[$id]->price * $item['quantity'];
        return view('checkout.index', compact('cart', 'products', 'subtotal'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:1000',
            'payment_method' => 'required|in:cash_on_delivery',
        ]);
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('cart.index');
        $order = DB::transaction(function () use ($cart, $data, $request) {
            $products = Product::whereIn('id', array_keys($cart))->lockForUpdate()->get()->keyBy('id');
            $subtotal = 0;
            foreach ($cart as $id => $item) {
                abort_unless(isset($products[$id]) && $products[$id]->stock >= $item['quantity'], 422, 'A product is out of stock or has insufficient quantity.');
                $subtotal += $products[$id]->price * $item['quantity'];
            }
            $shipping = $subtotal >= 1500 ? 0 : 80;
            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'SHB-' . strtoupper(Str::random(8)),
                ...$data,
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total' => $subtotal + $shipping,
                'status' => 'pending',
            ]);
            foreach ($cart as $id => $item) {
                $p = $products[$id];
                OrderItem::create([
                    'order_id' => $order->id, 'product_id' => $p->id,
                    'product_name' => $p->name, 'quantity' => $item['quantity'],
                    'unit_price' => $p->price, 'line_total' => $p->price * $item['quantity'],
                ]);
                $p->decrement('stock', $item['quantity']);
            }
            return $order;
        });
        session()->forget('cart');
        return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully.');
    }
}
