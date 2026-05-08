<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StockController extends Controller
{
    public function apiStocks()
    {
        $stocks = Stock::all();
        return response()->json($stocks);
    }

    public function index()
    {
        $stocks = Stock::orderBy('name')->paginate(15);
        return view('stocks.index', compact('stocks'));
    }

    public function create()
    {
        return view('stocks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'expired' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('stocks', 'public');
            $data['image'] = $path;
        }

        Stock::create($data);

        return redirect()->route('stocks.index')->with('success', 'Data stok berhasil ditambahkan.');
    }

    public function show(Stock $stock)
    {
        return view('stocks.show', compact('stock'));
    }

    public function edit(Stock $stock)
    {
        return view('stocks.edit', compact('stock'));
    }

    public function update(Request $request, Stock $stock)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'expired' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // delete old if exists
            if ($stock->image && Storage::disk('public')->exists($stock->image)) {
                Storage::disk('public')->delete($stock->image);
            }
            $path = $request->file('image')->store('stocks', 'public');
            $data['image'] = $path;
        }

        $stock->update($data);

        return redirect()->route('stocks.index')->with('success', 'Data stok berhasil diperbarui.');
    }

    public function destroy(Stock $stock)
    {
        if ($stock->image && Storage::disk('public')->exists($stock->image)) {
            Storage::disk('public')->delete($stock->image);
        }
        $stock->delete();

        return redirect()->route('stocks.index')->with('success', 'Data stok berhasil dihapus.');
    }

    // Helper method untuk save base64 image
    private function saveBase64Image($base64String)
    {
        if (!$base64String || !str_contains($base64String, 'base64,')) {
            return null;
        }

        try {
            // Extract base64 data
            $image = str_replace('data:image/', '', $base64String);
            $image = explode(';base64,', $image);
            $imageType = $image[0];
            $imageData = base64_decode($image[1]);

            // Generate unique filename
            $filename = uniqid() . '.' . $imageType;

            // Save to storage/app/public/stocks
            $path = 'stocks/' . $filename;
            Storage::disk('public')->put($path, $imageData);

            return $path;
        } catch (\Exception $e) {
            return null;
        }
    }
}
