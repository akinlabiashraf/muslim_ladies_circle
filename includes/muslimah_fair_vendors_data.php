<?php
/**
 * Muslimah Fair 2026 — Master Exhibitors & Vendors Data
 * Source: Muslimah Business Fair 2026.docx (35 confirmed vendors, scaling to 60)
 *
 * HOW TO ADD OR UPGRADE A VENDOR:
 * - Add a new entry to $mf_vendors below.
 * - To upgrade any vendor to a Featured Spotlight card with clickable contacts/flyer,
 *   simply add 'featured' => true along with 'phone', 'phone_link', 'instagram', 'ig_url',
 *   'email', 'tagline', and/or 'flyer'.
 */

$mf_vendor_categories = [
    'fashion' => [
        'label' => 'Modest Fashion & Abayas',
        'short' => 'Fashion',
        'icon'  => 'fa-solid fa-shirt',
        'color' => 'fashion',
    ],
    'food' => [
        'label' => 'Food, Bakery & Drinks',
        'short' => 'Food & Drinks',
        'icon'  => 'fa-solid fa-utensils',
        'color' => 'food',
    ],
    'fragrance' => [
        'label' => 'Perfumes & Fragrances',
        'short' => 'Fragrances',
        'icon'  => 'fa-solid fa-spray-can-sparkles',
        'color' => 'fragrance',
    ],
    'books' => [
        'label' => 'Books, Toys & Islamic Edu',
        'short' => 'Books & Edu',
        'icon'  => 'fa-solid fa-book-open',
        'color' => 'books',
    ],
    'accessories' => [
        'label' => 'Jewelry, Crafts & Bags',
        'short' => 'Jewelry & Crafts',
        'icon'  => 'fa-solid fa-gem',
        'color' => 'accessories',
    ],
    'lifestyle' => [
        'label' => 'Home, Travel & Services',
        'short' => 'Lifestyle & Services',
        'icon'  => 'fa-solid fa-sparkles',
        'color' => 'lifestyle',
    ],
];

$mf_vendors = [
    // --- FEATURED SPOTLIGHT EXHIBITORS (With Flyer / Full Contacts) ---
    [
        'name'       => 'Bailey Thomas Lagos',
        'owner'      => 'Monisola Thomas',
        'monogram'   => 'OBOT',
        'tagline'    => 'Fashion. Style. Elegance.',
        'category'   => 'fashion',
        'offerings'  => "Modest Women's Wear, Accessories, Gifts & More",
        'tag_no'     => '8',
        'phone'      => '08174721406',
        'phone_link' => '+2348174721406',
        'instagram'  => '@baileythomaslagos',
        'ig_url'     => 'https://www.instagram.com/baileythomaslagos/',
        'email'      => 'baileythomaslagos@gmail.com',
        'flyer'      => 'assets/img/mlc/muslimah-fair-2026-flyer.jpg?v=2',
        'featured'   => true,
    ],

    // --- MODEST FASHION & ABAYAS ---
    [
        'name'      => 'Cotton Field',
        'owner'     => '',
        'category'  => 'fashion',
        'offerings' => 'Quality Garments & Modest Apparel',
        'tag_no'    => '',
    ],
    [
        'name'      => 'Zarafa Couture',
        'owner'     => 'Hamdallah',
        'category'  => 'fashion',
        'offerings' => 'Fashion — Ready-to-Wear (RTW)',
        'tag_no'    => '12',
    ],
    [
        'name'      => 'Saquil Label',
        'owner'     => 'Sakinah Olajide',
        'category'  => 'fashion',
        'offerings' => 'Contemporary Modest Fashion',
        'tag_no'    => '17',
    ],
    [
        'name'      => 'Bosh Designs',
        'owner'     => 'Bola Ramos',
        'category'  => 'fashion',
        'offerings' => 'Fashion — Ready-to-Wear (RTW) Clothes',
        'tag_no'    => '26',
    ],
    [
        'name'      => 'Sisters Style Studio',
        'owner'     => 'Mariam Adamu',
        'category'  => 'fashion',
        'offerings' => 'Fashion — Modest Wears',
        'tag_no'    => '27',
    ],
    [
        'name'      => 'Sabs Clothier',
        'owner'     => 'Halima Sulaiman',
        'category'  => 'fashion',
        'offerings' => 'Fashion — Ready-to-Wear (RTW) Clothes',
        'tag_no'    => '10',
    ],
    [
        'name'      => 'Beige Woman',
        'owner'     => 'Rukaiya Alimson',
        'category'  => 'fashion',
        'offerings' => 'Fashion — Luxury Silk Scarves',
        'tag_no'    => '11',
    ],
    [
        'name'      => 'Crafted by Zayna',
        'owner'     => 'Aminat Raji',
        'category'  => 'fashion',
        'offerings' => 'Fashion — Abayas, Jilbabs & Modest Sets',
        'tag_no'    => '33',
    ],

    // --- FOOD, BAKERY & DRINKS ---
    [
        'name'      => 'Ginger Up',
        'owner'     => '',
        'category'  => 'food',
        'offerings' => 'Fresh Spiced Ginger & Natural Drinks',
        'tag_no'    => '',
    ],
    [
        'name'      => 'Ojoye Noheem Abimbola',
        'owner'     => 'Ojoye Noheem Abimbola',
        'category'  => 'food',
        'offerings' => 'Authentic Jollof Rice & Amala',
        'tag_no'    => '7',
    ],
    [
        'name'      => 'Sister Loaves',
        'owner'     => 'Omolara Giwa',
        'category'  => 'food',
        'offerings' => 'Freshly Baked Bread & Pastries',
        'tag_no'    => '23',
    ],
    [
        'name'      => 'Barakat Tasty',
        'owner'     => 'Barakat Bello',
        'category'  => 'food',
        'offerings' => 'Gourmet Small Chops & Platters',
        'tag_no'    => '24',
    ],
    [
        'name'      => 'Beebams Bakery',
        'owner'     => 'Barakah Saba',
        'category'  => 'food',
        'offerings' => 'Fresh Waffles & Sandwiches',
        'tag_no'    => '22',
    ],
    [
        'name'      => 'Pearly Lounge',
        'owner'     => 'Raheema Abdul Muiz',
        'category'  => 'food',
        'offerings' => 'Artisan Pastries & Cupcakes',
        'tag_no'    => '15',
    ],
    [
        'name'      => 'Kayla Drinks',
        'owner'     => 'Ala Hadiza',
        'category'  => 'food',
        'offerings' => 'Chilled Local Fresh Drinks',
        'tag_no'    => '',
    ],
    [
        'name'      => 'House of Juice by Ola',
        'owner'     => 'Ganiyat Adebale',
        'category'  => 'food',
        'offerings' => 'Freshly Pressed Juices & Drinks',
        'tag_no'    => '9',
    ],
    [
        'name'      => 'Skays Natural',
        'owner'     => 'Nafisa Sani Bulama',
        'category'  => 'food',
        'offerings' => 'Natural Drinks, Pure Honey, Soap, Kulikuli & Kilishi',
        'tag_no'    => '30',
    ],
    [
        'name'      => 'Keenah Foods',
        'owner'     => 'Fatai Sekinah',
        'category'  => 'food',
        'offerings' => 'Savory Snacks & Nibbles',
        'tag_no'    => '13',
    ],
    [
        'name'      => 'Rashy Foods',
        'owner'     => 'Rasheedat Azeez',
        'category'  => 'food',
        'offerings' => 'Premium Ogi & Traditional Food Staples',
        'tag_no'    => '28',
    ],

    // --- PERFUMES & FRAGRANCES ---
    [
        'name'      => 'Sudanese Perfume',
        'owner'     => 'Fatimah Salih',
        'category'  => 'fragrance',
        'offerings' => 'Signature Perfumes & Traditional Bakhoor',
        'tag_no'    => '20',
    ],
    [
        'name'      => 'Perfume Elysium',
        'owner'     => 'Abdulazeez Lateefah',
        'category'  => 'fragrance',
        'offerings' => 'Fine Fragrances & Luxury Scents',
        'tag_no'    => '29',
    ],
    [
        'name'      => 'Hajia Fragrance',
        'owner'     => 'Sarat Kareem',
        'category'  => 'fragrance',
        'offerings' => 'Oud, Arabian & Signature Fragrances',
        'tag_no'    => '14',
    ],
    [
        'name'      => 'MSA',
        'owner'     => 'Bilikisu Buhari',
        'category'  => 'fragrance',
        'offerings' => 'Lale (Henna), Perfumes & Refreshing Drinks',
        'tag_no'    => '21',
    ],

    // --- BOOKS, TOYS & ISLAMIC EDUCATION ---
    [
        'name'      => 'Royes Books & Toys',
        'owner'     => 'Akintola Rofiat',
        'category'  => 'books',
        'offerings' => "Children's Books & Educational Toys",
        'tag_no'    => '19',
    ],
    [
        'name'      => 'Shades of Ramadan',
        'owner'     => 'Zulfah Bukola',
        'category'  => 'books',
        'offerings' => 'Islamic Education — Books, Journals & Gift Sets',
        'tag_no'    => '32',
    ],
    [
        'name'      => 'Wiebee Concept',
        'owner'     => 'Rahamah Ghafar',
        'category'  => 'books',
        'offerings' => 'Curated Books & Reading Materials',
        'tag_no'    => '35',
    ],

    // --- JEWELRY, CRAFTS & ACCESSORIES ---
    [
        'name'      => 'Glamour Gems',
        'owner'     => 'Toyin Salau',
        'category'  => 'accessories',
        'offerings' => 'Jewelry, Turbans & Fashion Accessories',
        'tag_no'    => '25',
    ],
    [
        'name'      => 'Omolayo Varieties',
        'owner'     => 'Akintola Shakirah',
        'category'  => 'accessories',
        'offerings' => 'Jewelry, Intimate Wear & Home Cleaning Products',
        'tag_no'    => '18',
    ],
    [
        'name'      => 'Safryan Craft',
        'owner'     => 'Safnan Dhikrullahi',
        'category'  => 'accessories',
        'offerings' => 'Artisan Handmade Crochet Bags',
        'tag_no'    => '34',
    ],

    // --- HOME, TRAVEL & LIFESTYLE SERVICES ---
    [
        'name'      => 'K and K Travels',
        'owner'     => 'Kemi Adebale',
        'category'  => 'lifestyle',
        'offerings' => 'Travel Planning, Tours & Ticketing Services',
        'tag_no'    => '9',
    ],
    [
        'name'      => 'Elures Moment & Maison',
        'owner'     => 'Yahaya Maryam Adewale',
        'category'  => 'lifestyle',
        'offerings' => 'Premium Liquid Soap & Scented Handwash',
        'tag_no'    => '31',
    ],
    [
        'name'      => 'Alberica Exclusive Services',
        'owner'     => 'Sanusi Abiola',
        'category'  => 'lifestyle',
        'offerings' => 'Exclusive Lifestyle Services • Confirmed Exhibitor',
        'tag_no'    => '16',
    ],
    [
        'name'      => 'Oladunni Animashaun',
        'owner'     => 'Oladunni Animashaun',
        'category'  => 'lifestyle',
        'offerings' => 'Confirmed Exhibitor • Muslimah Fair 2026',
        'tag_no'    => '',
    ],
    [
        'name'      => 'Summar Ghafar',
        'owner'     => 'Summar Ghafar',
        'category'  => 'lifestyle',
        'offerings' => 'Confirmed Exhibitor • Muslimah Fair 2026',
        'tag_no'    => '36',
    ],
];

if (!function_exists('mf_get_initials')) {
    function mf_get_initials($name, $monogram = '') {
        if (!empty($monogram)) {
            return strtoupper($monogram);
        }
        $clean = preg_replace('/[^A-Za-z0-9\s]/', '', $name);
        $words = preg_split('/\s+/', trim($clean));
        if (count($words) === 1) {
            return strtoupper(substr($words[0], 0, 2));
        }
        return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
    }
}
