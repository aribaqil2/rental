<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Akun admin awal. Idempotent: menjalankan ulang tidak menggandakan akun
     * dan tidak menimpa password yang sudah diganti pemiliknya.
     *
     * Login awal: admin@rental.test / password (segera ganti setelah login).
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@rental.test']);
        $admin->name = 'Admin Rental';
        $admin->is_admin = true;

        if (! $admin->exists) {
            $admin->password = Hash::make('password');
        }

        $admin->save();
    }
}
