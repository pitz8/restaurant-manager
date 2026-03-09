<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Restaurant;
use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Restaurant
        $restaurant = Restaurant::create([
            'name' => 'Pizzeria Roma',
            'slug' => 'pizzeria-roma',
            'description' => 'Authentic wood-fired pizzas and Italian classics.',
            'email' => 'hello@pizzeriaroma.com',
            'phone' => '+123456789',
            'address' => '123 Pizza Street, Food City',
            'google_maps_link' => 'https://maps.google.com',
        ]);

        // 2. Create User linked to Restaurant
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@pizzeriaroma.com',
            'restaurant_id' => $restaurant->id,
        ]);

        // 3. Create Menu
        $menu = Menu::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Main Menu',
            'is_active' => true,
        ]);

        // 4. Create Categories
        $starters = MenuCategory::create(['menu_id' => $menu->id, 'name' => 'Starters', 'position' => 1]);
        $pizzas = MenuCategory::create(['menu_id' => $menu->id, 'name' => 'Pizzas', 'position' => 2]);
        $drinks = MenuCategory::create(['menu_id' => $menu->id, 'name' => 'Drinks', 'position' => 3]);

        // 5. Create Menu Items
        MenuItem::create([
            'category_id' => $starters->id,
            'name' => 'Garlic Bread',
            'description' => 'Toasted sourdough with herbs.',
            'price' => 5.50,
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $pizzas->id,
            'name' => 'Margherita',
            'description' => 'Tomato sauce, mozzarella, and fresh basil.',
            'price' => 12.00,
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $pizzas->id,
            'name' => 'Pepperoni',
            'description' => 'Classic spicy pepperoni and cheese.',
            'price' => 14.50,
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $drinks->id,
            'name' => 'Peroni Beer',
            'description' => 'Italian lager 330ml.',
            'price' => 4.00,
            'is_available' => true,
        ]);
    }
}
