<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Mochi Matcha',
            'category' => 'Mochi',
            'price' => 8000,
            'image' => 'mochimatcha.jpg',
            'description' => 'Mochi lembut dengan cita rasa matcha.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Mango Cream',
            'category' => 'Mochi',
            'price' => 8000,
            'image' => 'mangocream.jpg',
            'description' => 'Mochi lembut dengan isian mango cream.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Cheese Cake',
            'category' => 'Mochi',
            'price' => 8000,
            'image' => 'mochicheesecake.jpg',
            'description' => 'Mochi dengan perpaduan rasa cheese cake.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);
    }
}