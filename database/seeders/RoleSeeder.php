<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::insert([
            [
                'name' => 'admin',
                'guard_name' => 'web',
                'role_desc' => 'Can do anything',
                'role_title' => 'Admin',
            ],
            [
                'name' => 'staff',
                'guard_name' => 'web',
                'role_desc' => 'Handle basic thing',
                'role_title' => 'Staff',
            ],
            [
                'name' => 'user',
                'guard_name' => 'web',
                'role_desc' => 'Book room',
                'role_title' => 'User',
            ],
        ]);
    }
}
