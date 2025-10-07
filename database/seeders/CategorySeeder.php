<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\SubCategory;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Electronics' => [
                'Mobiles & Tablets',
                'Laptops & Computers',
                'TVs & Home Appliances',
                'Cameras & Photography',
                'Headphones & Audio',
            ],
            'Fashion' => [
                'Men Clothing',
                'Women Clothing',
                'Shoes',
                'Bags & Accessories',
                'Luxury & Designer',
            ],
            'Home & Furniture' => [
                'Living Room',
                'Bedroom',
                'Kitchen & Dining',
                'Office Furniture',
                'Lighting & Decor',
            ],
            'Beauty & Personal Care' => [
                'Makeup',
                'Skincare',
                'Fragrances',
                'Hair Care',
                'Health & Wellness',
            ],
            'Books, Movies & Music' => [
                'Books',
                'E-Books',
                'Movies & TV Shows',
                'Music',
                'Instruments',
            ],
            'Toys & Games' => [
                'Action Figures',
                'Dolls & Plush',
                'Board Games',
                'Puzzles',
                'STEM Toys',
                'Video Games',
            ],
            'Sports & Outdoors' => [
                'Fitness Equipment',
                'Sportswear',
                'Cycling',
                'Camping & Hiking',
                'Team Sports',
            ],
            'Jewelry & Watches' => [
                'Necklaces & Pendants',
                'Earrings',
                'Rings',
                'Luxury Watches',
                'Smart Watches',
            ],
        ];

        foreach ($categories as $catName => $subCategories) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($catName)],
                [
                    'name' => $catName,
                    'meta_title' => $catName,
                    'meta_description' => $catName,
                    'meta_keywords' => $catName,
                    'active' => 1,
                    'created_by' => 1,
                ]
            );

            foreach ($subCategories as $subName) {
                SubCategory::firstOrCreate(
                    [
                        'slug' => Str::slug($subName),
                        'category_id' => $category->id,
                    ],
                    [
                        'name' => $subName,
                        'meta_title' => $subName,
                        'meta_description' => $subName,
                        'meta_keywords' => $subName,
                        'active' => 1,
                        'created_by' => 1,
                    ]
                );
            }
        }
    }
}
