<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CalendarEntry;
use App\Models\Clothing;

class CalendarEntryController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'year' => ['required', 'integer'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $year = $validated['year'];
        $month = $validated['month'];

        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-t', strtotime($startDate));

        $entries = CalendarEntry::where('user_id', $request->user()->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->with('clothes')
            ->get();

        return response()->json([
            'entries' => $entries,
        ]);
    }

    public function all(Request $request) 
    {
    $entries = CalendarEntry::with('clothes')
        ->where('user_id', $request->user()->id)
        ->get();

    return response()->json([
        'entries' => $entries,
    ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'date' => ['required', 'date'],
                'comment' => ['nullable', 'string', 'max:1000'],
                'clothing_ids' => ['required', 'array', 'min:1'],
                'clothing_ids.*' => ['required', 'integer', 'exists:clothing,id'],
            ],
            [
                'date.required' => 'Datums ir obligāts.',
                'clothing_ids.required' => 'Jāizvēlas vismaz viens apģērbs.',
                'clothing_ids.min' => 'Jāizvēlas vismaz viens apģērbs.',
                'clothing_ids.*.exists' => 'Izvēlētais apģērbs neeksistē.',
            ]
        );

        $userClothingIds = Clothing::where('user_id', $request->user()->id)
            ->whereIn('id', $validated['clothing_ids'])
            ->pluck('id')
            ->toArray();

        if (count($userClothingIds) !== count($validated['clothing_ids'])) {
            return response()->json([
                'message' => 'Kalendāram drīkst pievienot tikai savus apģērbus.',
            ], 403);
        }

        $entry = CalendarEntry::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'date' => $validated['date'],
            ],
            [
                'user_id' => $request->user()->id,
                'date' => $validated['date'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        $entry->clothes()->sync($validated['clothing_ids']);

        return response()->json([
            'message' => 'Apģērbi dienai veiksmīgi pievienoti',
            'entry' => $entry->load('clothes'),
        ]);
    }

    public function destroy(Request $request, CalendarEntry $entry)
    {
        if ($entry->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Nav piekļuves šim ierakstam.',
            ], 403);
        }

        $entry->delete();

        return response()->json([
            'message' => 'Kalendāra ieraksts izdzēsts',
        ]);
    }
}
