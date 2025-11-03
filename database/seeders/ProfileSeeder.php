<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $about = "Founded in 2022, Senja Coffee began as a passion project to showcase the incredible diversity and quality of Indonesian coffee beans. Like a forest that grows strong and tall, we aspire to create a thriving community around exceptional coffee.\n\nOur name \"Senja\" means \"twilight\" in Indonesian, reflecting those perfect moments when day meets night - just like how our coffee brings people together in perfect harmony.\n\nWe work directly with local farmers across Indonesia's coffee-growing regions, ensuring fair trade practices and sustainable farming methods that benefit both our partners and the environment.\n\nOur Mission: To elevate the coffee experience by delivering exceptional quality, fostering sustainable practices, and building meaningful connections within our community. We strive to make every cup a moment of joy and discovery.\n\nOur Vision: To become the leading specialty coffee brand that celebrates Indonesian coffee heritage while setting new standards for quality, sustainability, and community impact in the global coffee industry.";

        $contact = "Visit Our Store:\nJl. Buah Batu No.159, Kota Bandung, Jawa Barat, Indonesia 40264\n\nCall Us:\nPhone: +62 895 1965 8853\nWhatsApp: +62 812 8786 7137\nAvailable 7 AM - 10 PM\n\nEmail Us:\ninfo@senjacoffe.com\norders@senjacoffe.com\nWe reply within 24 hours\n\nOpening Hours:\nMonday - Friday: 7:00 AM - 10:00 PM\nSaturday - Sunday: 8:00 AM - 11:00 PM\n\nSocial Media:\nInstagram: @kaiskuukzky\nTwitter: @chillwhithkaii\nLinkedIn: Arief Akbar";

        Profile::create([
            'favicon' => 'https://cdn-icons-png.flaticon.com/512/2639/2639683.png',
            'about' => $about,
            'contact' => $contact
        ]);
    }
}
