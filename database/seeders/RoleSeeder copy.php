<?php

namespace Database\Seeders;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::create([
            'role_name'=>'default role',
            'manage_employee'=>1,
            'view_reports'=>1,
            'create_emp_role'=>1,
            'create_admin_role'=>1,
        ]);
    }
}
