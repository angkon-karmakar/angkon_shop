<?php

namespace Database\Seeders;

use App\Enums\ListingStatus;
use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the store owner (admin), retail categories, and sample store products.
     */
    public function run(): void
    {
        $owner = User::query()->updateOrCreate(
            ['email' => 'owner@angkonshop.local'],
            [
                'name' => 'Angkon Store Owner',
                'password' => 'password123',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // Remove old multi-seller demo user if it has no listings/orders yet.
        $categoriesData = [
            [
                'name' => 'Electronics & Desk',
                'slug' => 'electronics-desk',
                'icon' => '💻',
                'accent_bg' => '#eff6ff',
                'sort_order' => 1,
            ],
            [
                'name' => 'Personal Care',
                'slug' => 'personal-care',
                'icon' => '🧴',
                'accent_bg' => '#fff7ed',
                'sort_order' => 2,
            ],
            [
                'name' => 'Home & Daily Needs',
                'slug' => 'home-daily-needs',
                'icon' => '🏠',
                'accent_bg' => '#f0fdfa',
                'sort_order' => 3,
            ],
            [
                'name' => 'Audio & Accessories',
                'slug' => 'audio-accessories',
                'icon' => '🎧',
                'accent_bg' => '#fdf2f8',
                'sort_order' => 4,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $sampleProducts = [
            [
                'category' => 'electronics-desk',
                'title' => 'Keychron K2 Mechanical Keyboard',
                'slug' => 'keychron-k2-mechanical-keyboard',
                'description' => '75% compact wireless mechanical keyboard with tactile brown switches, aluminum frame, and USB-C cable.',
                'price' => '79.99',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'electronics-desk',
                'title' => '27-inch 4K IPS USB-C Monitor',
                'slug' => '27-inch-4k-ips-usb-c-monitor',
                'description' => 'Crisp 3840x2160 IPS display with 65W USB-C power delivery and height-adjustable stand.',
                'price' => '299.50',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'electronics-desk',
                'title' => 'Logitech MX Master 3S Mouse',
                'slug' => 'logitech-mx-master-3s-mouse',
                'description' => 'Ergonomic productivity mouse with quiet clicks, MagSpeed scroll wheel, and multi-device Bluetooth.',
                'price' => '84.00',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'electronics-desk',
                'title' => 'Minimalist Aluminum Laptop Stand',
                'slug' => 'minimalist-aluminum-laptop-stand',
                'description' => 'Sturdy CNC-machined desk riser with silicone grip pads for 13-inch to 16-inch laptops.',
                'price' => '34.50',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'electronics-desk',
                'title' => 'USB-C 7-in-1 Multiport Hub',
                'slug' => 'usb-c-7-in-1-multiport-hub',
                'description' => '4K HDMI output, 100W PD pass-through, SD/TF card reader, and dual USB 3.0 ports.',
                'price' => '29.00',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'personal-care',
                'title' => 'Hydrating Daily Face Cleanser 200ml',
                'slug' => 'hydrating-daily-face-cleanser-200ml',
                'description' => 'Gentle sulfate-free cleanser with ceramides and hyaluronic acid for everyday skin barrier care.',
                'price' => '16.50',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'personal-care',
                'title' => 'SPF 50+ Lightweight Sunscreen Gel',
                'slug' => 'spf-50-lightweight-sunscreen-gel',
                'description' => 'Non-greasy broad-spectrum UV protection with zero white cast for humid weather.',
                'price' => '19.00',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'personal-care',
                'title' => 'Vitamin C Brightening Serum 30ml',
                'slug' => 'vitamin-c-brightening-serum-30ml',
                'description' => 'Stabilized 15% Vitamin C + Ferulic Acid formula in UV-shielded dropper bottle.',
                'price' => '24.99',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'personal-care',
                'title' => 'Repairing Hand & Body Lotion 400ml',
                'slug' => 'repairing-hand-body-lotion-400ml',
                'description' => 'Fragrance-free daily moisturizing lotion enriched with shea butter and niacinamide.',
                'price' => '14.25',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'personal-care',
                'title' => 'Mint Herbal Lip Balm Duo',
                'slug' => 'mint-herbal-lip-balm-duo',
                'description' => 'Two-pack nourishing beeswax and vitamin E lip balms for dry weather protection.',
                'price' => '7.50',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'home-daily-needs',
                'title' => 'Insulated Stainless Water Bottle 1L',
                'slug' => 'insulated-stainless-water-bottle-1l',
                'description' => 'Double-wall vacuum insulated bottle keeping drinks cold 24h or hot 12h.',
                'price' => '22.00',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'home-daily-needs',
                'title' => 'Rechargeable LED Desk Lamp',
                'slug' => 'rechargeable-led-desk-lamp',
                'description' => 'Eye-care dimmable desk lamp with 3 color temperatures and USB-C charging.',
                'price' => '27.99',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'home-daily-needs',
                'title' => 'Desk Mat Wool Felt (Draft)',
                'slug' => 'desk-mat-wool-felt-draft',
                'description' => 'Unpublished draft product hidden from customers until published by the store owner.',
                'price' => '24.00',
                'status' => ListingStatus::Draft,
            ],
            [
                'category' => 'audio-accessories',
                'title' => 'Sony WH-1000XM5 Headphones',
                'slug' => 'sony-wh-1000xm5-headphones',
                'description' => 'Noise-canceling over-ear Bluetooth headphones in matte black with carrying case.',
                'price' => '249.00',
                'status' => ListingStatus::Active,
            ],
            [
                'category' => 'audio-accessories',
                'title' => 'Samsung T7 1TB Portable SSD',
                'slug' => 'samsung-t7-1tb-portable-ssd',
                'description' => 'High-speed external NVMe USB 3.2 Gen 2 SSD in metallic grey.',
                'price' => '95.00',
                'status' => ListingStatus::Sold,
            ],
        ];

        foreach ($sampleProducts as $item) {
            $categoryId = $categories[$item['category']]->id;

            Listing::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $owner->id,
                    'category_id' => $categoryId,
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'status' => $item['status'],
                ]
            );
        }
    }
}
