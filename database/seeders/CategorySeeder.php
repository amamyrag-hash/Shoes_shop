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
        Category::insert([
            [
               'name'=>'Shoes',
               'slug'=>'shoes'
            ],
            [
               'name'=>'T-Shirts',
               'slug'=>'t-shirts'
            ],
            [
                'name'=>'Pants',
                'slug'=>'pants'
            ]
        ]);
    }
}
