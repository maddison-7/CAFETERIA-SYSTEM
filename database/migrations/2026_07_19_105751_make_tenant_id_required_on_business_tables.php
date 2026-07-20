<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TABLES = ['food_items', 'categories', 'orders', 'inventory_transactions', 'audit_logs', 'users'];

    public function up(): void
    {
        foreach (self::TABLES as $tableName) {
            DB::statement("ALTER TABLE `{$tableName}` MODIFY `tenant_id` BIGINT UNSIGNED NOT NULL");
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $tableName) {
            DB::statement("ALTER TABLE `{$tableName}` MODIFY `tenant_id` BIGINT UNSIGNED NULL");
        }
    }
};
