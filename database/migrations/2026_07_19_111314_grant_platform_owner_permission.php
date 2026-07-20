<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    /**
     * "platform.manage" is a standalone permission, deliberately NOT part of
     * PermissionSeeder::ROLE_PERMISSIONS — it must never be reachable via any
     * tenant's "administrator" role, only via a direct grant to the actual
     * product-owner account, since a tenant admin must never see other
     * tenants' billing.
     */
    public function up(): void
    {
        Permission::firstOrCreate(['name' => 'platform.manage', 'guard_name' => 'web']);

        $owner = User::where('email', 'madilabenson@gmail.com')->first();
        $owner?->givePermissionTo('platform.manage');
    }

    public function down(): void
    {
        $permission = Permission::where('name', 'platform.manage')->first();
        $permission?->delete();
    }
};
