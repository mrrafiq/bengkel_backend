<?php

namespace Database\Seeders\Customer;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // add seeder data vehicle
        \DB::table('vehicles')->insert([
            
            [
                'user_id' => 1,
                'license_plate' => 'B 1234 CD',
                'brand' => 'Toyota',
                'type' => 'Sedan',
                'year' => 2020,
                'color' => 'White',
                'engine_number' => 'ENG1234567890',
                'chassis_number' => 'CHS1234567890',
            ],
            [
                'user_id' => 1,
                'license_plate' => 'B 5678 EF',
                'brand' => 'Honda',
                'type' => 'SUV',
                'year' => 2019,
                'color' => 'Black',
                'engine_number' => 'ENG0987654321',
                'chassis_number' => 'CHS0987654321',
            ],
            [
                'user_id' => 1,
                'license_plate' => 'D 4321 GH',
                'brand' => 'Suzuki',
                'type' => 'Hatchback',
                'year' => 2021,
                'color' => 'Red',
                'engine_number' => 'ENG1122334455',
                'chassis_number' => 'CHS1122334455',
            ],
            [
                'user_id' => 1,
                'license_plate' => 'D 8765 IJ',
                'brand' => 'Daihatsu',
                'type' => 'MPV',
                'year' => 2018,
                'color' => 'Blue',
                'engine_number' => 'ENG5544332211',
                'chassis_number' => 'CHS5544332211',
            ],
        ]);
    }
}
