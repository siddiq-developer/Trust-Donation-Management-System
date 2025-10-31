<?php
// namespace Database\Seeders;
// use App\Models\Admin;
// use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\Hash;

// class AdminSeeder extends Seeder
// {
//     public function run()
//     {
//         Admin::create([
//             'name' => 'Super Admin',
//             'email' => 'admin@example.com',
//             'password' => Hash::make('password123'),
//             'role' => 'admin'
//         ]);
//     }
// }


namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}

