<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Teknologi',
            'Pendidikan',
            'Ekonomi',
            'Kesehatan',
            'Lingkungan',
            'Olahraga',
            'Hiburan',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => 'Berita kategori ' . $name,
                ]
            );
        }
    }
}