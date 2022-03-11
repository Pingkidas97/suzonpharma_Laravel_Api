<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user=new User();
        $user->fill([
            'name'=>'admin',
            'email'=>'pingki@dreamzinteractive.com',
            'status'=>'1'
        ]);
        $user->role()->associate(Role ::where ('role_name','default role')->first());
        $user->password=Hash::make('1234');
        $user->save();
    }
}
