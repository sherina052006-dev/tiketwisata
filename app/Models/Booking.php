<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_AWAITING_VERIFICATION = 'awaiting_verification';
    public const STATUS_PAID = 'paid';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'booking_code',
        'user_id',
        'destination_id',
        'visit_date',
        'quantity',
        'unit_price',
        'total_amount',
        'visitor_name',
        'visitor_email',
        'visitor_phone',
        'notes',
        'status',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'total_amount' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function ticket(): HasOne
    {
        return $this->hasOne(Ticket::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp '.number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return 'Rp '.number_format($this->unit_price, 0, ',', '.');
    }

    public function isExpired(): bool
    {
        if ($this->status === self::STATUS_EXPIRED) {
            return true;
        }

        return $this->status === self::STATUS_PAID && $this->visit_date->isPast() && ! $this->visit_date->isToday();
    }

    public function statusLabel(): string
    {
        if ($this->isExpired()) {
            return 'Kedaluwarsa / Hangus';
        }

        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT => 'Menunggu Pembayaran',
            self::STATUS_AWAITING_VERIFICATION => 'Menunggu Verifikasi',
            self::STATUS_PAID => 'Lunas / Tiket Aktif',
            self::STATUS_REJECTED => 'Pembayaran Ditolak',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_COMPLETED => 'Selesai Digunakan',
            self::STATUS_EXPIRED => 'Kedaluwarsa / Hangus',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function statusBadgeClass(): string
    {
        if ($this->isExpired()) {
            return 'bg-rose-100 text-rose-800 border-rose-200';
        }

        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT => 'bg-amber-100 text-amber-800 border-amber-200',
            self::STATUS_AWAITING_VERIFICATION => 'bg-sky-100 text-sky-800 border-sky-200',
            self::STATUS_PAID => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_REJECTED => 'bg-rose-100 text-rose-800 border-rose-200',
            self::STATUS_CANCELLED => 'bg-slate-100 text-slate-700 border-slate-200',
            self::STATUS_COMPLETED => 'bg-teal-100 text-teal-800 border-teal-200',
            self::STATUS_EXPIRED => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function canUploadProof(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING_PAYMENT, self::STATUS_REJECTED], true);
    }

    public function canCancel(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING_PAYMENT, self::STATUS_REJECTED], true);
    }

    public function canDownloadTicket(): bool
    {
        return in_array($this->status, [self::STATUS_PAID, self::STATUS_COMPLETED, self::STATUS_EXPIRED], true) && $this->ticket !== null;
    }
}
