<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Product::insert([
            [
                'firstname'=>'Ali',
                  'lastname'=>'Salloum',
                'name' => 'iPhone 14',
                'category' => 'electronics',
                'price' => 999.99,
                'image' => 'products/iphone14.jpg',
                'description'=>'Iphone 14 with 128GB and a great cammera',
                'experience'=>'i agree with this version and feel good when using it',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'firstname'=>'Amjad',
                  'lastname'=>'Salloum',
                'name' => 'Nike Sneakers',
                'category' => 'fashion',
                'price' => 120.50,
                'image' => 'products/nike.webp',
                'description'=>' very good shoes and make me feel comfortable',
                'experience'=>'i agree with this version and feel good when using it',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [    'firstname'=>'Akil',
                  'lastname'=>'Salloum',
                'name' => 'Wooden Chair',
                'category' => 'home',
                'price' => 85.00,
                'image' => 'products/chair.jpg',
                'description'=>'beautiful chair and very comfortable',
                'experience'=>'i agree with this version and feel good when using it',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [    'firstname'=>'Hsien',
                  'lastname'=>'Salloum',
                'name' => 'Football',
                'category' => 'sports',
                'price' => 30.00,
                'image' => 'products/football.jpeg',
                'description'=>"Messi's football",
                'experience'=>'i agree with this version and feel good when using it',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [   'firstname'=>'Karim',
                  'lastname'=>'Salloum',
                'name' => 'Art Painting',
                'category' => 'arts',
                'price' => 200.00,
                'description'=>'This is beautiful art ',
                'experience'=>'i agree with this version and feel good when using it',
                'image' => 'products/painting.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
//php artisan migrate:refresh --seed
