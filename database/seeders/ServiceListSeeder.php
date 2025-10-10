<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('service_lists')->insert([
            [
                'name' => 'Oil Change',
                'description' => 'Complete oil change service using high-quality oil.',
                'price' => 75.00,
            ],
            [
                'name' => 'Brake Inspection',
                'description' => 'Comprehensive brake system inspection and report.',
                'price' => 40.00,
            ],
            [
                'name' => 'Tire Rotation',
                'description' => 'Professional tire rotation to ensure even wear.',
                'price' => 30.00,
            ],
            [
                'name' => 'Battery Check',
                'description' => 'Thorough battery performance check and maintenance.',
                'price' => 25.00,
            ],
            [
                'name' => 'Engine Tune-Up',
                'description' => 'Full engine tune-up for optimal performance.',
                'price' => 150.00,
            ],
        ]);
    }
}
