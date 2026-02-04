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
        
        // Check if the user already exists to avoid duplication
        if (!User::where('email', 'admin@eduokul.com')->exists()) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@eduokul.com',
                'password' => Hash::make('admin123456CMD#'), // Default secure password
                'email_verified_at' => now(),
            ]);
        }
        
        $this->call([
        SettingSeeder::class,
        ContentSeeder::class,
         ]);
       
    }
}
