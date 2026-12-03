<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) config('services.admin.email', 'admin@dikky.dev');
        $password = (string) config('services.admin.password', '');

        if ($password === '') {
            if (app()->isProduction()) {
                throw new RuntimeException('Set ADMIN_PASSWORD in .env before seeding production.');
            }

            $password = 'ChangeMe-'.Str::lower(Str::random(10));
            $this->command?->warn("ADMIN_PASSWORD belum di-set. Password sementara: {$password}");
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Dikky Admin',
                'password' => Hash::make($password),
                'is_admin' => true,
            ]
        );
    }
}
