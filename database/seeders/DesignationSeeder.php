<?php

namespace Database\Seeders;
use App\Models\Deesignation;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Deesignation::create([
            'name'=>'default Designation',
        ]);
    }
}
