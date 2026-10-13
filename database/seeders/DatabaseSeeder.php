<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\CustomerEnquiry;
use App\Models\DealerApplication;
use App\Models\Faq;
use App\Models\HomepageSlide;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Admin User
        User::updateOrCreate(
            ['email' => 'admin@preptora.com'],
            [
                'name' => 'PREPTORA Administrator',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Password@123')),
                'is_admin' => true,
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Create Categories
        $chimneyCat = ProductCategory::updateOrCreate(
            ['slug' => 'kitchen-chimney'],
            [
                'name' => 'Kitchen Chimney',
                'tagline' => 'Powerful Suction. Smoke-Free Kitchen.',
                'description' => 'Engineered for Indian cooking styles with heavy spices and deep frying. Featuring high-efficiency BLDC motors, gesture controls, and filterless thermal auto-clean technology.',
                'image' => '/images/categories/kitchen-chimney.jpg',
                'banner_image' => '/images/slides/slide-2-chimney.jpg',
                'icon' => 'flame',
                'display_order' => 1,
                'is_active' => true,
                'meta_title' => 'PREPTORA Kitchen Chimneys - Powerful BLDC Filterless Chimneys',
                'meta_description' => 'Explore PREPTORA premium kitchen chimneys. Designed for smokeless, quiet, and spotless modern kitchens with filterless and thermal auto-clean technology.',
            ]
        );

        $roCat = ProductCategory::updateOrCreate(
            ['slug' => 'ro-water-purifier'],
            [
                'name' => 'RO Water Purifier',
                'tagline' => 'Pure Water. Healthier Families.',
                'description' => 'Multi-stage water purification systems combining RO, UV, UF, and mineral infusion technologies. Delivering 100% pure, healthy, and crystal-clear drinking water for your family.',
                'image' => '/images/categories/ro-water-purifier.jpg',
                'banner_image' => '/images/slides/slide-3-ro-purifier.jpg',
                'icon' => 'droplet',
                'display_order' => 2,
                'is_active' => true,
                'meta_title' => 'PREPTORA RO Water Purifiers - Multi-Stage Pure Water Solutions',
                'meta_description' => 'Discover PREPTORA RO water purifiers with advanced multi-stage filtration, mineral fortification, and smart digital monitoring for pure living.',
            ]
        );

        // 3. Create EXACT THREE Homepage Slides (Visual Reference Sequence)
        HomepageSlide::truncate();

        HomepageSlide::create([
            'slide_order' => 1,
            'theme' => 'dark',
            'badge' => 'Complete Home Solutions',
            'headline' => 'SMART LIVING, PURE LIVING',
            'supporting_text' => 'Premium Kitchen Chimneys & RO Water Purifiers for a healthier and cleaner home.',
            'image_path' => '/images/slides/slide-1-all-products.jpg',
            'primary_button_text' => 'EXPLORE ALL PRODUCTS',
            'primary_button_url' => '/products',
            'secondary_button_text' => 'WATCH VIDEO',
            'secondary_button_url' => '#watch-video',
            'features' => [
                'Advanced Technology',
                'Premium Design',
                'Better Health & Hygiene',
                'Trusted Quality'
            ],
            'is_active' => true,
        ]);

        HomepageSlide::create([
            'slide_order' => 2,
            'theme' => 'dark',
            'badge' => 'PREPTORA KITCHEN SOLUTIONS',
            'headline' => 'POWERFUL PERFORMANCE, ELEGANT DESIGN',
            'supporting_text' => 'Discover premium Kitchen Chimneys designed for modern kitchens, powerful ventilation, and a refined cooking experience.',
            'image_path' => '/images/slides/slide-2-chimney.jpg',
            'primary_button_text' => 'EXPLORE CHIMNEYS',
            'primary_button_url' => '/products/kitchen-chimney',
            'secondary_button_text' => 'VIEW FEATURES',
            'secondary_button_url' => '/products/kitchen-chimney',
            'features' => [
                'Filterless Technology',
                'BLDC Motor',
                'Touch & Motion Sensor',
                'Low Noise'
            ],
            'is_active' => true,
        ]);

        HomepageSlide::create([
            'slide_order' => 3,
            'theme' => 'water',
            'badge' => 'PREPTORA PURE WATER SOLUTIONS',
            'headline' => 'PURE WATER, HEALTHIER LIVING',
            'supporting_text' => 'Explore water purification solutions created for the needs of modern homes.',
            'image_path' => '/images/slides/slide-3-ro-purifier.jpg',
            'primary_button_text' => 'EXPLORE WATER PURIFIERS',
            'primary_button_url' => '/products/ro-water-purifier',
            'secondary_button_text' => 'GET ENQUIRY',
            'secondary_button_url' => '#get-enquiry',
            'features' => [
                'Modern Purification',
                'Thoughtful Design',
                'Everyday Convenience',
                'Customer Support'
            ],
            'is_active' => true,
        ]);

        // 4. Create Products Matching Reference Design
        // Product 1: Galaxy 90 CM BLDC+
        $p1 = Product::updateOrCreate(
            ['slug' => 'preptora-galaxy-90-curve-chimney'],
            [
                'category_id' => $chimneyCat->id,
                'name' => 'Galaxy 90 CM BLDC+',
                'model_code' => 'PRP-CH-GLX90',
                'tagline' => 'Premium Electric Kitchen Chimney (Curved Shape)',
                'short_description' => 'Curved tempered glass designer chimney with 1900 m³/hr suction, smart motion sensor control, and 100% copper BLDC motor.',
                'description' => 'Experience next-generation kitchen ventilation with PREPTORA Galaxy BLDC+ filterless chimney. Engineered for high performance, whisper-quiet operation, and effortless gesture control. Designed to tackle high-smoke Indian frying and grilling, it features an intelligent wave-to-operate gesture sensor, thermal auto-clean technology that melts away accumulated grease at the press of a button, and a durable oil collector cup for clean maintenance.',
                'mrp' => 52990.00,
                'price' => 42490.00,
                'badge' => 'Best Seller',
                'main_image' => '/images/products/galaxy-90-curve.jpg',
                'warranty_summary' => 'Lifetime on BLDC Motor, 1 Year Comprehensive',
                'key_features' => [
                    'Suction Power: 1900 m³/hr',
                    '9 Speed Levels',
                    'Filterless Technology',
                    'Touch & Motion Sensor',
                    'Low Noise Operation',
                    'Energy Efficient BLDC Motor'
                ],
                'is_featured' => true,
                'is_active' => true,
                'display_order' => 1,
                'meta_title' => 'Galaxy 90 CM BLDC+ | PREPTORA Curved Kitchen Chimney',
                'meta_description' => 'Explore the Galaxy 90 CM BLDC+ Chimney. 1900 m3/hr suction, 9 speed levels, filterless tech, touch & motion sensor, and curved glass.',
            ]
        );

        $this->seedSpecs($p1, [
            ['Model Name', 'Galaxy 90/75/60 CM BLDC+', true],
            ['Size', '90 CM (Also available in 75 CM & 60 CM)', true],
            ['Suction Power', '1900 m³/hr Suction Power', true],
            ['Speed Levels', '9 Speed Levels', true],
            ['Motor Type', '100% Copper Brushless BLDC Inverter Motor', true],
            ['Control Type', 'Wave Motion Gesture Sensor + Touch Control', true],
            ['Filter Type', 'Filterless Thermal Auto-Clean Technology', true],
            ['Noise Level', 'Low Noise Operation (<52 dB)', true],
            ['Lighting', 'Dual High-Lumen Warm LED Spotlights', false],
            ['Finish / Material', 'Curved Tempered Black Glass & Matt Body', false],
            ['Oil Collector', 'Detachable Stainless Steel Oil Collector', false],
            ['Gross Weight', '18 KG (approx)', false],
            ['External Dimensions', '900 × 500 × 510 MM', false],
        ]);

        $this->seedGallery($p1, [
            ['/images/products/galaxy-90-curve.jpg', 'Front Curved Angle View', true],
            ['/images/products/galaxy-60-tshape.jpg', 'Isometric Side Profile', false],
            ['/images/products/sleek-incline-90.jpg', 'Under-Canopy Intake Grid', false],
            ['/images/technology/chimney-airflow-tech.jpg', 'High-Speed Suction Airflow', false],
        ]);

        // Product 2: Galaxy 75 CM BLDC
        $p2 = Product::updateOrCreate(
            ['slug' => 'preptora-galaxy-60-t-shape-chimney'],
            [
                'category_id' => $chimneyCat->id,
                'name' => 'Galaxy 75 CM BLDC',
                'model_code' => 'PRP-CH-GLX75',
                'tagline' => 'Architectural Kitchen Chimney with High Smoke Intake',
                'short_description' => 'Versatile 75cm width kitchen chimney with 1900 m³/hr suction, 9 speed levels, filterless thermal clean, and gesture sensor.',
                'description' => 'Engineered for modern Indian apartments and modular kitchens with 3 to 4 burner hobs. The Galaxy 75 CM BLDC combines commercial-grade suction power with elegant minimalism. The brushless BLDC motor saves up to 50% energy while delivering maximum smoke extraction.',
                'mrp' => 49990.00,
                'price' => 42490.00,
                'badge' => null,
                'main_image' => '/images/products/galaxy-60-tshape.jpg',
                'warranty_summary' => 'Lifetime on Motor, 1 Year Comprehensive',
                'key_features' => [
                    'Suction Power: 1900 m³/hr',
                    '9 Speed Levels',
                    'Filterless Technology',
                    'Touch & Motion Sensor',
                    'Low Noise Operation',
                    'Energy Efficient BLDC Motor'
                ],
                'is_featured' => true,
                'is_active' => true,
                'display_order' => 2,
                'meta_title' => 'Galaxy 75 CM BLDC | PREPTORA Kitchen Chimney',
                'meta_description' => 'Galaxy 75 CM BLDC Chimney. 1900 m3/hr suction, 9 speed controls, thermal clean, motion sensor.',
            ]
        );

        $this->seedSpecs($p2, [
            ['Model Name', 'Galaxy 75 CM BLDC', true],
            ['Size', '75 CM (Ideal for 3-4 burner cooktops)', true],
            ['Suction Power', '1900 m³/hr Suction Power', true],
            ['Speed Levels', '9 Speed Levels', true],
            ['Motor Type', '100% Copper Brushless BLDC Motor', true],
            ['Control Type', 'Wave Motion Gesture Sensor + Touch Panel', true],
            ['Filter Type', 'Filterless Thermal Auto-Clean Technology', true],
            ['Noise Level', 'Low Noise Operation (<54 dB)', true],
            ['Lighting', 'Dual High-Lumen LED Lamps', false],
            ['Finish / Material', 'Black Glass Fascia & Stainless Steel Structure', false],
            ['Gross Weight', '16.5 KG (approx)', false],
            ['External Dimensions', '750 × 500 × 510 MM', false],
        ]);

        $this->seedGallery($p2, [
            ['/images/products/galaxy-60-tshape.jpg', 'Main Front View', true],
            ['/images/products/galaxy-90-curve.jpg', 'Angle Perspective', false],
            ['/images/technology/chimney-airflow-tech.jpg', 'Centrifugal Fan Details', false],
        ]);

        // Product 3: Galaxy 60 CM BLDC
        $p3 = Product::updateOrCreate(
            ['slug' => 'preptora-sleek-incline-90-chimney'],
            [
                'category_id' => $chimneyCat->id,
                'name' => 'Galaxy 60 CM BLDC',
                'model_code' => 'PRP-CH-GLX60',
                'tagline' => 'Compact High-Suction Chimney for 2-3 Burner Stoves',
                'short_description' => 'Space-saving 60cm width with uncompromising 1900 m³/hr suction, 9 speed levels, gesture controls, and filterless clean.',
                'description' => 'Experience open-space cooking with Galaxy 60 CM BLDC. The compact footprint fits seamlessly between upper modular wall cabinets while delivering commercial-grade extraction power for intense Indian tadka and frying.',
                'mrp' => 48990.00,
                'price' => 42490.00,
                'badge' => null,
                'main_image' => '/images/products/sleek-incline-90.jpg',
                'warranty_summary' => 'Lifetime on BLDC Motor, 1 Year Comprehensive',
                'key_features' => [
                    'Suction Power: 1900 m³/hr',
                    '9 Speed Levels',
                    'Filterless Technology',
                    'Touch & Motion Sensor',
                    'Low Noise Operation',
                    'Energy Efficient BLDC Motor'
                ],
                'is_featured' => true,
                'is_active' => true,
                'display_order' => 3,
                'meta_title' => 'Galaxy 60 CM BLDC | PREPTORA Kitchen Chimney',
                'meta_description' => 'Galaxy 60 CM BLDC Chimney with 1900 m3/hr suction, 9 speeds, motion sensor, and filterless clean.',
            ]
        );

        $this->seedSpecs($p3, [
            ['Model Name', 'Galaxy 60 CM BLDC', true],
            ['Size', '60 CM (Ideal for 2-3 burner cooktops)', true],
            ['Suction Power', '1900 m³/hr Suction Power', true],
            ['Speed Levels', '9 Speed Levels', true],
            ['Motor Type', '100% Copper Brushless BLDC Motor', true],
            ['Control Type', 'Wave Motion Gesture Sensor + Touch Control', true],
            ['Filter Type', 'Filterless Thermal Auto-Clean Technology', true],
            ['Noise Level', 'Low Noise Operation (<54 dB)', true],
            ['Gross Weight', '15.2 KG (approx)', false],
            ['External Dimensions', '600 × 500 × 510 MM', false],
        ]);

        $this->seedGallery($p3, [
            ['/images/products/sleek-incline-90.jpg', 'Main Front Slanted View', true],
            ['/images/products/galaxy-90-curve.jpg', 'Wall-Mounted Perspective', false],
        ]);

        // Product 4: Aqua Pure Pro
        $p4 = Product::updateOrCreate(
            ['slug' => 'preptora-aquapure-10l-ro-water-purifier'],
            [
                'category_id' => $roCat->id,
                'name' => 'Aqua Pure Pro',
                'model_code' => 'PRP-RO-AQPRO',
                'tagline' => 'Multi-Stage Purity with Mineral Balance Technology',
                'short_description' => 'Multi-stage RO + UV + UF water purifier with essential mineral enrichment, large storage capacity, and smart LED status display.',
                'description' => 'The PREPTORA Aqua Pure Pro delivers crystal-clear, sweet-tasting drinking water even from high-TDS borewell or municipal sources (up to 2000 ppm). Built with a certified high-recovery RO membrane, post-carbon polishing, and active mineralizer cartridge that reintroduces vital calcium and magnesium.',
                'mrp' => 19990.00,
                'price' => null, // Display as "On Request" matching reference image
                'badge' => 'New Launch',
                'main_image' => '/images/products/aquapure-10l-ro.jpg',
                'warranty_summary' => '1 Year Comprehensive Warranty',
                'key_features' => [
                    'RO + UV + UF Technology',
                    'Mineral Enriched Water',
                    'Large Storage Capacity',
                    'Smart LED Indicator'
                ],
                'is_featured' => true,
                'is_active' => true,
                'display_order' => 4,
                'meta_title' => 'Aqua Pure Pro | PREPTORA RO Water Purifier',
                'meta_description' => 'PREPTORA Aqua Pure Pro RO Water Purifier with RO+UV+UF filtration, mineral enrichment, and smart LED indicator.',
            ]
        );

        $this->seedSpecs($p4, [
            ['Technology', 'RO + UV + UF + Mineral Cartridge', true],
            ['Purification Stages', '8 Progressive Multi-Stage Purification', true],
            ['Storage Capacity', '10 Litres Food-Grade Antibacterial Tank', true],
            ['Purification Rate', 'Up to 15 Litres / Hour', true],
            ['TDS Handling', 'Up to 2,000 mg/L (ppm)', true],
            ['Indicator', 'Smart LED Power & Purification Indicator', true],
            ['Mounting Type', 'Wall-Mount & Countertop Placement', false],
            ['Dimensions', '380 × 280 × 510 MM', false],
            ['Weight', '8.9 KG (approx)', false],
        ]);

        $this->seedGallery($p4, [
            ['/images/products/aquapure-10l-ro.jpg', 'Front Countertop View', true],
            ['/images/categories/ro-water-purifier.jpg', 'Lifestyle Poured Glass View', false],
        ]);

        // Product 5: Aqua Fresh
        $p5 = Product::updateOrCreate(
            ['slug' => 'preptora-hydroclean-copper-ro-water-purifier'],
            [
                'category_id' => $roCat->id,
                'name' => 'Aqua Fresh',
                'model_code' => 'PRP-RO-AQFRSH',
                'tagline' => 'Fresh, Pure Water Fortified with Essential Health Minerals',
                'short_description' => 'Multi-stage RO + UV + UF purifier with mineral enrichment, anti-microbial tank, and compact countertop footprint.',
                'description' => 'Combines modern reverse osmosis science with mineral replenishment. The PREPTORA Aqua Fresh removes heavy metals, dissolved solids, bacteria, and viruses while maintaining balanced pH and fresh taste.',
                'mrp' => 17990.00,
                'price' => null, // "On Request"
                'badge' => null,
                'main_image' => '/images/products/hydroclean-copper-ro.jpg',
                'warranty_summary' => '1 Year Comprehensive Warranty',
                'key_features' => [
                    'RO + UV + UF Technology',
                    'Mineral Enriched Water',
                    'Large Storage Capacity',
                    'Smart LED Indicator'
                ],
                'is_featured' => true,
                'is_active' => true,
                'display_order' => 5,
                'meta_title' => 'Aqua Fresh | PREPTORA RO Water Purifier',
                'meta_description' => 'Aqua Fresh RO Water Purifier with multi-stage filtration, mineral enrichment, and clean taste.',
            ]
        );

        $this->seedSpecs($p5, [
            ['Technology', 'RO + UV + UF Multi-Stage', true],
            ['Storage Capacity', '9 Litres Sealed Storage', true],
            ['Purification Rate', '14 Litres / Hour', true],
            ['TDS Support', 'Up to 1,800 PPM', true],
            ['Display', 'Smart LED Status Indicators', false],
            ['Dimensions', '360 × 260 × 490 MM', false],
        ]);

        $this->seedGallery($p5, [
            ['/images/products/hydroclean-copper-ro.jpg', 'Front Display View', true],
            ['/images/products/aquapure-10l-ro.jpg', 'Side Perspective', false],
        ]);

        // Product 6: Aqua Elite
        $p6 = Product::updateOrCreate(
            ['slug' => 'preptora-purelife-undersink-ro-water-purifier'],
            [
                'category_id' => $roCat->id,
                'name' => 'Aqua Elite',
                'model_code' => 'PRP-RO-AQELITE',
                'tagline' => 'High-Capacity Pure Water with Active Copper Fortification',
                'short_description' => 'Multi-stage RO + UV + UF system with active copper infusion, high flow rate, and premium digital control panel.',
                'description' => 'PREPTORA Aqua Elite delivers premium purity with active copper infusion that automatically micro-doses pure copper ions for immunity and digestive wellness. Built for discerning homes that demand the cleanest water.',
                'mrp' => 23990.00,
                'price' => null, // "On Request"
                'badge' => null,
                'main_image' => '/images/products/purelife-undersink-ro.jpg',
                'warranty_summary' => '1 Year Comprehensive Warranty',
                'key_features' => [
                    'RO + UV + UF Technology',
                    'Copper Infusion',
                    'Large Storage Capacity',
                    'Smart Digital Display'
                ],
                'is_featured' => true,
                'is_active' => true,
                'display_order' => 6,
                'meta_title' => 'Aqua Elite | PREPTORA RO Water Purifier',
                'meta_description' => 'Aqua Elite RO Water Purifier. Copper infusion, multi-stage filtration, smart digital monitoring.',
            ]
        );

        $this->seedSpecs($p6, [
            ['Technology', 'RO + UV + UF + Copper Ionic Infusion', true],
            ['Storage Capacity', '12 Litres UV-Sterilized Reservoir', true],
            ['Purification Rate', '18 Litres / Hour High Flow', true],
            ['TDS Support', 'Up to 2,500 PPM', true],
            ['Display', 'Interactive Digital Purity & TDS Display', true],
            ['Dimensions', '390 × 290 × 520 MM', false],
        ]);

        $this->seedGallery($p6, [
            ['/images/products/purelife-undersink-ro.jpg', 'Front View', true],
        ]);

        // 5. Seed Blog Articles (Phase 12)
        $articles = [
            [
                'title' => 'How to Choose the Right Kitchen Chimney for Your Home',
                'slug' => 'how-to-choose-the-right-kitchen-chimney',
                'category' => 'Kitchen Chimney',
                'excerpt' => 'A comprehensive buying guide covering chimney suction capacity, filterless BLDC technology, ducting requirements, and ideal sizes for Indian cooking.',
                'content' => "<p class='lead'>Selecting the ideal kitchen chimney is essential for Indian homes where deep frying, fragrant spices, and tadka generate substantial fumes and airborne oil droplets.</p><h3>1. Suction Capacity (m³/hr)</h3><p>For moderate cooking on 2-3 burner cooktops, a suction power of 1200 m³/hr is sufficient. For heavy cooking, multiple daily meals, or deep frying across 3 to 5 burners, choose a high-capacity model with 1350 to 1900 m³/hr suction.</p><h3>2. Size Matching (60cm vs 75cm vs 90cm)</h3><p>Choose 60cm for 2 to 3 burner stoves, 75cm for 3 to 4 burner stoves, and 90cm for 4 to 5 burner stoves.</p><h3>3. Filterless vs Baffle Technology</h3><p>Filterless chimneys utilize high-speed centrifugal motor rotation to push grease directly into an external stainless steel oil cup, eliminating the weekly chore of scrubbing greasy mesh filters.</p>",
                'featured_image' => '/images/blog/blog-chimney-choice.jpg',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Benefits of RO Water Purifier for a Healthy Lifestyle',
                'slug' => 'understanding-ro-uv-uf-technologies',
                'category' => 'RO Water Purifier',
                'excerpt' => 'Discover how modern multi-stage RO, UV, and UF filtration systems eliminate contaminants while replenishing healthy essential minerals.',
                'content' => "<p class='lead'>Water quality varies dramatically across Indian cities and residential societies. Understanding how reverse osmosis safeguards your family's health is the first step toward pure living.</p><h3>The Role of Multi-Stage Filtration</h3><p>Reverse Osmosis (RO) forces pressurized water through a microscopic 0.0001-micron semi-permeable membrane, rejecting heavy metals like lead, arsenic, and excess total dissolved solids (TDS).</p><h3>Mineral Retention & Alkaline Balance</h3><p>PREPTORA RO water purifiers incorporate a post-RO mineral balance cartridge to reintroduce essential calcium, magnesium, and trace minerals.</p>",
                'featured_image' => '/images/blog/blog-ro-benefits.jpg',
                'published_at' => now()->subDays(9),
            ],
            [
                'title' => 'Chimney Maintenance Tips for Long Life',
                'slug' => 'kitchen-chimney-cleaning-and-maintenance',
                'category' => 'Kitchen Chimney',
                'excerpt' => 'Simple, practical maintenance guidelines to keep your chimney operating at peak suction and whisper-quiet performance for decades.',
                'content' => "<p class='lead'>Routine maintenance guarantees that your kitchen chimney maintains optimum suction and operates quietly without energy loss.</p><h3>1. Activate Thermal Auto-Clean Regularly</h3><p>Activate the one-touch thermal clean cycle once every 10 to 14 days. The heating element liquefies sticky grease inside the housing and drains it into the oil collector.</p><h3>2. Empty the Oil Collector</h3><p>Remove the stainless steel oil collector tray every two weeks, wash with mild soapy warm water, dry thoroughly, and clip it back into place.</p>",
                'featured_image' => '/images/blog/blog-chimney-maintenance.jpg',
                'published_at' => now()->subDays(12),
            ],
        ];

        BlogPost::truncate();
        foreach ($articles as $art) {
            BlogPost::create(array_merge($art, [
                'author' => 'PREPTORA Technical Advisory',
                'is_published' => true,
            ]));
        }

        // 6. Seed FAQs (Phase 14 & 15)
        $faqs = [
            ['Kitchen Chimney', 'How do I install my PREPTORA Chimney?', 'PREPTORA provides professional doorstep installation through trained service engineers. Once your order arrives or you request service, our team coordinates duct core-drilling, wall mounting, and gesture sensor calibration.', 1],
            ['Kitchen Chimney', 'What is the warranty period?', 'All PREPTORA kitchen chimneys come with a Lifetime Warranty on the Brushless BLDC Motor and a 1-Year Comprehensive Product Warranty covering all electrical components.', 2],
            ['Kitchen Chimney', 'How often should I clean the chimney?', 'With our advanced Filterless Thermal Auto-Clean technology, simply press the auto-clean button once every 10 to 14 days. Empty the stainless steel oil collector cup every two to three weeks.', 3],
            ['Warranty & Service', 'Where can I get spare parts?', 'Genuine PREPTORA spare parts, including replacement BLDC motor assemblies, PCB boards, LED spot lamps, and oil collectors, are available through authorized service centers and our online Spare Parts portal.', 4],
            ['Warranty & Service', 'Do you provide service outside my city?', 'Yes! PREPTORA operates an expanding Pan-India service network covering over 50+ major cities and towns. You can book a service appointment online or call our customer helpline.', 5],
        ];

        Faq::truncate();
        foreach ($faqs as $fq) {
            Faq::create([
                'category' => $fq[0],
                'question' => $fq[1],
                'answer' => $fq[2],
                'display_order' => $fq[3],
                'is_active' => true,
            ]);
        }

        // 7. Seed Website Settings
        $settings = [
            ['brand_name', 'PREPTORA', 'general', 'Company Brand Name'],
            ['brand_tagline', 'Smart Living. Pure Living.', 'general', 'Brand Tagline'],
            ['contact_phone', '+91 70015 42993', 'contact', 'Customer Care Telephone'],
            ['contact_email', 'preptora@gmail.com', 'contact', 'Official Email Address'],
            ['sales_email', 'preptora@gmail.com', 'contact', 'Sales Email Address'],
            ['dealer_email', 'preptora@gmail.com', 'contact', 'Dealer Network Email'],
            ['contact_address', 'Gangnapur, Ranaghat, Nadia, West Bengal – 741238', 'contact', 'Headquarters Address'],
            ['contact_whatsapp', '917001542993', 'contact', 'Official WhatsApp Number'],
            ['working_hours', 'Monday – Saturday: 9:30 AM to 6:30 PM (IST)', 'contact', 'Support Working Hours'],
            ['social_facebook', 'https://facebook.com/preptora.appliances', 'social', 'Facebook URL'],
            ['social_instagram', 'https://instagram.com/preptora.appliances', 'social', 'Instagram URL'],
            ['social_youtube', 'https://youtube.com/@preptora.appliances', 'social', 'YouTube Channel URL'],
            ['social_linkedin', 'https://linkedin.com/company/preptora', 'social', 'LinkedIn URL'],
            ['meta_default_title', 'PREPTORA | Premium Kitchen Chimneys & RO Water Purifiers', 'seo', 'Default SEO Title'],
            ['meta_default_description', 'Discover PREPTORA premium home appliances. High-suction BLDC filterless chimneys and advanced multi-stage RO water purifiers for modern Indian homes.', 'seo', 'Default SEO Meta Description'],
            ['warranty_helpline', '+91 70015 42993', 'support', 'Toll-free Warranty Support Helpline'],
        ];

        foreach ($settings as $st) {
            WebsiteSetting::updateOrCreate(
                ['key' => $st[0]],
                ['value' => $st[1], 'group' => $st[2], 'description' => $st[3]]
            );
        }

        // 8. Sample Customer Enquiry, Dealer App & Service Request
        CustomerEnquiry::updateOrCreate(
            ['mobile' => '9876543210', 'product_model' => 'PRP-CH-GLX90'],
            [
                'name' => 'Aarav Sharma',
                'email' => 'aarav.sharma@example.com',
                'product_category' => 'Kitchen Chimney',
                'product_name' => 'Galaxy 90 CM BLDC+',
                'city' => 'Bengaluru',
                'message' => 'Interested in purchasing the Galaxy 90 CM BLDC+ for my new modular kitchen. Need dealer address and installation schedule.',
                'status' => 'new',
            ]
        );

        DealerApplication::updateOrCreate(
            ['mobile' => '9812345678', 'business_name' => 'Apex Home Solutions'],
            [
                'full_name' => 'Vikram Singhania',
                'business_name' => 'Apex Home Solutions',
                'mobile' => '9812345678',
                'email' => 'vikram@apexhome.in',
                'city' => 'Jaipur',
                'state' => 'Rajasthan',
                'business_type' => 'Kitchen Studio / Modular Retailer',
                'current_brands' => 'Hindware, Faber',
                'message' => 'Operating two premium kitchen showrooms in prime areas of Jaipur. Eager to take up PREPTORA dealership for kitchen appliances.',
                'status' => 'new',
            ]
        );

        ServiceRequest::updateOrCreate(
            ['ticket_number' => 'PRP-SR-1001'],
            [
                'ticket_number' => 'PRP-SR-1001',
                'name' => 'Ananya Verma',
                'mobile' => '9845012345',
                'email' => 'ananya.verma@example.com',
                'product_category' => 'RO Water Purifier',
                'model_number' => 'PRP-RO-AQPRO',
                'purchase_date' => now()->subMonths(3)->toDateString(),
                'address' => 'Flat 402, Royal Palms, Koramangala 4th Block',
                'city' => 'Bengaluru',
                'pincode' => '560034',
                'issue_description' => 'Need 1st free periodic maintenance check and TDS measurement inspection.',
                'status' => 'scheduled',
                'admin_notes' => 'Technician assigned for Tuesday morning slot.',
            ]
        );

        // 7. Seed Official Website Settings
        $officialSettings = [
            ['brand_name', 'PREPTORA', 'general', 'Company Brand Name'],
            ['brand_tagline', 'Smart Living. Pure Living.', 'general', 'Official Brand Tagline'],
            ['contact_phone', '+91 70015 42993', 'contact', 'Primary Contact & Customer Care Number'],
            ['contact_email', 'preptora@gmail.com', 'contact', 'Official Contact & Support Email'],
            ['sales_email', 'preptora@gmail.com', 'contact', 'Direct Sales & Product Enquiries Email'],
            ['dealer_email', 'preptora@gmail.com', 'contact', 'Direct Channel & Dealership Desk Email'],
            ['contact_address', 'Gangnapur, Ranaghat, Nadia, West Bengal – 741238', 'contact', 'Registered Office & Business Address'],
            ['contact_whatsapp', '917001542993', 'contact', 'Official WhatsApp Support Number (Country Code + 10 Digits)'],
            ['working_hours', 'Monday – Saturday: 9:30 AM to 6:30 PM (IST)', 'contact', 'Customer Support Operating Hours'],
            ['social_facebook', 'https://facebook.com/preptora.appliances', 'social', 'Official Facebook Page URL'],
            ['social_instagram', 'https://instagram.com/preptora.appliances', 'social', 'Official Instagram Profile URL'],
            ['social_youtube', 'https://youtube.com/@preptora.appliances', 'social', 'Official YouTube Channel URL'],
            ['social_linkedin', 'https://linkedin.com/company/preptora', 'social', 'Official LinkedIn Page URL'],
            ['meta_default_title', 'PREPTORA | Premium Kitchen Chimneys & RO Water Purifiers', 'seo', 'Default SEO Meta Title'],
            ['meta_default_description', 'Discover PREPTORA premium home appliances. High-suction BLDC filterless chimneys and advanced multi-stage RO water purifiers for modern Indian homes.', 'seo', 'Default SEO Meta Description'],
            ['warranty_helpline', '+91 70015 42993', 'support', 'Dedicated Warranty & Service Helpline'],
        ];

        foreach ($officialSettings as $s) {
            WebsiteSetting::updateOrCreate(
                ['key' => $s[0]],
                [
                    'value' => $s[1],
                    'group' => $s[2],
                    'description' => $s[3],
                ]
            );
        }
    }

    private function seedSpecs(Product $product, array $specs): void
    {
        ProductSpecification::where('product_id', $product->id)->delete();
        $order = 1;
        foreach ($specs as $spec) {
            ProductSpecification::create([
                'product_id' => $product->id,
                'group_name' => 'Technical Specifications',
                'spec_key' => $spec[0],
                'spec_value' => $spec[1],
                'is_highlight' => $spec[2],
                'display_order' => $order++,
            ]);
        }
    }

    private function seedGallery(Product $product, array $images): void
    {
        ProductImage::where('product_id', $product->id)->delete();
        $order = 1;
        foreach ($images as $img) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $img[0],
                'caption' => $img[1],
                'display_order' => $order++,
                'is_primary' => $img[2],
            ]);
        }
    }
}
