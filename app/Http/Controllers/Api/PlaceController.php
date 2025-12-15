<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function index()
    {
        return Place::all();
    }

    public function show($id)
    {
        $place = Place::with('products')->find($id);
        if (!$place) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return $place;
    }

    public function products($id)
    {
        $place = Place::find($id);
        if (!$place) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return $place->products;
    }

    // ================== CREATE (POST /api/places) ==================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'type'       => 'required|in:cafe,restaurant',
            'address'    => 'required|string',
            'open_hours' => 'nullable|string',
            'rating'     => 'nullable|numeric',
            'image_url'  => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $place = Place::create($validated);

        return response()->json($place, 201);
    }

    // ================== UPDATE (PUT /api/places/{id}) ==================
    public function update(Request $request, $id)
    {
        $place = Place::find($id);
        if (!$place) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'type'       => 'required|in:cafe,restaurant',
            'address'    => 'required|string',
            'open_hours' => 'nullable|string',
            'rating'     => 'nullable|numeric',
            'image_url'  => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $place->update($validated);

        return response()->json($place, 200);
    }

    // ================== DELETE (DELETE /api/places/{id}) ==================
    public function destroy($id)
    {
        $place = Place::find($id);
        if (!$place) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $place->delete();

        return response()->json(['message' => 'deleted'], 200);
    }
}
