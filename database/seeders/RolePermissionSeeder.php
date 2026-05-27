<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $features = ['providers', 'categories', 'products'];
        $actions = ['index', 'find', 'create', 'update', 'delete'];

        foreach ($features as $feature) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "$feature.$action"]);
            }
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $subRole = Role::firstOrCreate(['name' => 'sub']);

        $adminRole->givePermissionTo(Permission::all());

        foreach ($features as $feature) {
            $subRole->givePermissionTo(["$feature.index", "$feature.find"]);
        }
    }
}
