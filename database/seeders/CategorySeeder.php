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
        $categorySeed = [
            ['category_name' => 'Prestasi'],
            ['category_name' => 'Olahraga'],['category_name' => 'Event'],
            ['category_name' => 'Budaya']
        ];
        foreach ($categorySeed as $categoryData) {
            Category::create($categoryData);
        }
    }
}
