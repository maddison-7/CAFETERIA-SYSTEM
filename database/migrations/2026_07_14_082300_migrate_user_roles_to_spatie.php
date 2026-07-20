<?php

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new PermissionSeeder)->run();

        User::all()->each(function (User $user): void {
            $role = in_array($user->role, PermissionSeeder::ROLES, true) ? $user->role : 'cashier';

            if ($role !== $user->role) {
                logger()->warning("User #{$user->id} had invalid role '{$user->role}', assigned 'cashier' instead.");
            }

            $user->assignRole($role);
        });
    }

    public function down(): void
    {
        User::all()->each(fn (User $user) => $user->syncRoles([]));
    }
};
