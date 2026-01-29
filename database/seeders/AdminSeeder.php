<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo tài khoản admin
        User::create([
            'email' => 'thaivantai17@gmail.com',
            'password' => Hash::make('taitcvn2025'),
            'full_name' => 'Admin',
            'phone_number' => '0123456789',
            'role' => 'admin',
            'gender' => 'male',
            'address' => 'Hệ thống',
        ]);

        echo "✅ Tài khoản admin đã được tạo thành công!\n";
        echo "📧 Email: thaivantai17@gmail.com\n";
        echo "🔑 Password: taitcvn2025\n";
    }
}
