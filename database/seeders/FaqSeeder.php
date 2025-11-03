<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'tanya' => 'Do you offer WiFi for customers?',
                'jawab' => 'Yes! We provide free high-speed WiFi for all our customers. Perfect for working, studying, or just browsing while enjoying your coffee.'
            ],
            [
                'tanya' => 'Do you have vegan and dairy-free options?',
                'jawab' => 'Absolutely! We offer various plant-based milk alternatives including oat milk, almond milk, and soy milk. We also have vegan pastries and snacks available.'
            ],
            [
                'tanya' => 'Can I book the space for private events?',
                'jawab' => 'Yes, we offer private event bookings for corporate meetings, birthday parties, and other special occasions. Please contact us at least 2 weeks in advance to discuss availability and arrangements.'
            ],
            [
                'tanya' => 'Do you sell coffee beans for home brewing?',
                'jawab' => 'Yes! We sell our premium coffee beans in various sizes. You can purchase them in-store or order online for delivery. We also offer grinding services if you don\'t have a grinder at home.'
            ],
            [
                'tanya' => 'Do you offer coffee workshops for beginners?',
                'jawab' => 'Yes, we regularly host coffee workshops for all skill levels! Our workshops cover brewing techniques, latte art, and coffee cupping. Check our social media or contact us for upcoming workshop schedules.'
            ]
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}
