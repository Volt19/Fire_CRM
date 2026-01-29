<?php
// database/seeders/UserSeeder.php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@crm.test',
            'password' => Hash::make('sadmin'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Sales Manager',
            'email' => 'manager@crm.test',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Sales Person',
            'email' => 'sales@crm.test',
            'password' => Hash::make('password'),
            'role' => 'sales',
            'email_verified_at' => now(),
        ]);
        User::create([
            'name' => 'viewer Person',
            'email' => 'viewer@crm.test',
            'password' => Hash::make('password'),
            'role' => 'viewer',
            'email_verified_at' => now(),
        ]);

        // Create multiple sales users
        User::factory(2)->create([
            'role' => 'sales'
        ]);
    }
}