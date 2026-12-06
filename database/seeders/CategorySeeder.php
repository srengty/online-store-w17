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
        if(Category::count()==0){
            //Category::factory(10)->create();
            Category::factory()->createMany([
                ['category'=>'Fashion'],
                ['category'=>'Beauty'],
                ['category'=>'Kitchen'],
                ['category'=>'Toys'],
                ['category'=>'PC & Accessories'],
                ['category'=>'Stationary'],
                ['category'=>'Women\'s day', 'available_from'=>'03.01', 'available_to'=>'03.10'],
                ['category'=>'Pchum Benh', 'available_from'=>'09.01', 'available_to'=>'10.30'],
                ['category'=>'New year', 'available_from'=>'04.01', 'available_to'=>'04.30'],
            ]);
        }
    }
}
