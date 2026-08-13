<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Mochi Matcha',
            'category' => 'mochi',
            'price' => 8000,
            'image' => 'mochimatcha.jpg',
            'description' => 'Mochi lembut berbalut matcha premium, dengan isian pasta kacang hijau yang lembut dan potongan strawberry segar yang manis dan menyegarkan.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Mango Cream',
            'category' => 'mochi',
            'price' => 8000,
            'image' => 'mangocream.jpg',
            'description' => 'Mochi lembut dengan isian potongan mangga segar dan cream cheese lembut yang creamy, menghadirkan perpaduan rasa manis dan gurih yang menyegarkan.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Cream Cheese',
            'category' => 'mochi',
            'price' => 8000,
            'image' => 'creamcheese.jpg',
            'description' => 'Mochi lembut dengan isian cream cheese lembut dan keju pilihan yang gurih, menghadirkan perpaduan rasa creamy dan asin yang seimbang di setiap gigitan.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Redvelvet',
            'category' => 'mochi',
            'price' => 8000,
            'image' => 'redvelvet.jpg',
            'description' => 'Mochi lembut dengan isian red velvet yang manis dan cream cheese lembut yang creamy, menghadirkan perpaduan rasa manis dan gurih yang elegan di setiap gigitan.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Strawberry Cream',
            'category' => 'mochi',
            'price' => 8000,
            'image' => 'strawberrycream.jpg',
            'description' => 'Mochi lembut dengan isian selai strawberry yang manis dan cream cheese lembut yang creamy, menghadirkan perpaduan rasa segar dan gurih yang harmonis di setiap gigitan.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Strawberry Choco',
            'category' => 'mochi',
            'price' => 8000,
            'image' => 'strawberrychoco.jpg',
            'description' => 'Mochi lembut dengan balutan coklat premium, berisi coklat lumer dan potongan strawberry segar yang manis dan menyegarkan.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Cookies & Cream',
            'category' => 'mochi',
            'price' => 8000,
            'image' => 'cookiesandcream.jpg',
            'description' => 'Mochi lembut dengan isian wafer renyah dan cream cheese lembut yang creamy, menghadirkan perpaduan tekstur renyah dan lembut dengan rasa manis yang lezat di setiap gigitan.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Caramellow',
            'category' => 'mochi',
            'price' => 8000,
            'image' => 'caramellow (1).jpg',
            'description' => 'Mochi lembut dengan isian marshmallow yang manis dan kenyal serta cream cheese lembut yang creamy, menghadirkan perpaduan rasa manis dan gurih yang lembut di setiap gigitan.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Blueberry',
            'category' => 'mochi',
            'price' => 8000,
            'image' => 'blueberry .jpg',
            'description' => 'Mochi lembut dengan isian selay blueberry dengan cream cheese dan biskuit renyah.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Choco Cheese',
            'category' => 'mochi',
            'price' => 8000,
            'image' => 'chococheese.jpg',
            'description' => 'Mochi dengan isian cokelat lumer dan keju berlimpah.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Cheese Cake Mini Choco',
            'category' => 'cheese',
            'price' => 13000,
            'image' => 'cheesecakeminichoco.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Cheese Cake Mini Lotusbiscoff',
            'category' => 'cheese',
            'price' => 13000,
            'image' => 'cheesecakeminilotusbiscoff.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Cheese Cake Mini Strawberry',
            'category' => 'cheese',
            'price' => 13000,
            'image' => 'cheesecakeministrawberry .jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Cookies Original',
            'category' => 'cookies',
            'price' => 13000,
            'image' => 'cookiesoriginal.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Cookies Oreo',
            'category' => 'cookies',
            'price' => 13000,
            'image' => 'cookiesoreo.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Cookies Redvelvet Cheese',
            'category' => 'cookies',
            'price' => 13000,
            'image' => 'cookiesredvelvetcheese.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Mochi Cheese Cake Slice',
            'category' => 'cheese',
            'price' => 13000,
            'image' => 'mochicheesecakeslice.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Tiramisu Cake Original',
            'category' => 'tiramisu',
            'price' => 22000,
            'image' => 'tiramisucakeoriginal.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Tiramisu Cake Chocolate',
            'category' => 'tiramisu',
            'price' => 22000,
            'image' => 'tiramisucakechocolate.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Tiramisu Strawberry',
            'category' => 'tiramisu',
            'price' => 22000,
            'image' => 'tiramisustrawbery.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Tiramisu Cake Matcha',
            'category' => 'tiramisu',
            'price' => 22000,
            'image' => 'tiramisucakematcha.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Tiramisu Cake Cookies & Cream',
            'category' => 'tiramisu',
            'price' => 22000,
            'image' => 'tiramisucakecookiesandcream.jpg',
            'description' => '.',
            'rating' => 0,
            'stock' => 10,
            'is_active' => true,
        ]);
    }
}