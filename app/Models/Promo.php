<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Promo extends Model
{
    use HasFactory;

    protected $table = 'promos';

    protected $fillable = [
        'title',
        'slug',
        'type',
        'description',
        'badge_text',
        'original_price',
        'promo_price',
        'discount_percent',
        'quota',
        'valid_from',
        'valid_until',
        'image',
        'is_active',
    ];

    protected $casts = [
        'original_price' => 'decimal:2',
        'promo_price' => 'decimal:2',
        'discount_percent' => 'integer',
        'quota' => 'integer',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Promo $promo) {
            if (empty($promo->slug)) {
                $promo->slug = static::generateUniqueSlug($promo->title);
            }
        });

        static::updating(function (Promo $promo) {
            if ($promo->isDirty('title') && !$promo->isDirty('slug')) {
                $promo->slug = static::generateUniqueSlug($promo->title, $promo->id);
            }
        });
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'promo';
        $slug = $baseSlug;
        $counter = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Scope data aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope pencarian berdasarkan judul, badge, atau deskripsi.
     */
    public function scopeSearch($query, ?string $keyword)
    {
        if (!$keyword) {
            return $query;
        }

        $term = '%' . trim($keyword) . '%';

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', $term)
              ->orWhere('badge_text', 'like', $term)
              ->orWhere('description', 'like', $term);
        });
    }

    /**
     * Harga efektif yang ditampilkan (promo_price jika ada, selain itu original_price).
     */
    public function getEffectivePriceAttribute(): float
    {
        if (!is_null($this->promo_price) && (float) $this->promo_price > 0) {
            return (float) $this->promo_price;
        }

        return (float) $this->original_price;
    }

    /**
     * URL gambar yang siap dipakai di Blade/API.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return asset('storage/' . ltrim($this->image, '/'));
    }
}