<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Romance'
        ]);

        Category::create([
            'name' => 'Mystery & Crime'
        ]);

        Category::create([
            'name' => 'Horror'
        ]);

        Category::create([
            'name' => 'Science Fiction (Sci-Fi)'
        ]);

        Category::create([
            'name' => 'Fantasy'
        ]);

        Category::create([
            'name' => 'Dystopian'
        ]);

        Category::create([
            'name' => 'Magical Realism'
        ]);

        Category::create([
            'name' => 'Graphic Novels/Comics'
        ]);

        Category::create([
            'name' => 'Biography/Memoir'
        ]);
    }
}
