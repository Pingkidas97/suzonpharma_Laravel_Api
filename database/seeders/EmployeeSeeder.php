<?php

namespace Database\Seeders;

use App\Models\Deesignation;
use App\Models\Location;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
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
            'doj'=> '2022-02-22',
            'status'=>'1'
        ]);
        $user->headQuarter()->associate(Location::where ('name','default Location')->first());

        $user->designation()->associate(Deesignation::where ('name','default Designation')->first());
        $user->creator()->associate(User::where("name", "admin")->first());
        $user->password=Hash::make('Password For Pingki');
        $user->save();
    }
}
