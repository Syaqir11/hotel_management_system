<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class UserRolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::pluck('name')->toArray();

        if (empty($roles)) {
            $this->command->warn('No roles found. Skipping role assignment.');
            return;
        }

        User::all()->each(function ($user) use ($roles) {
            $user->syncRoles(
                collect($roles)->random()
            );
        });
    }
}
