<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Designation;
use App\Models\Employee;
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
        $user=new Employee();
        $user->fill([
            'name'=>'employee',
            'imei' => '45346548435454',
            'email'=>'pingki@dreamzinteractive.com',
            'phone' => '8958598878',
            'doj'=> '22-02-2022',
            'status'=>'1'
        ]);
        $user->headQuarter()->associate(Location ::where ('name','default Location')->first());

        $user->designation()->associate(Designation ::where ('name','default Designation')->first());
        $user->password=Hash::make('1234');
        $user->save();
    }
}
