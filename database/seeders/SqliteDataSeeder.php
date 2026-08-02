<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Imports existing app data previously stored in SQLite.
 * Run after: php artisan migrate
 */
class SqliteDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('categories')->truncate();
        DB::table('products')->truncate();
        DB::table('sliders')->truncate();
        DB::table('customers')->truncate();
        DB::table('orders')->truncate();
        DB::table('order_items')->truncate();
        DB::table('contact_messages')->truncate();

        DB::table('categories')->insert([
            [
                'id' => 1,
                'name' => "Men's Watches",
                'slug' => 'mens-watches',
                'description' => 'Stylish watches suitable for both formal and casual occasions, available in modern and classic designs.',
                'is_active' => 1,
                'sort_order' => 0,
                'created_at' => '2026-07-01 06:15:18',
                'updated_at' => '2026-07-01 07:26:24',
            ],
            [
                'id' => 3,
                'name' => "Women's Watches",
                'slug' => 'womens-watches',
                'description' => 'Elegant and fashionable watches that complete every look, from daily wear to party wear.',
                'is_active' => 1,
                'sort_order' => 0,
                'created_at' => '2026-07-01 07:24:29',
                'updated_at' => '2026-07-01 07:26:36',
            ],
        ]);

        DB::table('products')->insert([
            [
                'id' => 3,
                'category_id' => 1,
                'name' => 'Titoni Seascoper 600',
                'slug' => 'titoni-seascoper-600',
                'description' => 'A professional diver watch with black dial, two tone gold and steel bracelet, chronometer certified movement and water resistance up to 600 meters.',
                'price' => 2450,
                'compare_price' => null,
                'stock' => 12,
                'sku' => 'SWH-001',
                'image' => 'products/hlWPWzg0WCAiNCL3SA8LFtOmpLkK1s7Z0Zjq0Ol0.webp',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:29:52',
                'updated_at' => '2026-07-02 14:56:41',
            ],
            [
                'id' => 4,
                'category_id' => 1,
                'name' => 'TAG Heuer Carrera Chronograph',
                'slug' => 'tag-heuer-carrera-chronograph',
                'description' => 'A blue dial chronograph with steel bracelet, combining sporty design with racing heritage and precise timekeeping.',
                'price' => 5200,
                'compare_price' => null,
                'stock' => 8,
                'sku' => 'SWH-002',
                'image' => 'products/sJagKZv9pgxfB9zEUuQUq0I0VrMGOBMJpVawdw0X.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:33:13',
                'updated_at' => '2026-07-01 07:33:45',
            ],
            [
                'id' => 5,
                'category_id' => 3,
                'name' => 'Richard Mille RM Ladies White Ceramic',
                'slug' => 'richard-mille-rm-ladies-white-ceramic',
                'description' => 'A white ceramic case with diamond set dial and skeleton movement, designed for elegance and exclusivity.',
                'price' => 98000,
                'compare_price' => null,
                'stock' => 2,
                'sku' => 'SWH-003',
                'image' => 'products/R7JgT3zsR84c7WjVGmni5XSu52kASzbAwKxFdRpV.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:34:22',
                'updated_at' => '2026-07-02 13:58:16',
            ],
            [
                'id' => 6,
                'category_id' => 1,
                'name' => 'Breitling Navitimer 8 Chronograph',
                'slug' => 'breitling-navitimer-8-chronograph',
                'description' => 'A black dial pilot chronograph with steel bracelet, tachymeter bezel and chronometer certification.',
                'price' => 6100,
                'compare_price' => null,
                'stock' => 10,
                'sku' => 'SWH-004',
                'image' => 'products/4v3okJjFu1eG5WjBaCEdiiHbj4OmFOd3QVDyWL33.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:35:49',
                'updated_at' => '2026-07-02 14:41:47',
            ],
            [
                'id' => 7,
                'category_id' => 1,
                'name' => 'Patek Philippe Grand Complications',
                'slug' => 'patek-philippe-grand-complications',
                'description' => 'A skeleton dial watch featuring annual calendar, moonphase and day date functions on a black textile strap.',
                'price' => 145000,
                'compare_price' => null,
                'stock' => 1,
                'sku' => 'SWH-005',
                'image' => 'products/ooSkb7Sncbu25hamw1ZK6PNSjk0KoLca8jIpaemv.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:37:32',
                'updated_at' => '2026-07-02 14:54:11',
            ],
            [
                'id' => 8,
                'category_id' => 1,
                'name' => "IWC Pilot's Watch Chronograph",
                'slug' => 'iwc-pilots-watch-chronograph',
                'description' => 'A blue dial pilot chronograph with day date display and blue rubber strap, built for durability and precision.',
                'price' => 6400,
                'compare_price' => null,
                'stock' => 7,
                'sku' => 'SWH-006',
                'image' => 'products/cVVsxqWQ2olyqKooZKAUrSX7SEBqprZlrk9oqpEi.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:38:52',
                'updated_at' => '2026-07-02 13:57:55',
            ],
            [
                'id' => 9,
                'category_id' => 3,
                'name' => 'Calvin Klein Whimsical',
                'slug' => 'calvin-klein-whimsical',
                'description' => 'A rose gold tone watch with black dial, crystal set bezel and matching bracelet for a modern feminine look.',
                'price' => 250,
                'compare_price' => null,
                'stock' => 25,
                'sku' => 'SWH-007',
                'image' => 'products/IZURTBEO4hZ34kB2iITKU2kA5HRPUpqTPEPMFH34.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:40:06',
                'updated_at' => '2026-07-02 15:34:26',
            ],
            [
                'id' => 10,
                'category_id' => 3,
                'name' => 'Audemars Piguet Royal Oak Diamond',
                'slug' => 'audemars-piguet-royal-oak-diamond',
                'description' => 'A rose gold watch with blue dial, sapphire and diamond set bezel, paired with a light blue leather strap.',
                'price' => 85000,
                'compare_price' => null,
                'stock' => 2,
                'sku' => 'SWH-008',
                'image' => 'products/QJWP6QAMVwJQai8gnzEcPwFKGDPFrsLycnGJxCsi.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:41:45',
                'updated_at' => '2026-07-01 07:41:57',
            ],
            [
                'id' => 11,
                'category_id' => 3,
                'name' => 'Sveston Max Crystal',
                'slug' => 'sveston-max-crystal',
                'description' => 'A gold tone watch with crystal set bezel, striped dial and date display, offering everyday elegance.',
                'price' => 180,
                'compare_price' => null,
                'stock' => 11,
                'sku' => 'SWH-009',
                'image' => 'products/vpJvJOQWcxV4YC27Qn4xGXjYJLIixGfAiUlH7wIv.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:43:00',
                'updated_at' => '2026-07-01 07:43:00',
            ],
            [
                'id' => 12,
                'category_id' => 1,
                'name' => 'Omega Constellation',
                'slug' => 'omega-constellation',
                'description' => 'A two tone steel and rose gold watch with silver dial and Roman numerals, designed for classic wear.',
                'price' => 4800,
                'compare_price' => null,
                'stock' => 9,
                'sku' => 'SWH-0010',
                'image' => 'products/3xDPBYTNsHsjebPfT7zIhCwGMjKvqWjrcan4CqB4.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:44:04',
                'updated_at' => '2026-07-02 13:58:08',
            ],
            [
                'id' => 13,
                'category_id' => 3,
                'name' => 'Cartier Tank Must',
                'slug' => 'cartier-tank-must',
                'description' => 'A steel case watch with white dial, Roman numerals and black leather strap, inspired by timeless design.',
                'price' => 3400,
                'compare_price' => null,
                'stock' => 8,
                'sku' => 'SWH-0011',
                'image' => 'products/iqug2GeWHpmEGkrJctN1u5tplvGD2OubpXBuoBc6.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:45:21',
                'updated_at' => '2026-07-07 05:15:22',
            ],
            [
                'id' => 14,
                'category_id' => 3,
                'name' => 'Rolex Datejust 31',
                'slug' => 'rolex-datejust-31',
                'description' => 'A two tone steel and gold watch with silver dial, fluted bezel and jubilee bracelet.',
                'price' => 12500,
                'compare_price' => null,
                'stock' => 5,
                'sku' => 'SWH-0012',
                'image' => 'products/PMJaQzlj62UppcyotYNTha6oNnm9y1g3DK88QM2R.jpg',
                'is_active' => 1,
                'is_featured' => 0,
                'created_at' => '2026-07-01 07:46:06',
                'updated_at' => '2026-07-01 07:46:06',
            ],
        ]);

        DB::table('sliders')->insert([
            [
                'id' => 1,
                'title' => 'Classic Sophistication',
                'price_label' => null,
                'description' => 'Explore a collection that brings timeless charm and refined style to your everyday look.',
                'button_text' => 'View All Watches',
                'button_link' => null,
                'image' => 'sliders/tKdiVZA5YYYiqRTwzq5lc9kXMHsbfHIZAX0FtNqw.jpg',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => '2026-07-01 06:23:49',
                'updated_at' => '2026-07-02 14:00:20',
            ],
            [
                'id' => 2,
                'title' => 'Elegance Redefined',
                'price_label' => null,
                'description' => 'Discover timepieces crafted with precision, designed to complement every moment of your life.',
                'button_text' => 'Shop Now',
                'button_link' => null,
                'image' => 'sliders/Iy7UhcXouoDk3zYK8RcGEqN7bc4knXA3XtdRNNkX.jpg',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => '2026-07-01 06:26:47',
                'updated_at' => '2026-07-02 14:00:13',
            ],
        ]);

        DB::table('customers')->insert([
            [
                'id' => 1,
                'first_name' => 'James',
                'last_name' => 'Whitfield',
                'email' => 'james.whitfield@example.com',
                'phone' => '+44 7911 123456',
                'address' => '22 Baker Street',
                'city' => 'London',
                'postcode' => 'NW1 6XE',
                'country' => 'United Kingdom',
                'created_at' => '2026-07-07 05:15:22',
                'updated_at' => '2026-07-07 05:15:22',
            ],
        ]);

        DB::table('orders')->insert([
            [
                'id' => 1,
                'customer_id' => 1,
                'order_number' => 'SWH-20260707-A43EFA',
                'status' => 'pending',
                'subtotal' => 3400,
                'total' => 3400,
                'customer_name' => 'James Whitfield',
                'customer_email' => 'james.whitfield@example.com',
                'customer_phone' => '+44 7911 123456',
                'shipping_address' => '22 Baker Street',
                'shipping_city' => 'London',
                'shipping_postcode' => 'NW1 6XE',
                'shipping_country' => 'United Kingdom',
                'notes' => 'Please leave with neighbour if not home.',
                'payment_method' => 'cash_on_delivery',
                'created_at' => '2026-07-07 05:15:22',
                'updated_at' => '2026-07-07 05:25:47',
            ],
        ]);

        DB::table('order_items')->insert([
            [
                'id' => 1,
                'order_id' => 1,
                'product_id' => 13,
                'product_name' => 'Cartier Tank Must',
                'price' => 3400,
                'quantity' => 1,
                'subtotal' => 3400,
                'created_at' => '2026-07-07 05:15:22',
                'updated_at' => '2026-07-07 05:15:22',
            ],
        ]);

        DB::table('contact_messages')->insert([
            [
                'id' => 1,
                'first_name' => 'Sarah',
                'last_name' => 'Collins',
                'email' => 'sarah.collins@example.com',
                'phone' => '+44 7823 456789',
                'subject' => 'Question about Cartier Tank Must availability',
                'message' => 'Hi, I wanted to ask if the Cartier Tank Must is currently in stock and what the estimated delivery time would be to London. Thanks!',
                'is_read' => 1,
                'created_at' => '2026-07-07 05:35:45',
                'updated_at' => '2026-07-07 05:35:51',
            ],
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
