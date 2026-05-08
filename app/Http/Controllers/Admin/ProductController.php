<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->when(request()->q, function($products) {
            $products = $products->where('name', 'like', '%'. request()->q . '%');
        })->paginate(10);

        return view('admin.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::latest()->get();
        return view('admin.product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2000',
            'name' => 'required',
            'category_id' => 'required',
            'purchase_price' => 'required|numeric',
            'selling_price' => 'required|numeric',
            'stock' => 'required|numeric',
            'expired_date' => 'nullable|date'
        ]);

        // Upload image
        $image = $request->file('image');
        $fileName = $image->hashName();
        $image->storeAs('products', $fileName, 'public');

        // Save to DB
        $product = Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'image' => $fileName,
            'expired_date' => $request->expired_date,
            'purchase_price' => $request->purchase_price,
            'selling_price' => $request->selling_price,
            'stock' => $request->stock
        ]);

        if($product){
            return redirect()->route('admin.product.index')->with(['success' => 'Data Berhasil Disimpan!']);
        }else{
            return redirect()->route('admin.product.index')->with(['error' => 'Data Gagal Disimpan!']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::latest()->get();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'purchase_price' => 'required|numeric',
            'selling_price' => 'required|numeric',
            'stock' => 'required|numeric',
            'expired_date' => 'nullable|date'
        ]);

        // check if image is empty
        if($request->file('image') == '') {
            $product->update([
                'name' => $request->name,
                'category_id' => $request->category_id,
                'expired_date' => $request->expired_date,
                'purchase_price' => $request->purchase_price,
                'selling_price' => $request->selling_price,
                'stock' => $request->stock
            ]);
        } else {
            Storage::disk('local')->delete('public/products/'.basename($product->getRawOriginal('image')));

            // upload new image
            $image = $request->file('image');
            $fileName = $image->hashName();
            $image->storeAs('products', $fileName, 'public');

            // update with new image
            $product->update([
                'name' => $request->name,
                'category_id' => $request->category_id,
                'image' => $fileName,
                'expired_date' => $request->expired_date,
                'purchase_price' => $request->purchase_price,
                'selling_price' => $request->selling_price,
                'stock' => $request->stock
            ]);
        }

        if($product){
            return redirect()->route('admin.product.index')->with(['success' => 'Data Berhasil Diupdate!']);
        }else{
            return redirect()->route('admin.product.index')->with(['error' => 'Data Gagal Diupdate!']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        Storage::disk('local')->delete('public/products/'.basename($product->getRawOriginal('image')));
        $product->delete();

        if($product){
            return response()->json([
                'status' => 'success'
            ]);
        }else{
            return response()->json([
                'status' => 'error'
            ]);
        }
    }
}