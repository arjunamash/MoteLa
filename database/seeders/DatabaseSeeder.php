<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('Admin12345!'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        $user = User::create([
            'name' => 'User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('User12345!'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);
        if($user->role === 'user'){
            $user->saldo()->create([
                'jumlah' => '100000'
            ]);
        }
    }
}
