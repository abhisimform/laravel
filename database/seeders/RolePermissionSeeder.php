<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::create(['name' => 'create posts']);
        Permission::create(['name' => 'edit posts']);
        Permission::create(['name' => 'delete posts']);

        $admin = Role::create(['name' => 'admin']);
        $editor = Role::create(['name' => 'editor']);

        $admin->givePermissionTo(Permission::all());

        $editor->givePermissionTo([
            'create posts',
            'edit posts'
        ]);
    }
}
