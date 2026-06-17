<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = [
            [
                'id' => 1,
                'country_id' => 1,
                'name' => 'North Chungcheong',
                'code' => '5'
            ],
            [
                'id' => 2,
                'country_id' => 1,
                'name' => 'Chungcheongnam-do',
                'code' => '17'
            ],
            [
                'id' => 3,
                'country_id' => 1,
                'name' => 'Daegu',
                'code' => '15'
            ],
            [
                'id' => 4,
                'country_id' => 2,
                'name' => 'Gujarat',
                'code' => 'GJ'
            ],
            [
                'id' => 5,
                'country_id' => 2,
                'name' => 'Goa',
                'code' => 'GOA'
            ]
        ];

        \DB::table('states')->insert($states);
    }
}
