<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TABLES = ['food_items', 'categories', 'orders', 'inventory_transactions', 'audit_logs', 'users'];

    public function up(): void
    {
        $ownerId = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->where('roles.name', 'administrator')
            ->orderBy('users.id')
            ->value('users.id');

        $tenantId = DB::table('tenants')->insertGetId([
            'name' => 'Default Cafeteria',
            'slug' => 'default',
            'plan' => 'premium',
            'subscription_status' => 'active',
            'owner_user_id' => $ownerId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach (self::TABLES as $tableName) {
            DB::table($tableName)->whereNull('tenant_id')->update(['tenant_id' => $tenantId]);
        }
    }

    public function down(): void
    {
        $tenantId = DB::table('tenants')->where('slug', 'default')->value('id');

        if ($tenantId) {
            foreach (self::TABLES as $tableName) {
                DB::table($tableName)->where('tenant_id', $tenantId)->update(['tenant_id' => null]);
            }

            DB::table('tenants')->where('id', $tenantId)->delete();
        }
    }
};
