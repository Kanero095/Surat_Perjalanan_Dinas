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
        $admin = User::updateOrCreate(
            ['email' => 'admin@spm.local'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
        );

        $admin->forceFill(['email_verified_at' => now()])->save();

        $user = User::updateOrCreate(
            ['email' => 'user@spm.local'],
            [
                'name' => 'Staf Keuangan',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ],
        );

        $user->forceFill(['email_verified_at' => now()])->save();
    }
}
