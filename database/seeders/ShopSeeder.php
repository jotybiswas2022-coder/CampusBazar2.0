<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@campusbazar.test'],
            [
                'name' => 'Campus Bazar Admin',
                'password' => 'Admin@12345',
                'is_admin' => 1,
            ]
        );
        $admin->is_admin = 1;
        $admin->save();

        $categories = [
            ['name' => 'Textbooks', 'icon' => 'bi-book-half'],
            ['name' => 'Stationery', 'icon' => 'bi-pencil-square'],
            ['name' => 'Exam Prep', 'icon' => 'bi-journal-check'],
            ['name' => 'Calculators & Tech', 'icon' => 'bi-calculator'],
            ['name' => 'Lab Supplies', 'icon' => 'bi-eyedropper'],
            ['name' => 'Hostel Essentials', 'icon' => 'bi-lamp'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => Str::slug($cat['name'])],
                ['name' => $cat['name'], 'icon' => $cat['icon']]
            );
        }

        $products = [
            ['Organic Chemistry, 9th Edition', 'Textbooks', 1250, 1600, 8, 'new', 'bi-book', 'Dhaka', 'Clayden organic chemistry textbook. Clean pages, no marks.'],
            ['A4 Notebook Set (5 pcs)', 'Stationery', 540, 650, 25, 'new', 'bi-journal-text', 'Dhaka', 'Five 200-page A4 notebooks. Ruled pages, soft cover.'],
            ['Casio fx-991EX Calculator', 'Calculators & Tech', 2150, 2450, 6, 'new', 'bi-calculator', 'Chattogram', 'Scientific calculator for engineering and HSC exams.'],
            ['HSC Physics Guide + Question Bank', 'Exam Prep', 720, 900, 14, 'new', 'bi-journal-check', 'Rajshahi', 'Latest syllabus guide with solved board questions.'],
            ['Engineering Drawing Lab Kit', 'Lab Supplies', 980, null, 5, 'used', 'bi-ruler', 'Khulna', 'Drawing board, set squares and compass. Good condition.'],
            ['Study Lamp with Clip', 'Hostel Essentials', 640, 780, 9, 'new', 'bi-lamp', 'Sylhet', 'USB reading lamp. Three brightness levels.'],
        ];

        foreach ($products as $row) {
            [$title, $catName, $price, $oldPrice, $stock, $condition, $icon, $location, $desc] = $row;
            $cat = Category::where('name', $catName)->first();

            Product::firstOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'seller_id' => $admin->id,
                    'category_id' => $cat?->id,
                    'title' => $title,
                    'description' => $desc,
                    'price' => $price,
                    'old_price' => $oldPrice,
                    'stock' => $stock,
                    'condition' => $condition,
                    'icon' => $icon,
                    'location' => $location,
                    'status' => 'active',
                ]
            );
        }
    }
}
