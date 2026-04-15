<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class category_seed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['category' => 'Fiksi'],
            ['category' => 'Non-Fiksi'],
            ['category' => 'Sains'],
            ['category' => 'Teknologi'],
            ['category' => 'Sejarah'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
