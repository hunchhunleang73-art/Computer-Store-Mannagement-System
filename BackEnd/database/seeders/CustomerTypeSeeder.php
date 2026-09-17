<?php

namespace Database\Seeders;

use App\Models\CustomerType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Regular',
                'discount' => 0,
                'description' => 'Regular Customer'
            ],
            [
                'name' => 'Member',
                'discount' => 5,
                'description' => 'Member Customer'
            ],
            [
                'name' => 'VIP',
                'discount' => 10,
                'description' => 'VIP Customer'
            ],
            [
                'name' => 'Wholesale',
                'discount' => 15,
                'description' => 'Wholesale Customer'
            ],
        ];

        CustomerType::insert($types);

    }
}
