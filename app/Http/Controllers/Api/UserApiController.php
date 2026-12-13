<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserApiController extends Controller
{
    public function index(): JsonResponse
    {
        $users = User::query()
            ->select('id', 'name', 'email', 'role', 'created_at', 'updated_at')
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar akun admin berhasil diambil.',
            'total' => $users->count(),
            'data' => $users,
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $user = User::query()
            ->select('id', 'name', 'email', 'role', 'created_at', 'updated_at')
            ->find($id);

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun admin tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail akun admin berhasil diambil.',
            'data' => $user,
        ], 200);
    }
}