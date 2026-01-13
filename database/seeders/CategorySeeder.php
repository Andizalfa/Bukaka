<?php

namespace Database\Seeders;

use App\Models\Category;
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
                'name' => 'Steel Tower',
                'description' => 'Steel tower structures and components'
            ],
            [
                'name' => 'Passenger Boarding Bridge',
                'description' => 'Passenger boarding bridge equipment and parts'
            ],
            [
                'name' => 'Steel Bridge',
                'description' => 'Steel bridge structures and components'
            ],
            [
                'name' => 'Oil & Gas Equipment',
                'description' => 'Oil and gas industry equipment and tools'
            ],
            [
                'name' => 'Road Construction Equipment',
                'description' => 'Road construction machinery and equipment'
            ],
            [
                'name' => 'Offshore Maintenance and Services',
                'description' => 'Offshore maintenance tools and service equipment'
            ],
            [
                'name' => 'Special Purpose Vehicle',
                'description' => 'Special purpose vehicles and components'
            ],
            [
                'name' => 'Galvanizing',
                'description' => 'Galvanizing materials and equipment'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
