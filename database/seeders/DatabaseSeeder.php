<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Package;
use App\Models\Room;
use App\Models\User;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Core Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@travelsphere.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+1-555-0100',
        ]);

        $mainUser = User::create([
            'name' => 'John Traveller',
            'email' => 'user@travelsphere.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '+1-555-0200',
        ]);

        // Reviewer Users to make reviews look authentic
        $reviewers = [
            User::create([
                'name' => 'Alice Smith',
                'email' => 'alice@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]),
            User::create([
                'name' => 'Michael Chang',
                'email' => 'michael@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]),
            User::create([
                'name' => 'Sophia Martinez',
                'email' => 'sophia@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]),
            User::create([
                'name' => 'David Lee',
                'email' => 'david@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]),
        ];

        // 2. Create Categories
        $cats = [
            ['name' => 'Beach', 'slug' => 'beach', 'icon' => '🏖️', 'type' => 'destination'],
            ['name' => 'Mountain', 'slug' => 'mountain', 'icon' => '⛰️', 'type' => 'destination'],
            ['name' => 'City', 'slug' => 'city', 'icon' => '🌆', 'type' => 'destination'],
            ['name' => 'Adventure', 'slug' => 'adventure', 'icon' => '🧗', 'type' => 'destination'],
            ['name' => 'Culture', 'slug' => 'culture', 'icon' => '🏛️', 'type' => 'destination'],
            ['name' => 'Nature', 'slug' => 'nature', 'icon' => '🌿', 'type' => 'destination'],
            ['name' => 'Travel Tips', 'slug' => 'travel-tips', 'icon' => '✈️', 'type' => 'blog'],
            ['name' => 'Luxury Travel', 'slug' => 'luxury-travel', 'icon' => '💎', 'type' => 'blog'],
        ];

        $categoriesMap = [];
        foreach ($cats as $cat) {
            $createdCat = Category::create($cat);
            $categoriesMap[$cat['name']] = $createdCat->id;
        }

        // 3. Create Rich Destinations with Unsplash Images
        $destinationsData = [
            [
                'name' => 'Bali',
                'country' => 'Indonesia',
                'city' => 'Denpasar',
                'category_name' => 'Beach',
                'budget_min' => 25000,
                'budget_max' => 95000,
                'is_featured' => true,
                'lat' => -8.409518,
                'lng' => 115.188916,
                'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1000&auto=format&fit=crop',
                'gallery' => [
                    'https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?q=80&w=1000&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1506929562872-bb421503ef21?q=80&w=1000&auto=format&fit=crop',
                ],
                'description' => "Bali is an Indonesian island known for its forested volcanic mountains, iconic rice paddies, beaches, and coral reefs. The island is home to religious sites such as cliffside Uluwatu Temple. To the south, the beachside city of Kuta has lively bars, while Seminyak, Sanur, and Nusa Dua are popular resort towns. The island is also famed for its yoga and meditation retreats.",
                'tips' => "Dress respectfully when visiting temples (cover shoulders and knees). Rent a scooter to explore Ubud's rice fields, but drive carefully. Always use reputable Blue Bird taxis or ride-hailing apps.",
            ],
            [
                'name' => 'Paris',
                'country' => 'France',
                'city' => 'Paris',
                'category_name' => 'Culture',
                'budget_min' => 45000,
                'budget_max' => 180000,
                'is_featured' => true,
                'lat' => 48.856614,
                'lng' => 2.3522219,
                'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?q=80&w=1000&auto=format&fit=crop',
                'gallery' => [
                    'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?q=80&w=1000&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1000&auto=format&fit=crop',
                ],
                'description' => "Paris, France's capital, is a major European city and a global center for art, fashion, gastronomy, and culture. Its 19th-century cityscape is crisscrossed by wide boulevards and the River Seine. Beyond such landmarks as the Eiffel Tower and the 12th-century, Gothic Notre-Dame cathedral, the city is known for its cafe culture and designer boutiques along the Rue du Faubourg Saint-Honoré.",
                'tips' => "Purchase museum passes online in advance to bypass long queues. Try visiting popular spots like the Louvre or Eiffel Tower early in the morning. Learn a few French greetings like 'Bonjour' and 'Merci'.",
            ],
            [
                'name' => 'Santorini',
                'country' => 'Greece',
                'city' => 'Thira',
                'category_name' => 'Beach',
                'budget_min' => 38000,
                'budget_max' => 150000,
                'is_featured' => true,
                'lat' => 36.393156,
                'lng' => 25.461509,
                'image' => 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?q=80&w=1000&auto=format&fit=crop',
                'gallery' => [
                    'https://images.unsplash.com/photo-1533105079780-92b9be482077?q=80&w=1000&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=1000&auto=format&fit=crop',
                ],
                'description' => "Santorini is one of the Cyclades islands in the Aegean Sea. It was devastated by a volcanic eruption in the 16th century BC, forever shaping its rugged landscape. The giant, water-filled caldera is overlooked by whitewashed houses clinging to cliffs. Overlooking the sea, small beaches are composed of black, red, and white lava pebbles.",
                'tips' => "Oia is famous for its sunset view, but it gets extremely crowded. Head to Imerovigli or Akrotiri Lighthouse for a calmer sunset. Sample local wines—Santorini has some of the oldest vineyards in the world.",
            ],
            [
                'name' => 'Tokyo',
                'country' => 'Japan',
                'city' => 'Tokyo',
                'category_name' => 'City',
                'budget_min' => 50000,
                'budget_max' => 200000,
                'is_featured' => true,
                'lat' => 35.676192,
                'lng' => 139.650311,
                'image' => 'https://images.unsplash.com/photo-1540959733332-eab4deceeaf7?q=80&w=1000&auto=format&fit=crop',
                'gallery' => [
                    'https://images.unsplash.com/photo-1503899036084-c55cdd92da26?q=80&w=1000&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?q=80&w=1000&auto=format&fit=crop',
                ],
                'description' => "Tokyo, Japan's busy capital, mixes ultramodern skyscrapers with historic Shinto temples. The opulent Meiji Shinto Shrine is known for its towering gate and surrounding woods. The Imperial Palace sits amid large public gardens. The city's many museums offer exhibits ranging from classical art to a reconstructed kabuki theater.",
                'tips' => "Get a Suica or Pasmo IC card for seamless travel on trains and buses. Remember that tipping is not practiced in Japan and can be considered offensive. Keep your trash with you, as public garbage bins are rare.",
            ],
            [
                'name' => 'Maldives',
                'country' => 'Maldives',
                'city' => 'Malé',
                'category_name' => 'Beach',
                'budget_min' => 60000,
                'budget_max' => 350000,
                'is_featured' => true,
                'lat' => 3.202778,
                'lng' => 73.22068,
                'image' => 'https://images.unsplash.com/photo-1439066615861-d1af74d74000?q=80&w=1000&auto=format&fit=crop',
                'gallery' => [
                    'https://images.unsplash.com/photo-1506929562872-bb421503ef21?q=80&w=1000&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=1000&auto=format&fit=crop',
                ],
                'description' => "The Maldives is a tropical nation in the Indian Ocean composed of 26 ring-shaped atolls, which are made up of more than 1,000 coral islands. It's known for its beaches, blue lagoons, and extensive reefs. The capital, Malé, has a bustling fish market, restaurants, and shops on the main road, Majeedhee Magu.",
                'tips' => "Stay at a private island resort for the classic luxury overwater bungalow experience, or stay on a local inhabited island (like Maafushi) for a budget-friendly option. Respect local Islamic customs on inhabited islands.",
            ],
            [
                'name' => 'Swiss Alps',
                'country' => 'Switzerland',
                'city' => 'Zermatt',
                'category_name' => 'Mountain',
                'budget_min' => 55000,
                'budget_max' => 220000,
                'is_featured' => true,
                'lat' => 46.020713,
                'lng' => 7.749117,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=1000&auto=format&fit=crop',
                'gallery' => [
                    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=1000&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=1000&auto=format&fit=crop',
                ],
                'description' => "The Swiss Alps are the portion of the Alps mountain range that lies within Switzerland. Because of their central location within the entire Alpine range, they are also known as the Central Alps. The highest summit in the Swiss Alps is Monte Rosa, but the Materhorn is by far the most famous and iconic peak.",
                'tips' => "Get a Swiss Travel Pass if you plan to travel extensively by train, bus, and boat. Pack layers, as temperatures can drop quickly at higher altitudes even in summer. Carry a reusable water bottle to fill from Swiss mountain fountains.",
            ],
            [
                'name' => 'New York',
                'country' => 'USA',
                'city' => 'New York City',
                'category_name' => 'City',
                'budget_min' => 40000,
                'budget_max' => 190000,
                'is_featured' => true,
                'lat' => 40.712776,
                'lng' => -74.005973,
                'image' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?q=80&w=1000&auto=format&fit=crop',
                'gallery' => [
                    'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=1000&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1485738422979-f5c462d49f74?q=80&w=1000&auto=format&fit=crop',
                ],
                'description' => "New York City comprises 5 boroughs sitting where the Hudson River meets the Atlantic Ocean. At its core is Manhattan, a densely populated borough that’s among the world’s major commercial, financial, and cultural centers. Its iconic sites include skyscrapers such as the Empire State Building and sprawling Central Park.",
                'tips' => "Walk or take the subway—taxis are slow and expensive in Midtown Manhattan. Catch a Broadway show by queuing at the TKTS booth in Times Square for discounted same-day tickets. Explore outer boroughs like Brooklyn or Queens.",
            ],
            [
                'name' => 'Rome',
                'country' => 'Italy',
                'city' => 'Rome',
                'category_name' => 'Culture',
                'budget_min' => 35000,
                'budget_max' => 140000,
                'is_featured' => true,
                'lat' => 41.902783,
                'lng' => 12.496366,
                'image' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?q=80&w=1000&auto=format&fit=crop',
                'gallery' => [
                    'https://images.unsplash.com/photo-1531572753322-ad063caff1f5?q=80&w=1000&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1529260830199-4458814a4fe8?q=80&w=1000&auto=format&fit=crop',
                ],
                'description' => "Rome is the capital city of Italy. It is also the capital of the Lazio region, the center of the Metropolitan City of Rome, and a special comune named Comune di Roma Capitale. Rome is a major global tourist destination, with its archaeological and artistic treasures, unique traditions, and beautiful panoramic parks.",
                'tips' => "Avoid restaurants with tourist menus and hosts standing outside. Walk 2-3 blocks away from historical monuments to find authentic Roman trattorias. Carry a water bottle and fill it for free from the public 'Nasoni' fountains.",
            ],
            [
                'name' => 'Kyoto',
                'country' => 'Japan',
                'city' => 'Kyoto',
                'category_name' => 'Nature',
                'budget_min' => 35000,
                'budget_max' => 160000,
                'is_featured' => true,
                'lat' => 35.011636,
                'lng' => 135.768149,
                'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?q=80&w=1000&auto=format&fit=crop',
                'gallery' => [
                    'https://images.unsplash.com/photo-1503899036084-c55cdd92da26?q=80&w=1000&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?q=80&w=1000&auto=format&fit=crop',
                ],
                'description' => "Kyoto, once the capital of Japan, is a city on the island of Honshu. It's famous for its numerous classical Buddhist temples, as well as gardens, imperial palaces, Shinto shrines and traditional wooden houses. It’s also known for formal traditions such as kaiseki dining, consisting of multiple courses of precise dishes.",
                'tips' => "Visit Arashiyama Bamboo Grove and Fushimi Inari Shrine very early (before 7:30 AM) to experience them in peaceful solitude. Rent a bicycle—Kyoto is relatively flat and highly bike-friendly.",
            ],
            [
                'name' => 'Cairo',
                'country' => 'Egypt',
                'city' => 'Cairo',
                'category_name' => 'Culture',
                'budget_min' => 20000,
                'budget_max' => 90000,
                'is_featured' => true,
                'lat' => 30.04442,
                'lng' => 31.235712,
                'image' => 'https://images.unsplash.com/photo-1539650116574-8efeb43e2750?q=80&w=1000&auto=format&fit=crop',
                'gallery' => [
                    'https://images.unsplash.com/photo-1582719508461-905c673771fd?q=80&w=1000&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1503152394-c571994fd383?q=80&w=1000&auto=format&fit=crop',
                ],
                'description' => "Cairo, Egypt’s dusty capital, is set on the Nile River. At its heart is Tahrir Square and the vast Egyptian Museum, a trove of antiquities including royal mummies and gilded King Tutankhamun artifacts. Nearby, Giza is the site of the iconic Pyramids and Great Sphinx, dating to the 26th century BC.",
                'tips' => "Always agree on taxi fares before getting in, or use Uber to avoid negotiations. Stay hydrated and dress conservatively to respect cultural norms. Hire an official tour guide when exploring the Pyramids to keep street sellers at bay.",
            ]
        ];

        // Seeding Destinations, Hotels, Rooms, Packages, and Reviews
        foreach ($destinationsData as $data) {
            $catId = $categoriesMap[$data['category_name']] ?? null;

            $destination = Destination::create([
                'category_id' => $catId,
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . Str::random(4),
                'country' => $data['country'],
                'city' => $data['city'],
                'budget_min' => $data['budget_min'],
                'budget_max' => $data['budget_max'],
                'is_featured' => $data['is_featured'],
                'lat' => $data['lat'],
                'lng' => $data['lng'],
                'image' => $data['image'],
                'gallery' => $data['gallery'],
                'description' => $data['description'],
                'tips' => $data['tips'],
            ]);

            // Create 1 Luxury Hotel per Destination
            $hotelNames = [
                'Bali' => 'The Ubud Hanging Gardens Resort',
                'Paris' => 'Plaza Athénée Palace Hotel',
                'Santorini' => 'Grace Hotel Luxury Suites',
                'Tokyo' => 'The Ritz-Carlton Skyline Hotel',
                'Maldives' => 'Soneva Jani Luxury Water Villas',
                'Swiss Alps' => 'The Grand Matterhorn Lodge',
                'New York' => 'The Plaza Hotel Manhattan',
                'Rome' => 'Hotel de Russie Luxury Garden Resort',
                'Kyoto' => 'Hoshinoya Traditional Ryokan',
                'Cairo' => 'The Nile Ritz-Carlton Palace',
            ];

            $hotelName = $hotelNames[$data['name']] ?? ($data['name'] . ' Grand Majestic Hotel');

            $hotel = Hotel::create([
                'destination_id' => $destination->id,
                'name' => $hotelName,
                'slug' => Str::slug($hotelName) . '-' . Str::random(4),
                'description' => "Indulge in pure luxury at {$hotelName}. Our premium resort offers world-class suites, personalized butler services, award-winning spa treatments, and signature fine dining overlooking breathtaking local views. Perfect for romantic getaways, family holidays, or peaceful solo retreats.",
                'address' => '100 Resort Boulevard, ' . $data['city'],
                'star_rating' => 5,
                'amenities' => ['Ultra-fast WiFi', 'Infinity Edge Pool', 'Sublime Spa', 'Michelin Restaurant', 'Fitness Center', 'Private Butler', 'Valet Parking', 'Airport Shuttle'],
                'gallery' => [
                    $data['image'],
                    $data['gallery'][0] ?? $data['image'],
                ],
                'check_in_time' => '14:00',
                'check_out_time' => '12:00',
                'is_featured' => true,
            ]);

            // Create 3 Room Types per Hotel
            $roomPricing = [
                'Bali' => [7500, 15000, 32000],
                'Paris' => [18000, 35000, 78000],
                'Santorini' => [14000, 28000, 60000],
                'Tokyo' => [12000, 24000, 52000],
                'Maldives' => [25000, 55000, 120000],
                'Swiss Alps' => [15000, 30000, 65000],
                'New York' => [16000, 32000, 72000],
                'Rome' => [11000, 22000, 48000],
                'Kyoto' => [13000, 26000, 58000],
                'Cairo' => [6000, 12000, 26000],
            ];

            $prices = $roomPricing[$data['name']] ?? [5000, 10000, 20000];

            Room::create([
                'hotel_id' => $hotel->id,
                'name' => 'Garden View Sanctuary Room',
                'type' => 'standard',
                'price_per_night' => $prices[0],
                'capacity' => 2,
                'amenities' => ['AC', 'Smart TV', 'High-speed WiFi', 'Mini Bar', 'Espresso Machine'],
                'images' => [$data['gallery'][0] ?? $data['image']],
                'is_available' => true,
            ]);

            Room::create([
                'hotel_id' => $hotel->id,
                'name' => 'Luxury Premium Ocean / Skyline Suite',
                'type' => 'deluxe',
                'price_per_night' => $prices[1],
                'capacity' => 2,
                'amenities' => ['AC', 'Smart TV', 'High-speed WiFi', 'Mini Bar', 'Bathtub', 'Balcony Lounge'],
                'images' => [$data['image']],
                'is_available' => true,
            ]);

            Room::create([
                'hotel_id' => $hotel->id,
                'name' => 'Royal Signature Presidential Suite',
                'type' => 'suite',
                'price_per_night' => $prices[2],
                'capacity' => 4,
                'amenities' => ['AC', 'Smart TV', 'High-speed WiFi', 'Private Jacuzzi', 'Dining Area', 'Kitchenette', 'Walk-in Closet'],
                'images' => [$data['gallery'][1] ?? $data['image']],
                'is_available' => true,
            ]);

            // Create 1 Curated Tour Package per Destination
            $pkgPricing = [
                'Bali' => 39999,
                'Paris' => 89999,
                'Santorini' => 74999,
                'Tokyo' => 69999,
                'Maldives' => 129999,
                'Swiss Alps' => 99999,
                'New York' => 84999,
                'Rome' => 59999,
                'Kyoto' => 64999,
                'Cairo' => 44999,
            ];

            $pkgPrice = $pkgPricing[$data['name']] ?? 45000;
            $pkgName = $data['name'] . ' Wonders ' . rand(5, 7) . ' Days Tour';

            Package::create([
                'destination_id' => $destination->id,
                'name' => $pkgName,
                'slug' => Str::slug($pkgName) . '-' . Str::random(4),
                'description' => "Experience the ultimate holiday with our handcrafted {$pkgName} package. This all-inclusive tour includes luxury accommodation at our partner 5-star resorts, private guided city excursions, entry tickets to major historic sites, airport transfers, and selected gourmet dining options. Relax and enjoy a completely stress-free getaway planned by our travel experts.",
                'price' => $pkgPrice,
                'duration_days' => 6,
                'included_services' => ['5-Star Luxury Stay', 'Private Tour Guide', 'Daily Gourmet Breakfast', 'Airport Transfers', 'Excursion Entry Tickets', 'Travel Insurance'],
                'itinerary' => [
                    ['day' => 1, 'title' => 'Arrival & Grand Welcome', 'description' => 'Receive a warm airport greeting followed by a luxury private transfer to your resort. Check in, unwind, and enjoy a welcome cocktail dinner.'],
                    ['day' => 2, 'title' => 'Guided Historic & Culture Excursion', 'description' => 'Embark on a full-day private guided tour exploring iconic landmarks, cultural treasures, local markets, and scenic photo hotspots.'],
                    ['day' => 3, 'title' => 'Leisure, Spa & Gastronomy Experience', 'description' => 'Enjoy a relaxed day at your leisure. Indulge in complimentary spa treatments or join a curated local cooking and tasting masterclass.'],
                    ['day' => 4, 'title' => 'Adventure Trails / Nature Walk', 'description' => 'Explore hidden nature trails, panoramic viewpoints, or embark on a stunning local cruise experience.'],
                    ['day' => 5, 'title' => 'Farewell Dinner Celebration', 'description' => 'Enjoy a free morning for souvenir shopping, followed by a romantic sunset dinner cruise with live entertainment.'],
                    ['day' => 6, 'title' => 'Departure & Warm Send-Off', 'description' => 'Enjoy a sumptuous buffet breakfast, complete your hotel check-out, and board your private shuttle back to the airport for your flight home.'],
                ],
                'gallery' => [$data['image']],
                'is_featured' => true,
            ]);

            // Create authentic polymorphic reviews for Destination and Hotel
            $comments = [
                5 => ['Absolutely breathtaking experience! The hospitality was flawless and the views were unmatched.', 'A dream come true. Truly worth every penny. Will definitely return next year!'],
                4 => ['Very beautiful place with excellent services. Highly recommended.', 'Great experience overall, minor delay in check-in but everything else was outstanding.'],
            ];

            foreach ($reviewers as $revUser) {
                $rating = rand(4, 5);
                $commentList = $comments[$rating];
                $comment = $commentList[array_rand($commentList)];

                // Add Destination Review
                Review::create([
                    'user_id' => $revUser->id,
                    'reviewable_type' => Destination::class,
                    'reviewable_id' => $destination->id,
                    'rating' => $rating,
                    'comment' => $comment,
                    'is_approved' => true,
                ]);

                // Add Hotel Review
                Review::create([
                    'user_id' => $revUser->id,
                    'reviewable_type' => Hotel::class,
                    'reviewable_id' => $hotel->id,
                    'rating' => $rating,
                    'comment' => str_replace('place', 'hotel resort', $comment),
                    'is_approved' => true,
                ]);
            }
        }

        // 4. Create Beautiful Travel Blogs
        $blogsData = [
            [
                'title' => 'Top 10 Essential Travel Tips for First-Time Travelers',
                'category_name' => 'Travel Tips',
                'image' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=1000&auto=format&fit=crop',
                'content' => '<p>Embarking on your very first international trip is incredibly exciting, but it can also feel a bit overwhelming. From packing the right essentials to navigating foreign customs, being prepared is key to having a smooth journey.</p><h4>1. Always Make Digital Copies of Vital Documents</h4><p>Store secure scanned copies of your passport, travel insurance, visa documents, and credit cards in cloud storage. It ensures you have backups in case of physical loss.</p><h4>2. Notify Your Bank in Advance</h4><p>Avoid having your credit cards blocked by notifying your bank of your travel dates and destinations before departure.</p><h4>3. Learn Key Local Phrases</h4><p>Simply knowing how to say "Hello", "Please", "Thank you", and "Excuse me" in the local language works wonders in building friendly connections with locals.</p>',
            ],
            [
                'title' => 'The Ultimate Budget Guide to Exploring Bali',
                'category_name' => 'Travel Tips',
                'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?q=80&w=1000&auto=format&fit=crop',
                'content' => '<p>Bali is renowned as a luxurious paradise, but did you know it is also one of the most budget-friendly destinations in the world? With proper planning, you can experience the stunning beaches, rich culture, and majestic waterfalls without breaking the bank.</p><h4>Stay in Homestays or Guesthouses</h4><p>Instead of high-end resorts, opt for local homestays in Ubud or Canggu. They are incredibly clean, comfortable, and usually include delicious homemade breakfast for under ₹1,500 per night.</p><h4>Eat at Local Warungs</h4><p>Warungs are traditional family-run diners serving authentic Indonesian meals like Nasi Goreng and Mie Goreng. A hearty plate costs less than ₹200 and tastes absolutely delicious!</p>',
            ],
            [
                'title' => 'Why Paris Remains the Capital of Romance and Elegance',
                'category_name' => 'Luxury Travel',
                'image' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?q=80&w=1000&auto=format&fit=crop',
                'content' => '<p>There is an undeniable magic in the Parisian air. From the golden lights illuminating the Eiffel Tower to the aroma of fresh croissants in cozy street cafés, Paris continues to capture the hearts of couples around the world.</p><h4>Stroll Along the River Seine</h4><p>One of the most romantic and free experiences in Paris is simply strolling along the cobblestone banks of the Seine at twilight, watching the houseboats slide past under ancient stone bridges.</p><h4>Indulge in Cafe Culture</h4><p>Spend an afternoon sitting on the terrace of a sidewalk bistro, sipping espresso, and watching the fashionable Parisian world go by. It is the ultimate slow-travel luxury.</p>',
            ]
        ];

        foreach ($blogsData as $b) {
            $catId = $categoriesMap[$b['category_name']] ?? null;

            Blog::create([
                'user_id' => $admin->id,
                'category_id' => $catId,
                'title' => $b['title'],
                'slug' => Str::slug($b['title']) . '-' . Str::random(4),
                'content' => $b['content'],
                'image' => $b['image'],
                'status' => 'published',
                'views' => rand(500, 8000),
            ]);
        }
    }
}
