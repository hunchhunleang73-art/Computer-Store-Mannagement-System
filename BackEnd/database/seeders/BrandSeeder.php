<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
    [
        'name' => 'Dell',
        'description' => 'American technology company known for laptops, desktops, and enterprise solutions.'
    ],
    [
        'name' => 'HP',
        'description' => 'Leading manufacturer of personal computers, printers, and accessories.'
    ],
    [
        'name' => 'Lenovo',
        'description' => 'Global technology company famous for ThinkPad laptops and business computers.'
    ],
    [
        'name' => 'Asus',
        'description' => 'Computer hardware company specializing in gaming laptops, motherboards, and components.'
    ],
    [
        'name' => 'Acer',
        'description' => 'Taiwanese technology company producing laptops, desktops, monitors, and peripherals.'
    ],
    [
        'name' => 'MSI',
        'description' => 'Gaming-focused brand known for high-performance laptops, graphics cards, and motherboards.'
    ],
    [
        'name' => 'Apple',
        'description' => 'Technology company known for Mac computers, iPhones, and premium consumer electronics.'
    ],
];

        Brand::insert($brands);
    }
}
