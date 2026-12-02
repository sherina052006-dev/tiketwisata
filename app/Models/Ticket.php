<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_USED = 'used';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'booking_id',
        'ticket_code',
        'validation_token',
        'visit_date',
        'quantity',
        'status',
        'issued_at',
        'validated_at',
        'validated_by',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'quantity' => 'integer',
            'issued_at' => 'datetime',
            'validated_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function validations(): HasMany
    {
        return $this->hasMany(TicketValidation::class)->latest('validated_at');
    }

    public function signature(): string
    {
        return substr(hash_hmac('sha256', $this->ticket_code.'|'.$this->validation_token, (string) config('app.key')), 0, 20);
    }

    public function qrPayload(): string
    {
        return 'WK1|'.$this->ticket_code.'|'.$this->signature();
    }

    public function isExpired(): bool
    {
        if ($this->status === self::STATUS_EXPIRED) {
            return true;
        }

        return $this->status === self::STATUS_ACTIVE && $this->visit_date->isPast() && ! $this->visit_date->isToday();
    }

    public function statusLabel(): string
    {
        if ($this->isExpired()) {
            return 'Kedaluwarsa / Hangus';
        }

        return match ($this->status) {
            self::STATUS_ACTIVE => 'Aktif (Belum Digunakan)',
            self::STATUS_USED => 'Sudah Digunakan',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_EXPIRED => 'Kedaluwarsa / Hangus',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        if ($this->isExpired()) {
            return 'bg-rose-100 text-rose-800 border-rose-200';
        }

        return match ($this->status) {
            self::STATUS_ACTIVE => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_USED => 'bg-slate-200 text-slate-800 border-slate-300',
            self::STATUS_CANCELLED => 'bg-rose-100 text-rose-800 border-rose-200',
            self::STATUS_EXPIRED => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
