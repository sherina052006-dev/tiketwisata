<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketValidation extends Model
{
    public const RESULT_VALID = 'valid';
    public const RESULT_ALREADY_USED = 'already_used';
    public const RESULT_NOT_PAID = 'not_paid';
    public const RESULT_WRONG_DATE = 'wrong_date';
    public const RESULT_INVALID_CODE = 'invalid_code';
    public const RESULT_CANCELLED = 'cancelled';
    public const RESULT_EXPIRED = 'expired';

    protected $fillable = [
        'ticket_id',
        'scanned_code',
        'petugas_id',
        'result',
        'notes',
        'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'validated_at' => 'datetime',
        ];
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function resultLabel(): string
    {
        return match ($this->result) {
            self::RESULT_VALID => 'Valid & Digunakan',
            self::RESULT_ALREADY_USED => 'Sudah Pernah Digunakan',
            self::RESULT_NOT_PAID => 'Belum Dibayar',
            self::RESULT_WRONG_DATE => 'Tanggal Kunjungan Belum Tiba',
            self::RESULT_EXPIRED => 'Tiket Kedaluwarsa / Hangus',
            self::RESULT_INVALID_CODE => 'Kode / QR Tidak Valid',
            self::RESULT_CANCELLED => 'Tiket Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->result)),
        };
    }

    public function resultBadgeClass(): string
    {
        return match ($this->result) {
            self::RESULT_VALID => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::RESULT_ALREADY_USED => 'bg-amber-100 text-amber-800 border-amber-200',
            self::RESULT_NOT_PAID => 'bg-rose-100 text-rose-800 border-rose-200',
            self::RESULT_WRONG_DATE => 'bg-sky-100 text-sky-800 border-sky-200',
            self::RESULT_EXPIRED => 'bg-rose-100 text-rose-800 border-rose-200',
            self::RESULT_INVALID_CODE => 'bg-slate-200 text-slate-800 border-slate-300',
            self::RESULT_CANCELLED => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
