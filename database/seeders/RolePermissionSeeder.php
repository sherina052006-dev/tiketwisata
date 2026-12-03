<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view admin dashboard',
            'manage users',
            'manage roles',
            'manage categories',
            'manage destinations',
            'manage bookings',
            'verify payments',
            'view reports',
            'manage settings',
            'view pengelola dashboard',
            'manage own destinations',
            'view own destination bookings',
            'view petugas dashboard',
            'validate tickets',
            'view pelanggan dashboard',
            'create bookings',
            'upload payment proof',
            'download tickets',
        ];

        foreach ($permissions as $perm) {
            Permission::query()->firstOrCreate([
                'name' => $perm,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::query()->firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        $pengelola = Role::query()->firstOrCreate(['name' => 'pengelola', 'guard_name' => 'web']);
        $pengelola->syncPermissions([
            'view pengelola dashboard',
            'manage own destinations',
            'view own destination bookings',
        ]);

        $petugas = Role::query()->firstOrCreate(['name' => 'petugas', 'guard_name' => 'web']);
        $petugas->syncPermissions([
            'view petugas dashboard',
            'validate tickets',
        ]);

        $pelanggan = Role::query()->firstOrCreate(['name' => 'pelanggan', 'guard_name' => 'web']);
        $pelanggan->syncPermissions([
            'view pelanggan dashboard',
            'create bookings',
            'upload payment proof',
            'download tickets',
        ]);
    }
}
