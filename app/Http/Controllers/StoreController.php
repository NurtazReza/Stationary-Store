<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
class StoreController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('stock','>',0);
        if ($request->filled('q')) $query->where(fn($q) => $q->where('name','like','%'.$request->q.'%')->orWhere('description','like','%'.$request->q.'%'));
        if ($request->filled('category')) $query->whereHas('category', fn($q) => $q->where('slug',$request->category));
        if ($request->filled('min')) $query->where('price','>=',(float)$request->min);
        if ($request->filled('max')) $query->where('price','<=',(float)$request->max);
        match ($request->get('sort')) {
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('is_featured')->latest(),
        };
        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->orderBy('name')->get();
        return view('store.index', compact('products','categories'));
    }
    public function category(Category $category, Request $request)
    {
        $request->merge(['category'=>$category->slug]);
        return $this->index($request);
    }
    public function show(Product $product)
    {
        abort_if($product->stock < 1, 404);
        $product->load('category');
        $related = Product::where('category_id',$product->category_id)->whereKeyNot($product->id)->take(4)->get();
        return view('store.show', compact('product','related'));
    }
}
