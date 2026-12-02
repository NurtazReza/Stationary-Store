<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $ids = array_keys($cart);
        $products = Product::whereIn('id',$ids)->get()->keyBy('id');
        $total = 0;
        foreach ($cart as $id=>$item) if (isset($products[$id])) $total += $products[$id]->price * $item['quantity'];
        return view('cart.index', compact('cart','products','total'));
    }
    public function add(Request $request, Product $product)
    {
        $data = $request->validate(['quantity'=>'nullable|integer|min:1|max:20']);
        $qty = $data['quantity'] ?? 1;
        abort_if($product->stock < $qty, 422, 'Not enough stock available.');
        $cart = session('cart', []);
        $current = $cart[$product->id]['quantity'] ?? 0;
        abort_if($product->stock < $current + $qty, 422, 'Not enough stock available.');
        $cart[$product->id] = ['quantity'=>$current+$qty];
        session(['cart'=>$cart]);
        return back()->with('success','Added to your cart.');
    }
    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity'=>'required|integer|min:1|max:20']);
        abort_if($product->stock < $data['quantity'], 422, 'Not enough stock available.');
        $cart = session('cart', []);
        if (isset($cart[$product->id])) { $cart[$product->id]['quantity']=$data['quantity']; session(['cart'=>$cart]); }
        return back()->with('success','Cart updated.');
    }
    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart'=>$cart]);
        return back()->with('success','Item removed.');
    }
}
