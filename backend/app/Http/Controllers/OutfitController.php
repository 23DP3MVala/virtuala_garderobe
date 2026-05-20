<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Outfit;
use App\Models\Clothing;

class OutfitController extends Controller
{
    public function index(Request $request)
    {
        $outfits = Outfit::where('user_id', $request->user()->id)
            ->with('clothes')
            ->latest()
            ->get();

        return response()->json([
            'outfits' => $outfits,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'clothing_ids' => ['required', 'array', 'min:1'],
            'clothing_ids.*' => ['required', 'integer', 'exists:clothing,id'],
        ]);

        $userClothingIds = Clothing::where('user_id', $request->user()->id)
            ->whereIn('id', $validated['clothing_ids'])
            ->pluck('id')
            ->toArray();

        if (count($userClothingIds) !== count($validated['clothing_ids'])) {
            return response()->json([
                'message' => 'Tērpā drīkst pievienot tikai savus apģērbus.',
            ], 403);
        }

        $outfit = Outfit::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
        ]);

        $outfit->clothes()->attach($validated['clothing_ids']);

        return response()->json([
            'message' => 'Tērps veiksmīgi izveidots',
            'outfit' => $outfit->load('clothes'),
        ], 201);
    }

    public function destroy(Request $request, Outfit $outfit)
    {
        if ($outfit->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json([
                'message' => 'Nav piekļuves šim tērpam.',
            ], 403);
        }

        $outfit->delete();

        return response()->json([
            'message' => 'Tērps izdzēsts',
        ]);
    }
}
