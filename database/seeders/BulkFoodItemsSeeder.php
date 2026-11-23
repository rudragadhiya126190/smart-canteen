<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\FoodItem;

class BulkFoodItemsSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            'Snacks' => [
                ['name' => 'Punjabi Samosa', 'price' => 20, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Crispy golden pastry stuffed with spiced potatoes and peas.'],
                ['name' => 'Aloo Kachori', 'price' => 25, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Flaky deep-fried kachori served with tangy tamarind chutney.'],
                ['name' => 'Veg Grilled Sandwich', 'price' => 45, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Toasted bread layered with veggies, green chutney and butter.'],
                ['name' => 'Cheese Grilled Sandwich', 'price' => 60, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Loaded with melted mozzarella and cheddar cheese.'],
                ['name' => 'Classic Aloo Tikki Burger', 'price' => 50, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Crispy potato patty with lettuce, mayo and onion rings.'],
                ['name' => 'Paneer Crispy Burger', 'price' => 80, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Crunchy spiced paneer fillet in a soft toasted bun.'],
                ['name' => 'French Fries', 'price' => 45, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Crispy salted potato fries served with tomato ketchup.'],
                ['name' => 'Peri Peri Fries', 'price' => 55, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Golden fries tossed in spicy peri peri seasoning.'],
                ['name' => 'Masala Maggi', 'price' => 35, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Hot and spicy campus-style masala noodles.'],
                ['name' => 'Cheese Corn Maggi', 'price' => 55, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Classic Maggi topped with sweet corn and melted cheese.'],
                ['name' => 'Margherita Pizza Slice', 'price' => 65, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Cheesy tomato basil thin-crust pizza slice.'],
                ['name' => 'Veg Puff', 'price' => 20, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Flaky baked puff pastry filled with mixed veg masala.'],
                ['name' => 'Paneer Puff', 'price' => 30, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Baked puff stuffed with spicy paneer bhurji.'],
                ['name' => 'Dabeli', 'price' => 25, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Kutchi street-style sweet & spicy potato bun with peanuts.'],
                ['name' => 'Vada Pav', 'price' => 25, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Mumbai-style spicy potato fritter in pav with garlic chutney.'],
            ],
            'South Indian' => [
                ['name' => 'Plain Dosa', 'price' => 45, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Crispy fermented crepe served with sambar and coconut chutney.'],
                ['name' => 'Masala Dosa', 'price' => 60, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Crispy dosa stuffed with spiced potato masala.'],
                ['name' => 'Mysore Masala Dosa', 'price' => 75, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Spicy red garlic chutney dosa with potato filling.'],
                ['name' => 'Cheese Masala Dosa', 'price' => 90, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Crispy masala dosa generously topped with melted cheese.'],
                ['name' => 'Butter Paper Dosa', 'price' => 70, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Extra-thin, extra-crispy dosa roasted in pure butter.'],
                ['name' => 'Rava Dosa', 'price' => 70, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Crisp semolina crepe seasoned with cumin and curry leaves.'],
                ['name' => 'Paneer Dosa', 'price' => 95, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Crispy dosa stuffed with spiced grated paneer.'],
                ['name' => 'Idli Sambar (2 Pcs)', 'price' => 40, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Soft steamed rice cakes served with hot sambar.'],
                ['name' => 'Ghee Podi Idli', 'price' => 55, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Mini idlis tossed in aromatic gun powder and pure ghee.'],
                ['name' => 'Medu Vada (2 Pcs)', 'price' => 45, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Crispy lentil doughnuts served with chutney and sambar.'],
                ['name' => 'Idli Vada Combo', 'price' => 55, 'is_veg' => true, 'is_featured' => false, 'desc' => '1 soft idli and 1 crispy medu vada with sambar.'],
                ['name' => 'Onion Uttapam', 'price' => 60, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Thick rice pancake topped with chopped onions and chillies.'],
                ['name' => 'Tomato Onion Uttapam', 'price' => 65, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Savory South Indian pancake with tomato and onion toppings.'],
                ['name' => 'Mix Veg Uttapam', 'price' => 75, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Loaded uttapam with capsicum, carrot, tomato and onion.'],
                ['name' => 'Upma', 'price' => 40, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Warm semolina breakfast dish tempered with mustard seeds.'],
            ],
            'Beverages' => [
                ['name' => 'Masala Chai', 'price' => 15, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Freshly brewed Indian spiced tea with ginger and cardamom.'],
                ['name' => 'Ginger Tea', 'price' => 15, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Hot adrak wali chai for instant energy.'],
                ['name' => 'Kulhad Chai', 'price' => 25, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Aromatic masala tea served in a traditional clay cup.'],
                ['name' => 'Hot Coffee', 'price' => 25, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Rich and frothy hot milk coffee.'],
                ['name' => 'Cold Coffee', 'price' => 45, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Chilled creamy blended coffee topped with cocoa powder.'],
                ['name' => 'Iced Coffee', 'price' => 50, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Refreshing chilled espresso over ice with milk.'],
                ['name' => 'Cold Coffee with Ice Cream', 'price' => 65, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Thick cold coffee topped with a scoop of vanilla ice cream.'],
                ['name' => 'Sweet Lassi', 'price' => 35, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Thick chilled Punjabi yogurt drink.'],
                ['name' => 'Mango Lassi', 'price' => 45, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Creamy yogurt blended with sweet mango pulp.'],
                ['name' => 'Fresh Lime Soda', 'price' => 30, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Fizzy sweet & salted lemon cooler.'],
                ['name' => 'Mint Mojito', 'price' => 45, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Chilled sparkling mint and lime mocktail.'],
                ['name' => 'Chocolate Shake', 'price' => 55, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Rich thick milkshake blended with chocolate syrup.'],
                ['name' => 'Oreo Shake', 'price' => 65, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Crunchy Oreo biscuits blended into creamy milkshake.'],
                ['name' => 'Orange Juice', 'price' => 40, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Chilled refreshing orange fruit juice.'],
                ['name' => 'Lemon Iced Tea', 'price' => 35, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Cool brewed black tea infused with zesty lemon.'],
            ],
            'Meals' => [
                ['name' => 'Mini Veg Thali', 'price' => 80, 'is_veg' => true, 'is_featured' => true, 'desc' => '2 roti, seasonal sabzi, dal fry, jeera rice and salad.'],
                ['name' => 'Special Paneer Thali', 'price' => 120, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Paneer butter masala, dal tadka, 3 roti, rice, sweet and salad.'],
                ['name' => 'Veg Biryani', 'price' => 90, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Aromatic basmati rice cooked with mixed veggies and spices.'],
                ['name' => 'Paneer Tikka Rice Bowl', 'price' => 110, 'is_veg' => true, 'is_featured' => true, 'desc' => 'Smoky paneer tikka served over spiced jeera rice.'],
                ['name' => 'Chicken Biryani', 'price' => 130, 'is_veg' => false, 'is_featured' => true, 'desc' => 'Fragrant Hyderabadi-style spiced chicken dum biryani.'],
                ['name' => 'Chole Bhature', 'price' => 75, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Spicy Punjabi chole served with 2 fluffy fried bhature.'],
                ['name' => 'Rajma Chawal Bowl', 'price' => 70, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Homestyle red kidney beans curry with steamed basmati rice.'],
                ['name' => 'Dal Makhani Rice Bowl', 'price' => 85, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Creamy slow-cooked black lentils served with jeera rice.'],
                ['name' => 'Kadhi Chawal', 'price' => 65, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Tangy yogurt kadhi with pakoras over steamed rice.'],
                ['name' => 'Aloo Paratha (2 Pcs)', 'price' => 60, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Stuffed potato flatbread served with curd and pickle.'],
                ['name' => 'Paneer Paratha (2 Pcs)', 'price' => 80, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Stuffed spiced paneer flatbread with butter and curd.'],
                ['name' => 'Veg Hakka Noodles', 'price' => 70, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Stir-fried Indo-Chinese noodles with crunchy veggies.'],
                ['name' => 'Veg Fried Rice', 'price' => 70, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Wok-tossed rice with soy sauce and fresh vegetables.'],
                ['name' => 'White Sauce Pasta', 'price' => 95, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Creamy cheesy penne pasta with herbs and sweet corn.'],
                ['name' => 'Pav Bhaji', 'price' => 70, 'is_veg' => true, 'is_featured' => false, 'desc' => 'Buttery spiced vegetable mash served with 2 toasted pav.'],
            ],
        ];

        foreach ($menu as $categoryName => $items) {
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['icon' => 'bi-utensils', 'is_active' => true]
            );

            foreach ($items as $item) {
                FoodItem::firstOrCreate(
                    [
                        'category_id' => $category->id,
                        'name'        => $item['name'],
                    ],
                    [
                        'description'  => $item['desc'],
                        'price'        => $item['price'],
                        'image'        => null, // Student Home automatically resolves Unsplash photo by name
                        'is_veg'       => $item['is_veg'],
                        'is_featured'  => $item['is_featured'],
                        'is_available' => true,
                    ]
                );
            }
        }
    }
}