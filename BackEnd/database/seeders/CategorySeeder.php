<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $categories = [
    [
        'name' => 'Laptop',
        'description' => 'Portable computers for personal, business, and gaming use.'
    ],
    [
        'name' => 'Desktop',
        'description' => 'Desktop computers and workstations for home and office.'
    ],
    [
        'name' => 'Monitor',
        'description' => 'Display screens for computers, gaming, and professional work.'
    ],
    [
        'name' => 'Keyboard',
        'description' => 'Input devices including mechanical and wireless keyboards.'
    ],
    [
        'name' => 'Mouse',
        'description' => 'Computer pointing devices for navigation and productivity.'
    ],
    [
        'name' => 'Accessories',
        'description' => 'Computer accessories such as cables, adapters, speakers, and more.'
    ],
];

        Category::insert($categories);
    }
}
