<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       $this->call(SchoolDemoSeeder::class);

       $admin = Role::create(['name' => 'admin']);
       $teacher = Role::create(['name' => 'teacher']);
       $parent = Role::create(['name' => 'parent']);

       Permission::create(['name' => 'view attendance']);
       Permission::create(['name' => 'mark attendance']);
       Permission::create(['name' => 'view student attendance']);

       $admin->givePermissionTo(Permission::all());
       $teacher->givePermissionTo(['view attendance', 'mark attendance']);
       $parent->givePermissionTo(['view student attendance']);
    }
}
