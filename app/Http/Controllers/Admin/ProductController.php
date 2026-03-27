<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\PopupStore;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(PopupStore $store)
    {
        $products = $store->products()->paginate(10);
        return view('admin.products.index', compact('store', 'products'));
    }

    public function create(PopupStore $store)
    {
        return view('admin.products.create', compact('store'));
    }

    public function store(Request $request, PopupStore $store)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'price' => 'required|integer|min:0',
            'current_stock' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $store->products()->create($validated);
        return redirect()->route('admin.stores.products.index', $store)->with('success', '상품이 등록되었습니다.');
    }

    public function edit(PopupStore $store, Product $product)
    {
        return view('admin.products.edit', compact('store', 'product'));
    }

    public function update(Request $request, PopupStore $store, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'price' => 'required|integer|min:0',
            'current_stock' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);
        return redirect()->route('admin.stores.products.index', $store)->with('success', '상품이 수정되었습니다.');
    }

    public function destroy(PopupStore $store, Product $product)
    {
        $product->delete();
        return redirect()->route('admin.stores.products.index', $store)->with('success', '상품이 삭제되었습니다.');
    }
}
