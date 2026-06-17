<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            [
                'id' => 1,
                'country_id' => 1,
                'state_id' => 1,
                'name' => 'North City',
            ],
            [
                'id' => 2,
                'country_id' => 1,
                'state_id' => 2,
                'name' => 'Chungcheongnam City',
            ],
            [
                'id' => 3,
                'country_id' => 1,
                'state_id' => 3,
                'name' => 'Daegu city',
            ],
            [
                'id' => 4,
                'country_id' => 2,
                'state_id' => 4,
                'name' => 'Gujarat',
            ],
            [
                'id' => 5,
                'country_id' => 2,
                'state_id' => 5,
                'name' => 'Goa'
            ]
        ];

        \DB::table('cities')->insert($cities);
    }
}
