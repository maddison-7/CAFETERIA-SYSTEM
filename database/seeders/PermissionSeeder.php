<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public const ROLES = ['customer', 'cashier', 'storekeeper', 'manager', 'administrator'];

    public const PERMISSIONS = [
        'foods.view', 'foods.manage',
        'inventory.view', 'inventory.manage',
        'orders.view', 'orders.confirm',
        'payments.view',
        'reports.view',
        'users.manage',
        'coupons.manage',
        'meal_plans.manage',
    ];

    public const ROLE_PERMISSIONS = [
        'customer' => [],
        'cashier' => ['orders.view', 'orders.confirm', 'payments.view'],
        'storekeeper' => ['foods.view', 'foods.manage', 'inventory.view', 'inventory.manage'],
        'manager' => ['foods.view', 'orders.view', 'orders.confirm', 'payments.view', 'reports.view', 'coupons.manage', 'meal_plans.manage'],
        'administrator' => ['*'],
    ];

    public function run(): void
    {
        foreach (self::PERMISSIONS as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        foreach (self::ROLES as $roleName) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

            $assigned = self::ROLE_PERMISSIONS[$roleName] === ['*']
                ? self::PERMISSIONS
                : self::ROLE_PERMISSIONS[$roleName];

            $role->syncPermissions($assigned);
        }
    }
}
