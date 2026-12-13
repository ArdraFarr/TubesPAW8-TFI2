<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wahana;
use Illuminate\Http\JsonResponse;

class WahanaApiController extends Controller
{
    public function index(): JsonResponse
    {
        $wahanas = Wahana::latest()->get()->map(fn (Wahana $wahana) => $this->formatWahana($wahana));

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar wahana dan fasilitas berhasil diambil.',
            'total' => $wahanas->count(),
            'data' => $wahanas,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $wahana = Wahana::find($id);

        if (!$wahana) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data wahana tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail wahana dan fasilitas berhasil diambil.',
            'data' => $this->formatWahana($wahana),
        ]);
    }

    private function formatWahana(Wahana $wahana): array
    {
        return [
            'id' => $wahana->id,
            'judul' => $wahana->judul,
            'tagline' => $wahana->tagline,
            'deskripsi' => $wahana->deskripsi,
            'foto' => $wahana->foto,
            'foto_url' => url($wahana->foto_url),
            'tags' => $wahana->tags_list,
            'created_at' => $wahana->created_at,
            'updated_at' => $wahana->updated_at,
        ];
    }
}