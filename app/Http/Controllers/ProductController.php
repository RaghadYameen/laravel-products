<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric'
    ]);

    Product::create([
        'name' => $request->name,
        'price' => $request->price
    ]);

    return redirect('/products');
}

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('edit', compact('product'));
    }

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric'
    ]);

    $product = Product::findOrFail($id);

    $product->update([
        'name' => $request->name,
        'price' => $request->price
    ]);

    return redirect('/products');
}

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect('/products');
    }
}