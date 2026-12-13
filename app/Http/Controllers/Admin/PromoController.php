<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromoController extends Controller
{
    /**
     * Display a listing of promos & tickets with search and filter.
     */
    public function index(Request $request): View
    {
        $search = $request->input('q');
        $type = $request->input('type');

        $promos = Promo::query()
            ->when($type && in_array($type, ['ticket', 'promo'], true), function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Promo::count(),
            'tickets' => Promo::where('type', 'ticket')->count(),
            'promos' => Promo::where('type', 'promo')->count(),
            'active' => Promo::where('is_active', true)->count(),
        ];

        return view('admin.promo.index', compact('promos', 'stats', 'search', 'type'));
    }

    /**
     * Show the form for creating a new promo/ticket.
     */
    public function create(): View
    {
        return view('admin.promo.create');
    }

    /**
     * Store a newly created promo/ticket in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePromo($request);
        $validated = $this->syncPromoPrice($request, $validated);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['slug'] = Promo::generateUniqueSlug($validated['title']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('promos', 'public');
        }

        Promo::create($validated);

        return redirect()
            ->route('admin.promo.index')
            ->with('success', 'Data tiket/promo berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified promo/ticket.
     */
    public function edit(Promo $promo): View
    {
        return view('admin.promo.edit', compact('promo'));
    }

    /**
     * Update the specified promo/ticket in storage.
     */
    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $validated = $this->validatePromo($request, $promo->id);
        $validated = $this->syncPromoPrice($request, $validated);

        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['title'] !== $promo->title) {
            $validated['slug'] = Promo::generateUniqueSlug($validated['title'], $promo->id);
        }

        if ($request->hasFile('image')) {
            if ($promo->image && !str_starts_with($promo->image, 'http')) {
                Storage::disk('public')->delete($promo->image);
            }
            $validated['image'] = $request->file('image')->store('promos', 'public');
        }

        $promo->update($validated);

        return redirect()
            ->route('admin.promo.index')
            ->with('success', 'Data tiket/promo berhasil diperbarui.');
    }

    /**
     * Remove the specified promo/ticket from storage.
     */
    public function destroy(Promo $promo): RedirectResponse
    {
        if ($promo->image && !str_starts_with($promo->image, 'http')) {
            Storage::disk('public')->delete($promo->image);
        }

        $promo->delete();

        return redirect()
            ->route('admin.promo.index')
            ->with('success', 'Data tiket/promo berhasil dihapus.');
    }

    /**
     * Sinkronisasi promo_price agar selalu mengikuti original_price & discount_percent.
     */
    protected function syncPromoPrice(Request $request, array $validated): array
    {
        if ($request->filled('promo_price')) {
            return $validated;
        }

        $originalPrice = (float) ($validated['original_price'] ?? 0);
        $discountPercent = (int) ($validated['discount_percent'] ?? 0);

        if ($originalPrice > 0 && $discountPercent > 0) {
            $validated['promo_price'] = round($originalPrice - ($originalPrice * ($discountPercent / 100)));
        } else {
            $validated['promo_price'] = null;
        }

        return $validated;
    }

    /**
     * Server-side validation rules for store & update.
     */
    protected function validatePromo(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(['ticket', 'promo'])],
            'description' => ['nullable', 'string', 'max:2000'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'original_price' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'promo_price' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999.99',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value !== null && $value !== '' && is_numeric($value) && is_numeric($request->input('original_price'))) {
                        if ((float) $value > (float) $request->input('original_price')) {
                            $fail('Harga promo tidak boleh melebihi harga normal.');
                        }
                    }
                },
            ],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'quota' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul tiket/promo wajib diisi.',
            'title.max' => 'Judul maksimal 150 karakter.',
            'type.required' => 'Jenis data wajib dipilih.',
            'type.in' => 'Jenis data harus berupa Tiket atau Promo.',
            'original_price.required' => 'Harga normal wajib diisi.',
            'original_price.numeric' => 'Harga normal harus berupa angka.',
            'original_price.min' => 'Harga normal tidak boleh kurang dari 0.',
            'promo_price.numeric' => 'Harga promo harus berupa angka.',
            'promo_price.min' => 'Harga promo tidak boleh kurang dari 0.',
            'discount_percent.integer' => 'Diskon (%) harus berupa bilangan bulat.',
            'discount_percent.min' => 'Diskon minimal 0%.',
            'discount_percent.max' => 'Diskon maksimal 100%.',
            'quota.integer' => 'Kuota harus berupa bilangan bulat.',
            'quota.min' => 'Kuota tidak boleh kurang dari 0.',
            'valid_from.date' => 'Tanggal mulai berlaku tidak valid.',
            'valid_until.date' => 'Tanggal berakhir tidak valid.',
            'valid_until.after_or_equal' => 'Tanggal berakhir harus sama dengan atau setelah tanggal mulai.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);
    }
}