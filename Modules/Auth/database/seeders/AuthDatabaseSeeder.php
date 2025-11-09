<?php

namespace Modules\Auth\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Auth\Enums\RolesEnum;
use Modules\Auth\Models\User;
use Spatie\Permission\Models\Role;

class AuthDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect(RolesEnum::cases())
            ->map(fn ($role) => Role::updateOrCreate(['name' => $role]));
        $user = User::first();
        if ($user) {
            $user->assignRole(RolesEnum::SUPER_ADMIN);
        }
    }
}
