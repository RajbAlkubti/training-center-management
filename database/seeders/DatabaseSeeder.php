<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\Course; 
use App\Models\Category; 

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'phone' => '0000000000',
            'user_type' => 'admin',
            'password' =>Hash::make('123456789'),
        ]);

        User::factory()->create([
            'name' => 'Client User',
            'email' => 'client@client.com',
            'phone' => '1111111111',
            'user_type' => 'client',
            'password' => Hash::make('123456789'),
        ]);

        User::factory()->create([
            'name' => 'Instructor User',
            'email' => 'instructor@instructor.com',
            'phone' => '2222222222',
            'user_type' => 'instructor',
            'password' => Hash::make('123456789'),
        ]);

        Category::factory()->count(10)->create();
        Course::factory()->count(10)->create();
    }
}
