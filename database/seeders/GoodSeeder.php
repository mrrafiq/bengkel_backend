<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Spare parts', 'description' => 'Spare parts for vehicles'],
            ['name' => 'Consumables', 'description' => 'Consumable products'],
            ['name' => 'Tools and Equipments', 'description' => 'Tools and equipments for repair and maintenance'],
            ['name' => 'Accessories', 'description' => 'Vehicle accessories'],
            ['name' => 'Safety and Workshop Supply', 'description' => 'Safety and workshop supplies'],
            ['name' => 'Administrative', 'description' => 'Administrative supplies'],
        ]);

        DB::table('goods')->insert([
            [
                'name' => 'Brake Pads',
                'description' => 'High-quality brake pads for various vehicle models.',
                'price' => 50.00,
                'stock' => 100,
                'sku' => 'BP-001',
                'category_id' => 1,
                'image_url' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Engine Oil',
                'description' => 'Premium engine oil for optimal engine performance.',
                'price' => 30.00,
                'stock' => 200,
                'sku' => 'EO-001',
                'category_id' => 2,
                'image_url' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Wrench Set',
                'description' => 'Durable wrench set for various repair tasks.',
                'price' => 75.00,
                'stock' => 50,
                'sku' => 'WS-001',
                'category_id' => 3,
                'image_url' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Car Cover',
                'description' => 'Protective car cover for all weather conditions.',
                'price' => 40.00,
                'stock' => 80,
                'sku' => 'CC-001',
                'category_id' => 4,
                'image_url' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Safety Gloves',
                'description' => 'High-quality safety gloves for workshop use.',
                'price' => 15.00,
                'stock' => 150,
                'sku' => 'SG-001',
                'category_id' => 5,
                'image_url' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Invoice Book',
                'description' => 'Professional invoice book for administrative tasks.',
                'price' => 10.00,
                'stock' => 300,
                'sku' => 'IB-001',
                'category_id' => 6,
                'image_url' => null,
                'is_active' => true,
            ],
        ]);
    }
}
