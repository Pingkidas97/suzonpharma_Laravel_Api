<?php

namespace Database\Seeders;

use App\Models\Fieldwork;
use Illuminate\Database\Seeder;

class PlanFieldworkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Fieldwork::create(
            [
                'work_id'=>10,
                'field'=>1,
                'count'=>1,
            ],
            [
                'work_id'=>1,
                'field'=>2,
                'count'=>1,
            ],
            [
                'work_id'=>2,
                'field'=>3,
                'count'=>1,
            ],
            [
                'work_id'=>11,
                'field'=>3,
                'count'=>1,
            ],
            [
                'work_id'=>3,
                'field'=>3,
                'count'=>2,
            ],
            [
                'work_id'=>6,
                'field'=>3,
                'count'=>1,
            ],
            [
                'work_id'=>8,
                'field'=>11,
                'count'=>1,
            ],
            [
                'work_id'=>5,
                'field'=>3,
                'count'=>1,
            ],
            [
                'work_id'=>8,
                'field'=>10,
                'count'=>1,
            ],


        );
    }
}
