<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FoodItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default Canteen Owner
        User::create([
            'name' => 'Canteen Manager',
            'email' => 'owner@canteen.com',
            'phone' => '9876543210',
            'password' => Hash::make('password123'),
            'role' => 'owner',
        ]);

        // 2. Default Student
        User::create([
            'name' => 'Aarav Patel',
            'email' => 'student@canteen.com',
            'phone' => '9123456780',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        // 3. Categories
        $snacks = Category::create([
            'name' => 'Snacks',
            'icon' => 'bi-basket2-fill',
            'is_active' => true,
        ]);

        $southIndian = Category::create([
            'name' => 'South Indian',
            'icon' => 'bi-egg-fried',
            'is_active' => true,
        ]);

        $beverages = Category::create([
            'name' => 'Beverages',
            'icon' => 'bi-cup-hot-fill',
            'is_active' => true,
        ]);

        $meals = Category::create([
            'name' => 'Meals',
            'icon' => 'bi-box2-heart-fill',
            'is_active' => true,
        ]);

        // 4. Sample Canteen Food Items
        $items = [
            [
                'category_id' => $snacks->id,
                'name' => 'Cheese Grilled Sandwich',
                'description' => 'Three-layer toasted bread loaded with veggies, green chutney, and melted mozzarella.',
                'price' => 55.00,
                'image' => null,
                'is_veg' => true,
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_id' => $snacks->id,
                'name' => 'Crispy Samosa Plate (2 Pcs)',
                'description' => 'Hot golden-fried spiced potato samosas served with tamarind and mint chutneys.',
                'price' => 30.00,
                'image' => null,
                'is_veg' => true,
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $southIndian->id,
                'name' => 'Mysore Masala Dosa',
                'description' => 'Crispy fermented crepe smeared with spicy red chutney, stuffed with potato bhaji, sambar, and coconut chutney.',
                'price' => 75.00,
                'image' => null,
                'is_veg' => true,
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_id' => $beverages->id,
                'name' => 'Cold Coffee with Ice Cream',
                'description' => 'Thick blended chilled espresso coffee topped with a scoop of vanilla ice cream.',
                'price' => 50.00,
                'image' => null,
                'is_veg' => true,
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'category_id' => $beverages->id,
                'name' => 'Special Adrak Masala Chai',
                'description' => 'Freshly brewed ginger and cardamom milk tea.',
                'price' => 25.00,
                'image' => null,
                'is_veg' => true,
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'category_id' => $meals->id,
                'name' => 'Chicken Tikka Rice Bowl',
                'description' => 'Aromatic jeera rice topped with smoky grilled chicken tikka chunks and mint yogurt dip.',
                'price' => 95.00,
                'image' => null,
                'is_veg' => false,
                'is_featured' => true,
                'is_available' => true,
            ],
        ];

        foreach ($items as $item) {
            FoodItem::create($item);
        }
    }
}