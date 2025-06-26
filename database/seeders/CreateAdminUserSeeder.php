<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $user1 = User::create([
            'contact_book_id' => 1,
            'email' => 'kabir.swe@gmail.com',
            'password' => bcrypt('111Ron35177@'),
        ]);
        $user2 = User::create([
            'contact_book_id' => 2,
            'email' => 'gmzesan7767@gmail.com',
            'password' => bcrypt('12345678aA'),
        ]);
        // $developer = User::create([
        //     'name' => 'Developer',
        //     'email' => 'developer@gmail.com',
        //     'password' => bcrypt('developer@12345'),
        // ]);
        $admin1 = User::create([
            'contact_book_id' => 3,
            'email' => 'albayanserviceqa@gmail.com',
            'password' => bcrypt('albayan24'),
        ]);
        $admin2 = User::create([
            'contact_book_id' => 4,
            'email' => 'belal000bd@gmail.com',
            'password' => '$2y$12$K5ko4wXxBTRF0BX9dh7GK.HZo9JO10rw8oSwEcdd2CaYAOvIwF2HO',
        ]);

        $permissions = Permission::pluck('id','name')->all();
        // $permissionsDeveloper = Permission::whereNotIn('name', ['role-list', 'role-create', 'role-edit', 'role-delete'])->pluck('id','name')->all();
        $permissionsAdmin = Permission::whereNotIn('name', ['client_type-list', 'client_type-create', 'client_type-edit', 'client_type-delete', 'service-category-list', 'service-category-create', 'service-category-edit', 'service-category-delete', 'theme-list', 'theme-create', 'theme-edit', 'theme-delete', 'flight-list', 'flight-create', 'flight-edit', 'flight-delete', 'commontype-list', 'commontype-create', 'commontype-edit', 'commontype-delete','role-list', 'role-create', 'role-edit', 'role-delete'])->pluck('id','name')->all();

        $user1->assignRole('superadmin');
        $user2->assignRole('superadmin');
        // $developer->assignRole('developer');
        $admin1->assignRole('admin');
        $admin2->assignRole('admin');


        // superadmin
        $superAdminRole = Role::findByName('superadmin');
        $superAdminRole->givePermissionTo($permissions);
        // developer
        // $developerRole = Role::findByName('developer');
        // $developerRole->givePermissionTo($permissionsDeveloper);
        // admin
        $adminRole = Role::findByName('admin');
        $adminRole->givePermissionTo($permissionsAdmin);

    }
}
