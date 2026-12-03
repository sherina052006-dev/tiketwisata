<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'avatar',
        'password',
        'is_active',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class, 'manager_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function verifiedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }

    public function validatedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'validated_by');
    }

    public function ticketValidations(): HasMany
    {
        return $this->hasMany(TicketValidation::class, 'petugas_id');
    }

    public function dashboardRoute(): string
    {
        return match (true) {
            $this->hasRole('admin') => 'admin.dashboard',
            $this->hasRole('pengelola') => 'pengelola.dashboard',
            $this->hasRole('petugas') => 'petugas.dashboard',
            $this->hasRole('pelanggan') => 'pelanggan.dashboard',
            default => 'home',
        };
    }

    public function primaryRoleName(): string
    {
        return $this->getRoleNames()->first() ?? 'pelanggan';
    }

    public function primaryRoleLabel(): string
    {
        return match ($this->primaryRoleName()) {
            'admin' => 'Administrator',
            'pengelola' => 'Pengelola Wisata',
            'petugas' => 'Petugas Tiket',
            'pelanggan' => 'Pelanggan',
            default => 'Pengguna',
        };
    }
}
