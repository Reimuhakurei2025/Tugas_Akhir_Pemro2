<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;


class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('NYAWITSPOT_ADMIN_EMAIL');
        $password = env('NYAWITSPOT_ADMIN_PASSWORD');

        if (empty($email) || empty($password)) {
            throw new RuntimeException(
                'Atur NYAWITSPOT_ADMIN_EMAIL dan ' .
                    'NYAWITSPOT_ADMIN_PASSWORD di file .env.'
            );
        }

        if (strlen($password) < 12) {
            throw new RuntimeException(
                'Password admin harus minimal 12 karakter.'
            );
        }

        $user = User::firstOrNew([
            'email' => $email,
        ]);

        $user->name = 'Administrator';
        $user->role = 'admin';

        // Jangan mengganti password akun yang sudah ada
        // setiap kali seeder dijalankan.
        if (! $user->exists) {
            $user->password = Hash::make($password);
        }

        $user->save();
    }
}
