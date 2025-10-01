<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create role
        try {
            $superadmin = Role::create(['name' => 'superadmin']);
            $admin = Role::create(['name' => 'admin']);
            $operator = Role::create(['name' => 'operator']);
            $supervisor = Role::create(['name' => 'supervisor']);
            $engineer = Role::create(['name' => 'engineer']);
            $client = Role::create(['name' => 'client', 'guard_name' => 'mobile']);
        } catch (\Throwable $th) {
            throw $th;
        }
        

        // create permission
        $actions = [
            'add',
            'read',
            'edit',
            'delete'
        ];

        $features = [
            'user',
            'role',
            'permission',
            'product',
            'progress',
            'order',
            'payment',
            'report',
            'setting'
        ];

        try {
            foreach ($actions as $action) {
                foreach ($features as $feature) {
                    Permission::create(['name' => $action . '_' . $feature]);
                }
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
