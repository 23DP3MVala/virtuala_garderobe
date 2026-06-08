<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Clothing;

class ClothingController extends Controller
{
    public function index(Request $request)
    {
        $clothes = Clothing::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'clothes' => $clothes,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg,webp'],
            'category' => ['required', 'string', 'max:255'],
            'colors' => ['required', 'array', 'min:1'],
            'colors.*' => ['required', 'string', 'max:100'],
            'material' => ['nullable', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'season' => ['nullable', 'string', 'max:255'],
            'purchase_date' => ['nullable', 'date'],
        ],
        [
            'image.image' => 'Augšupielādētais fails nav attēls.',
            'image.mimes' => 'Augšupielādētājam failam jābūt JPEG, PNG, JPG vai WEBP formātā.',
            'image.max' => 'Attēla izmērs nedrīkst pārsniegt 2MB.',
            'category.required' => 'Kategorija ir obligāta.',
            'colors.required' => 'Jānorāda vismaz viena krāsa.',
            'colors.array' => 'Krāsai jābūt norādītai pareizā formātā.',
            'purchase_date.date' => 'Iegādes datumam jābūt derīgam.',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('clothing-images', 'public');
        }

        $clothing = Clothing::create([
            'user_id' => $request->user()->id,
            'image' => $imagePath,
            'category' => $validated['category'],
            'colors' => $validated['colors'],
            'material' => $validated['material'] ?? null,
            'brand' => $validated['brand'] ?? null,
            'season' => $validated['season'] ?? null,
            'purchase_date' => $validated['purchase_date'] ?? null,
        ]);

        return response()->json([
            'message' => 'Apģērbs veiksmīgi pievienots',
            'clothing' => $clothing,
            'debug' => [
                'image_path' => $imagePath,
                'storage_exists' => $imagePath ? \Illuminate\Support\Facades\Storage::disk('public')->exists($imagePath) : false,
                'absolute_path' => $imagePath ? storage_path('app/public/' . $imagePath) : null,
                'file_exists' => $imagePath ? file_exists(storage_path('app/public/' . $imagePath)) : false,
                'url' => $imagePath ? asset('storage/' . $imagePath) : null,
            ],
        ], 201);    
    }

    public function destroy(Request $request, Clothing $clothing)
    {
        if ($clothing->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Nav piekļuves tiesību.',
            ], 403);
        }

        $clothing->delete();

        return response()->json([
            'message' => 'Apģērbs izdzēsts',
        ]);
    }
}
