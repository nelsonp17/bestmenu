<?php

namespace Database\Seeders\Tenant;

use App\Enums\Role as EnumRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class RolePermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminRole = Role::where('name', 'Admin')->first();
        if ($adminRole) {
            $adminRole->syncPermissions(Permission::all());
        }

        $branchManager = Role::where('name', 'Branch Manager')->first();
        if ($branchManager) {
            $branchManagerPermissions = [
                'dashboard',
                'dining-tables',
                'dining-tables_create',
                'dining-tables_edit',
                'dining-tables_delete',
                'dining-tables_show',
                'stools',
                'stools_create',
                'stools_edit',
                'stools_delete',
                'stools_show',
//                'pos',
//                'pos-orders',
//                'online-orders',
//                'table-orders',
//                'push-notifications',
//                'push-notifications_create',
//                'push-notifications_edit',
//                'push-notifications_delete',
//                'push-notifications_show',
//                'messages',
//                'delivery-boys',
//                'delivery-boys_create',
//                'delivery-boys_edit',
//                'delivery-boys_delete',
//                'delivery-boys_show',
                'customers',
                'customers_create',
                'customers_edit',
                'customers_delete',
                'customers_show',
                'employees',
                'employees_create',
                'employees_edit',
                'employees_delete',
                'employees_show',
                // 'transactions',
                'sales-report'
            ];
            $permissions = Permission::whereIn('name', $branchManagerPermissions)->get();
            $branchManager->syncPermissions($permissions);
        }

//        $posOperatorManager = Role::where('name', 'POS Operator')->first();
//        if ($posOperatorManager) {
//            $posOperatorManagerPermissions = [
//                'dashboard',
//                'pos',
//                'pos-orders'
//            ];
//            $permissions = Permission::whereIn('name', $posOperatorManagerPermissions)->get();
//            $posOperatorManager->syncPermissions($permissions);
//        }
    }
}
