<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoController extends Controller
{
    /**
     * Display public catalog of active tickets and promos.
     */
    public function index(Request $request): View
    {
        $search = $request->input('q');
        $type = $request->input('type');

        $baseActiveQuery = Promo::query()
            ->active()
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhereDate('valid_until', '>=', now()->toDateString());
            });

        $items = (clone $baseActiveQuery)
            ->when($type && in_array($type, ['ticket', 'promo'], true), function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->search($search)
            ->orderByDesc('discount_percent')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $counts = [
            'all' => (clone $baseActiveQuery)->count(),
            'ticket' => (clone $baseActiveQuery)->where('type', 'ticket')->count(),
            'promo' => (clone $baseActiveQuery)->where('type', 'promo')->count(),
        ];

        return view('tiket-promo', compact('items', 'counts', 'search', 'type'));
    }
}