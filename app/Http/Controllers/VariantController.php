<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Variant;
use Illuminate\Http\Request;

class VariantController extends Controller
{
    public function create(Product $product)
    {
        return view('variant.form', [
            'product' => $product,
            'title' => 'Tambah Varian'
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'processor' => 'required',
            'memory' => 'required',
            'storage' => 'required',
        ]);

        $product->variants()->create($validated);

        return redirect()->route('products.index')->with('success', 'Varian berhasil ditambahkan');
    }
}
