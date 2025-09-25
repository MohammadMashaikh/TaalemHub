<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $role = Role::firstOrCreate(['name' => 'super-admin']);


        $admin = User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'first_name' => 'Mohammad',
                'last_name' => 'Ibrahim',
                'full_name' => 'Al-Mashaikh',
                'phone' => '+962789447358',
                'password' => bcrypt('12341234'),
                'status' => 'Active'
            ]
        );

        $admin->assignRole($role);
    }
}
