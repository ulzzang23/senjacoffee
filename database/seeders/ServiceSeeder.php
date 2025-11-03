<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'nama' => 'Korean Iced Americano',
                'deskripsi' => 'The coffee shots of espresso served over ice, topped up with water has become the country\'s South unofficial national drink',
                'gambar' => 'https://brewthatcoffee.com/wp-content/uploads/2021/12/iced-Americano-1-720x720.png',
                'harga' => 25000
            ],
            [
                'nama' => 'Matcha Iced Latte',
                'deskripsi' => 'Matcha Iced Latte is a refreshing and unique coffee drink that combines the rich flavor of matcha with the smooth texture of iced latte',
                'gambar' => 'https://mocktail.net/wp-content/uploads/2021/05/Matcha-Iced-Latte_ig.jpg',
                'harga' => 40000
            ],
            [
                'nama' => 'Creamy Latte',
                'deskripsi' => 'Few drinks offer the comforting and luxurious experience that a creamy latte does in the world of coffee',
                'gambar' => 'https://static.vecteezy.com/system/resources/previews/054/505/700/non_2x/creamy-latte-with-intricate-art-paired-with-chocolate-chip-cookies-on-wooden-tray-perfect-for-cafes-food-blogs-snack-menus-cozy-atmospheres-and-coffee-enthusiasts-photo.jpg',
                'harga' => 38000
            ],
            [
                'nama' => 'Nitro Cold Brew',
                'deskripsi' => 'We\'re infusing it with nitrogen to create a sweet flavor without sugar and cascading, velvety crema. Perfection is served.',
                'gambar' => 'https://i0.wp.com/melscoffeetravels.com/wp-content/uploads/2023/10/IMG_1565-scaled.jpg?fit=2560%2C1706&ssl=1',
                'harga' => 32000
            ],
            [
                'nama' => 'Caramel Macchiato',
                'deskripsi' => 'Freshly steamed milk with vanilla-flavored syrup marked with espresso and topped with a caramel drizzle for an oh-so-sweet finish.',
                'gambar' => 'https://www.thespruceeats.com/thmb/863O-HoGf6j9MzXWU5ql7sJ0Vac=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/caramelmacchiato-2-f5d9acb8178c4136a43202100d8e61d7.jpg',
                'harga' => 42000
            ],
            [
                'nama' => 'Spanish Latte',
                'deskripsi' => 'A Spanish latte is an espresso-based drink made with espresso, steamed milk, and sweetened condensed milk',
                'gambar' => 'https://api.omela.com/storage/1245/conversions/7cd2c93531b30d5d724f623ea1511127-large.png',
                'harga' => 45000
            ],
            [
                'nama' => 'Oreo Milkshake',
                'deskripsi' => 'Creamy vanilla milkshake blended with crushed Oreo cookies, topped with whipped cream and more cookie crumbles for the ultimate treat.',
                'gambar' => 'https://jakartapowdersupply.com/wp-content/uploads/2025/06/Oreo-Milkshake-Premium-2-1200x600.jpg',
                'harga' => 35000
            ],
            [
                'nama' => 'Fresh Lemonade',
                'deskripsi' => 'Perfectly balanced sweet and tangy lemonade made with freshly squeezed lemons and a hint of mint for a refreshing summer drink.',
                'gambar' => 'https://myincrediblerecipes.com/wp-content/uploads/2023/02/set-2-Lemonade-15-scaled.jpg',
                'harga' => 28000
            ],
            [
                'nama' => 'Hazelnut Choco Milk Tea',
                'deskripsi' => 'Rich chocolate milk tea infused with the nutty flavor of hazelnut, served with chewy tapioca pearls for a delightful texture.',
                'gambar' => 'https://media.istockphoto.com/id/1089719670/photo/cocoa-with-cream-cinnamon-chocolate-pieces-and-various-spices.jpg?s=612x612&w=0&k=20&c=-jQy0AmVJiqtv29tyiZOsbEB5dFZPutIo7Y5sxi79z0=',
                'harga' => 38000
            ]
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
