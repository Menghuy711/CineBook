<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ----- SUPER ADMIN -----
        $user = User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => 'superadmin123',
            ]
        );

        // Assign role and status directly
        $user->role = 'super_admin';
        $user->status = 'active';
        $user->save();
    }
}
