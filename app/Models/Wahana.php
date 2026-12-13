<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Wahana extends Model
{
    protected $fillable = [
        'judul',
        'tagline',
        'deskripsi',
        'foto',
        'tags',
    ];

    protected function fotoUrl(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if (blank($this->foto)) {
                    return asset('images/hero.jpg');
                }

                if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
                    return $this->foto;
                }

                $cleanPath = ltrim($this->foto, '/');

                if (str_starts_with($cleanPath, 'storage/')) {
                    return asset($cleanPath);
                }

                if (Storage::disk('public')->exists($cleanPath)) {
                    return Storage::url($cleanPath);
                }

                return asset($cleanPath);
            }
        );
    }

    protected function tagsList(): Attribute
    {
        return Attribute::make(
            get: function (): array {
                if (is_array($this->tags)) {
                    return array_values(array_filter(array_map('trim', $this->tags)));
                }

                if (blank($this->tags)) {
                    return [];
                }

                return array_values(array_filter(
                    array_map('trim', explode(',', (string) $this->tags)),
                    static fn (string $tag): bool => $tag !== ''
                ));
            }
        );
    }
}