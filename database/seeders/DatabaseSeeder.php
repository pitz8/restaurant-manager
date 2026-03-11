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
        // 1. Create Restaurant & User (Unchanged)
        $restaurant = Restaurant::create([
            // Name is now an array
            'name' => [
                'it' => 'Pizzeria Roma',
                'en' => 'Roma Pizzeria',
            ],
            'slug' => 'pizzeria-roma',
            // Description is now an array
            'description' => [
                'it' => 'Autentiche pizze cotte nel forno a legna e classici della cucina italiana.',
                'en' => 'Authentic wood-fired pizzas and Italian classics.',
            ],
            'email' => 'hello@pizzeriaroma.com',
            'phone' => '+123456789',
            'address' => '123 Pizza Street, Food City',
            'google_maps_link' => 'https://maps.google.com',
            'theme' => 'paper',
            'subscription_level' => 2,

            // Add these so they aren't null in the DB
            'meta_title' => [
                'it' => 'Pizzeria Roma | La Vera Pizza Napoletana',
                'en' => 'Pizzeria Roma | Authentic Neapolitan Pizza',
            ],
            'meta_description' => [
                'it' => 'Ordina online la migliore pizza cotta nel forno a legna.',
                'en' => 'Order online the best wood-fired pizza in town.',
            ],
        ]);

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@pizzeriaroma.com',
            'restaurant_id' => $restaurant->id,
        ]);

        // 2. Create Menu & Categories
        $menu = Menu::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Main Menu',
            'is_active' => true,
        ]);

        $starters = MenuCategory::create(['menu_id' => $menu->id, 'name' => 'Starters', 'position' => 1]);
        $pizzas = MenuCategory::create(['menu_id' => $menu->id, 'name' => 'Signature Pizzas', 'position' => 2]);
        $desserts = MenuCategory::create(['menu_id' => $menu->id, 'name' => 'Desserts', 'position' => 3]);
        $drinks = MenuCategory::create(['menu_id' => $menu->id, 'name' => 'Drinks', 'position' => 4]);

        // 3. Create Menu Items

        // --- STARTERS ---
        MenuItem::create([
            'category_id' => $starters->id,
            'name' => 'Bruschetta Classica',
            'description' => 'Toasted sourdough topped with heirloom tomatoes, garlic, extra virgin olive oil, and fresh basil.',
            'price' => 8.50,
            'tags' => ['Vegan', 'Vegetarian', 'New'],
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $starters->id,
            'name' => 'Calamari Fritti',
            'description' => 'Crispy gold-fried squid rings served with a spicy roasted garlic aioli and lemon wedges.',
            'price' => 11.00,
            'tags' => ['Popular', 'Shellfish'],
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $starters->id,
            'name' => 'Truffle Arancini',
            'description' => 'Crispy risotto balls filled with wild mushrooms and melted provolone cheese, drizzled with truffle oil.',
            'price' => 9.50,
            'tags' => ['Vegetarian', 'Chef Choice'],
            'is_available' => true,
        ]);

        // --- PIZZAS ---
        MenuItem::create([
            'category_id' => $pizzas->id,
            'name' => 'The Devils Pizza',
            'description' => 'San Marzano tomato, spicy Nduja sausage, hot salami, chili flakes, and fior di latte mozzarella.',
            'price' => 16.50,
            'tags' => ['Spicy', 'Extra Hot', 'Popular'],
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $pizzas->id,
            'name' => 'Garden Delizia',
            'description' => 'Roasted artichokes, grilled zucchini, bell peppers, olives, and vegan mozzarella on a gluten-free base.',
            'price' => 15.00,
            'tags' => ['Vegan', 'GF', 'Vegetarian'],
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $pizzas->id,
            'name' => 'Quattro Formaggi',
            'description' => 'A white base pizza featuring Gorgonzola, Parmigiano-Reggiano, Pecorino, and Mozzarella.',
            'price' => 17.00,
            'tags' => ['Vegetarian', 'Best Seller'],
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $pizzas->id,
            'name' => 'Prosciutto & Arugula',
            'description' => 'Prosciutto di Parma, fresh wild arugula, shaved parmesan, and a balsamic glaze reduction.',
            'price' => 18.00,
            'tags' => ['Chef Choice'],
            'is_available' => true,
        ]);

        // --- DESSERTS ---
        MenuItem::create([
            'category_id' => $desserts->id,
            'name' => 'Classic Tiramisu',
            'description' => 'Layers of coffee-soaked ladyfingers and mascarpone cream, dusted with organic cocoa powder.',
            'price' => 7.50,
            'tags' => ['Vegetarian', 'Best Seller'],
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $desserts->id,
            'name' => 'Pistachio Cannoli',
            'description' => 'Crispy pastry shells filled with sweet ricotta cream and crushed Sicilian pistachios.',
            'price' => 6.00,
            'tags' => ['Nuts', 'Vegetarian'],
            'is_available' => true,
        ]);

        // --- DRINKS ---
        MenuItem::create([
            'category_id' => $drinks->id,
            'name' => 'Aperol Spritz',
            'description' => 'The classic Italian aperitif with Aperol, Prosecco, soda water, and an orange slice.',
            'price' => 9.00,
            'tags' => ['Alcohol', 'Popular'],
            'is_available' => true,
        ]);

        MenuItem::create([
            'category_id' => $drinks->id,
            'name' => 'House Red (Glass)',
            'description' => 'A smooth Chianti with notes of cherry and spice.',
            'price' => 6.50,
            'tags' => ['Alcohol'],
            'is_available' => true,
        ]);
    }
}
