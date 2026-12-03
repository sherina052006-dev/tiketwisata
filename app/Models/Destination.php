<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Destination extends Model
{
    protected $fillable = [
        'category_id',
        'province_id',
        'manager_id',
        'name',
        'slug',
        'location',
        'address',
        'description',
        'facilities',
        'ticket_price',
        'daily_quota',
        'opening_hours',
        'image',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'ticket_price' => 'integer',
            'daily_quota' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(DestinationImage::class)->orderBy('sort_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeFilterByProvince(Builder $query, ?string $province): Builder
    {
        if (! $province) {
            return $query;
        }

        return $query->whereHas('province', function (Builder $provinceQuery) use ($province) {
            $provinceQuery->where('slug', $province)
                ->orWhere('name', $province);
        });
    }

    public function bookedQuantityForDate(string $date): int
    {
        return (int) $this->bookings()
            ->whereDate('visit_date', $date)
            ->whereNotIn('status', [Booking::STATUS_CANCELLED, Booking::STATUS_REJECTED])
            ->sum('quantity');
    }

    public function remainingQuotaForDate(string $date): int
    {
        return max(0, $this->daily_quota - $this->bookedQuantityForDate($date));
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp '.number_format($this->ticket_price, 0, ',', '.');
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('images/destinations/placeholder.svg');
        }

        if (Str::startsWith($this->image, ['http://', 'https://', '/'])) {
            return $this->image;
        }

        if (Str::startsWith($this->image, 'images/')) {
            return asset($this->image);
        }

        return Storage::disk('public')->url($this->image);
    }
}
