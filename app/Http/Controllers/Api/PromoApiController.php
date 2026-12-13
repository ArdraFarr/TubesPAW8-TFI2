<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromoApiController extends Controller
{
    /**
     * GET /api/promo
     * Menampilkan daftar tiket & promo aktif (mendukung query ?type=ticket|promo & ?q=...).
     */
    public function index(Request $request): JsonResponse
    {
        $type = $request->query('type');
        $search = $request->query('q');

        $promos = Promo::query()
            ->active()
            ->when($type && in_array($type, ['ticket', 'promo'], true), function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->search($search)
            ->latest()
            ->get()
            ->map(fn (Promo $promo) => $this->transformPromo($promo));

        return response()->json([
            'status' => 'success',
            'message' => 'Data tiket dan promo berhasil diambil.',
            'total' => $promos->count(),
            'data' => $promos,
        ], 200);
    }

    /**
     * GET /api/promo/{id}
     * Menampilkan detail satu tiket atau promo berdasarkan ID.
     */
    public function show($id): JsonResponse
    {
        $promo = Promo::find($id);

        if (!$promo) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tiket atau promo tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail tiket dan promo berhasil diambil.',
            'total' => 1,
            'data' => $this->transformPromo($promo),
        ], 200);
    }

    /**
     * Format atribut Promo untuk respons JSON yang konsisten.
     */
    protected function transformPromo(Promo $promo): array
    {
        return [
            'id' => $promo->id,
            'title' => $promo->title,
            'slug' => $promo->slug,
            'type' => $promo->type,
            'description' => $promo->description,
            'badge_text' => $promo->badge_text,
            'original_price' => (float) $promo->original_price,
            'promo_price' => !is_null($promo->promo_price) ? (float) $promo->promo_price : null,
            'effective_price' => $promo->effective_price,
            'discount_percent' => $promo->discount_percent,
            'quota' => $promo->quota,
            'valid_from' => $promo->valid_from?->format('Y-m-d'),
            'valid_until' => $promo->valid_until?->format('Y-m-d'),
            'image_url' => $promo->image_url,
            'is_active' => $promo->is_active,
            'created_at' => $promo->created_at?->toISOString(),
            'updated_at' => $promo->updated_at?->toISOString(),
        ];
    }
}