<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void {
    $c1 = \App\Models\Category::create(['name' => 'Awani']);
    $c2 = \App\Models\Category::create(['name' => 'Malabis']);

    \App\Models\Product::create([
        'name' => 'Tajine Bleu de Fès',
        'description' => 'Céramique peinte à la main.',
        'price' => 250, 'stock' => 10, 'category_id' => $c1->id,
        'image' => 'https://images.unsplash.com/photo-1581339399838-2a120c18bba3?q=80&w=600'
    ]);

    \App\Models\Product::create([
        'name' => 'Babouches Cuir',
        'description' => 'Cuir véritable de Marrakech.',
        'price' => 120, 'stock' => 5, 'category_id' => $c2->id,
        'image' => 'https://images.unsplash.com/photo-1590002119159-25f389f41042?q=80&w=600'
    ]);
}
}
