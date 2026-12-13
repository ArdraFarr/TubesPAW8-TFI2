<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wahana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WahanaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $wahanas = Wahana::query()
            ->when($search, function ($query, $search) {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('tagline', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('tags', 'like', "%{$search}%");
            })
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.wahana.index', compact('wahanas', 'search'));
    }

    public function create()
    {
        return view('admin.wahana.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tags' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1228'],
        ], [
            'judul.required' => 'Judul wahana wajib diisi.',
            'deskripsi.required' => 'Deskripsi singkat wahana wajib diisi.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus WEBP, JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 1.2 MB (1228 KB).',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('wahana', 'public');
        }

        if (!empty($validated['tagline'])) {
            $validated['tagline'] = strtoupper(trim($validated['tagline']));
        }

        Wahana::create($validated);

        return redirect()
            ->route('admin.wahana.index')
            ->with('success', 'Data wahana & fasilitas berhasil ditambahkan.');
    }

    public function edit(Wahana $wahana)
    {
        return view('admin.wahana.edit', compact('wahana'));
    }

    public function update(Request $request, Wahana $wahana)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tags' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1228'],
        ], [
            'judul.required' => 'Judul wahana wajib diisi.',
            'deskripsi.required' => 'Deskripsi singkat wahana wajib diisi.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto harus WEBP, JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 1.2 MB (1228 KB).',
        ]);

        if ($request->hasFile('foto')) {
            if ($wahana->foto && Storage::disk('public')->exists($wahana->foto)) {
                Storage::disk('public')->delete($wahana->foto);
            }
            $validated['foto'] = $request->file('foto')->store('wahana', 'public');
        }

        if (!empty($validated['tagline'])) {
            $validated['tagline'] = strtoupper(trim($validated['tagline']));
        }

        $wahana->update($validated);

        return redirect()
            ->route('admin.wahana.index')
            ->with('success', 'Perubahan data wahana & fasilitas berhasil disimpan.');
    }

    public function destroy(Wahana $wahana)
    {
        if ($wahana->foto && Storage::disk('public')->exists($wahana->foto)) {
            Storage::disk('public')->delete($wahana->foto);
        }

        $wahana->delete();

        return redirect()
            ->route('admin.wahana.index')
            ->with('success', 'Data wahana & fasilitas berhasil dihapus.');
    }
}