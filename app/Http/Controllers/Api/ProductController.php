<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /api/products
    public function index()
    {
        return Product::with('place')->get();
    }

    // GET /api/products/{id}
    public function show($id)
    {
        $product = Product::with('place')->find($id);
        if (!$product) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return $product;
    }

    // POST /api/products
    public function store(Request $request)
    {
        // validasi
        $validated = $request->validate([
            'place_id'  => 'required|exists:places,id',
            'name'      => 'required|string|max:255',
            'price'     => 'required|integer|min:0',
            'image_url' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $product = Product::create($validated);

        // kembalikan JSON + status 201
        return response()->json($product, 201);
    }

    // PUT /api/products/{id}
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'name'      => 'sometimes|required|string|max:255',
            'price'     => 'sometimes|required|integer|min:0',
            'image_url' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);

        return response()->json($product);
    }

    // DELETE /api/products/{id}
    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Deleted',
        ], 200); // atau 204 tanpa body juga boleh
    }
}
