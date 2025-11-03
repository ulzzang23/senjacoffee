<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Profile;
use App\Models\Faq;
use App\Models\Coffee;
use Illuminate\Support\Facades\Storage;

class CoffeeController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        return view('fe.index', compact('profile'));
    }
    public function about()
    {
        $profile = Profile::first();
        return view('fe.about', compact('profile'));
    }
    public function services()
    {
        $services = Service::all();
        $profile = Profile::first();
        return view('fe.services', compact('services', 'profile'));
    }
    public function testimonials()
    {
        $profile = Profile::first();
        return view('fe.testimonials', compact('profile'));
    }
    public function contact()
    {
        $profile = Profile::first();
        $faqs = Faq::all();
        return view('fe.contact', compact('profile', 'faqs'));
    }

    // Admin methods for coffee menu
    public function adminIndex()
    {
        $coffeeItems = Coffee::all();
        return view('admin.coffee.index', compact('coffeeItems'));
    }

    public function create()
    {
        return view('admin.coffee.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('coffee', 'public');
            $validated['image'] = $path;
        }

        Coffee::create($validated);

        return redirect()->route('admin.coffee.index')
            ->with('success', 'Menu coffee berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Coffee::findOrFail($id);
        return view('admin.coffee.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $coffee = Coffee::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle file upload if new image is provided
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($coffee->image) {
                Storage::disk('public')->delete($coffee->image);
            }
            $path = $request->file('image')->store('coffee', 'public');
            $validated['image'] = $path;
        }

        $coffee->update($validated);

        return redirect()->route('admin.coffee.index')
            ->with('success', 'Menu coffee berhasil diperbarui');
    }

    public function destroy($id)
    {
        $coffee = Coffee::findOrFail($id);
        
        // Delete image if exists
        if ($coffee->image) {
            Storage::disk('public')->delete($coffee->image);
        }
        
        $coffee->delete();

        return redirect()->route('admin.coffee.index')
            ->with('success', 'Menu coffee berhasil dihapus');
    }

    // Get hardcoded coffee data (can be replaced with database later)
    public function getCoffeeData()
    {
        return [
            [
                'id' => 1,
                'name' => 'Korean Iced Americano',
                'description' => 'The coffee shots of espresso served over ice, topped up with water has become the countrys South unofficial national drink',
                'category' => 'Cold Coffee',
                'price' => 25000,
                'status' => 'active',
                'image' => 'https://brewthatcoffee.com/wp-content/uploads/2021/12/iced-Americano-1-720x720.png'
            ],
            [
                'id' => 2,
                'name' => 'Matcha Iced Latte',
                'description' => 'Matcha Iced Latte is a refreshing and unique coffee drink that combines the rich flavor of matcha with the smooth texture of iced latte',
                'category' => 'Cold Drink',
                'price' => 40000,
                'status' => 'active',
                'image' => 'https://mocktail.net/wp-content/uploads/2021/05/Matcha-Iced-Latte_ig.jpg'
            ],
            [
                'id' => 3,
                'name' => 'Creamy Latte',
                'description' => 'Few drinks offer the comforting and luxurious experience that a creamy latte does in the world of coffee',
                'category' => 'Hot Coffee',
                'price' => 38000,
                'status' => 'active',
                'image' => 'https://static.vecteezy.com/system/resources/previews/054/505/700/non_2x/creamy-latte-with-intricate-art-paired-with-chocolate-chip-cookies-on-wooden-tray-perfect-for-cafes-food-blogs-snack-menus-cozy-atmospheres-and-coffee-enthusiasts-photo.jpg'
            ],
            [
                'id' => 4,
                'name' => 'Nitro Cold Brew',
                'description' => 'We re infusing it with nitrogen to create a sweet flavor without sugar and cascading, velvety crema. Perfection is served.',
                'category' => 'Cold Coffee',
                'price' => 32000,
                'status' => 'active',
                'image' => 'https://i0.wp.com/melscoffeetravels.com/wp-content/uploads/2023/10/IMG_1565-scaled.jpg?fit=2560%2C1706&ssl=1'
            ],
            [
                'id' => 5,
                'name' => 'Caramel Macchiato',
                'description' => 'Freshly steamed milk with vanilla-flavored syrup marked with espresso and topped with a caramel drizzle for an oh-so-sweet finish.',
                'category' => 'Hot Coffee',
                'price' => 42000,
                'status' => 'active',
                'image' => 'https://www.thespruceeats.com/thmb/863O-HoGf6j9MzXWU5ql7sJ0Vac=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/caramelmacchiato-2-f5d9acb8178c4136a43202100d8e61d7.jpg'
            ],
            [
                'id' => 6,
                'name' => 'Spanish Latte',
                'description' => 'A Spanish latte is an espresso-based drink made with espresso, steamed milk, and sweetened condensed milk',
                'category' => 'Hot Coffee',
                'price' => 45000,
                'status' => 'active',
                'image' => 'https://api.omela.com/storage/1245/conversions/7cd2c93531b30d5d724f623ea1511127-large.png'
            ],
            [
                'id' => 7,
                'name' => 'Oreo Milkshake',
                'description' => 'Creamy vanilla milkshake blended with crushed Oreo cookies, topped with whipped cream and more cookie crumbles for the ultimate treat.',
                'category' => 'Cold Drink',
                'price' => 35000,
                'status' => 'active',
                'image' => 'https://jakartapowdersupply.com/wp-content/uploads/2025/06/Oreo-Milkshake-Premium-2-1200x600.jpg'
            ],
            [
                'id' => 8,
                'name' => 'Fresh Lemonade',
                'description' => 'Perfectly balanced sweet and tangy lemonade made with freshly squeezed lemons and a hint of mint for a refreshing summer drink.',
                'category' => 'Cold Drink',
                'price' => 28000,
                'status' => 'active',
                'image' => 'https://myincrediblerecipes.com/wp-content/uploads/2023/02/set-2-Lemonade-15-scaled.jpg'
            ],
            [
                'id' => 9,
                'name' => 'Hazelnut Choco Milk Tea',
                'description' => 'Rich chocolate milk tea infused with the nutty flavor of hazelnut, served with chewy tapioca pearls for a delightful texture.',
                'category' => 'Cold Drink',
                'price' => 38000,
                'status' => 'active',
                'image' => 'https://media.istockphoto.com/id/1089719670/photo/cocoa-with-cream-cinnamon-chocolate-pieces-and-various-spices.jpg?s=612x612&w=0&k=20&c=-jQy0AmVJiqtv29tyiZOsbEB5dFZPutIo7Y5sxi79z0='
            ]
        ];
    }
}
