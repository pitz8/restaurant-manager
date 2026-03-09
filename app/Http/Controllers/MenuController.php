<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function show(Restaurant $restaurant)
    {
        $menu = $restaurant->menus()->where('is_active', true)->with('categories.items')->first();

        if (!$menu) {
            abort(404, 'No active menu found for this restaurant.');
        }

        return view('restaurant.menu', compact('restaurant', 'menu'));
    }

    /**
     * ADMIN VIEW: Dashboard Menu Editor
     */
    public function edit()
    {
        $restaurant = Auth::user()->restaurant;
        // We get the first menu for this restaurant
        $menu = $restaurant->menus()->first();

        // If the menu isn't active, redirect them back with a message
        if (!$menu->is_active) {
            return redirect()->route('dashboard')->with('error', 'Please upgrade to unlock the editor.');
        }

        return view('dashboard.menu-editor', compact('restaurant', 'menu'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string']);

        // Get the owner's restaurant and first menu
        $menu = Auth::user()->restaurant->menus()->first();

        $menu->categories()->create([
            'name' => $request->name,
            'position' => $menu->categories()->count() + 1
        ]);

        return back()->with('success', 'Category created!');
    }

    public function storeItem(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:menu_categories,id',
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        MenuItem::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'is_available' => true,
        ]);

        return back()->with('success', 'Item added to menu!');
    }

    public function reorderCategories(Request $request)
    {
        $ids = $request->ids; // Array of IDs in the new order

        foreach ($ids as $index => $id) {
            MenuCategory::where('id', $id)
                ->whereHas('menu', function ($query) {
                    $query->where('restaurant_id', Auth::user()->restaurant_id);
                })
                ->update(['position' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function showMenu(Request $request, Restaurant $restaurant)
    {
        // 1. Get the menu
        $menu = $restaurant->menus()->where('is_active', true)->with('categories.items')->first();

        // 2. IMPORTANT: If there is a preview parameter, manually override the theme property
        // This doesn't save to the DB, it just changes it for this specific page load.
        if ($request->has('preview_theme')) {
            $restaurant->theme = $request->query('preview_theme');
        }

        return view('restaurant.menu', compact('restaurant', 'menu'));
    }
}
