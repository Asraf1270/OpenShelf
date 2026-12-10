<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (Category::DEFAULT_CATEGORIES as $index => $name) {
            Category::query()->firstOrCreate(
                ['name' => $name],
                [
                    'slug' => Category::generateUniqueSlug($name),
                    'is_active' => true,
                    'sort_order' => $index + 1,
                    'book_count' => Book::query()->where('category', $name)->count(),
                ]
            );
        }
    }
}
