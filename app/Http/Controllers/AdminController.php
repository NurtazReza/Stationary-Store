<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'products' => Product::count(),
            'orders' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'revenue' => Order::whereIn('status', [
                'confirmed',
                'processing',
                'shipped',
                'delivered'
            ])->sum('total')
        ]);
    }

    public function products()
    {
        $products = Product::with('category')->latest()->paginate(10);
        $categories = Category::orderBy('name')->get();

        return view('admin.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:180',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|url|max:1000'
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(5));

        Product::create($data);

        return back()->with('success', 'Product created.');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.product-edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:180',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|url|max:1000'
        ]);

        $product->update($data);

        return redirect()->route('admin.products')
            ->with('success', 'Product updated successfully.');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    public function orders()
    {
        $orders = Order::with('user', 'items')->latest()->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    public function updateOrder(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled'
        ]);

        $order->update($data);

        return back()->with('success', 'Order status updated.');
    }
}