@extends('layouts.app')

@section('title', 'Home')

@section('styles')
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .swiper {
            width: 100%;
            height: 70vh;
            min-height: 500px;
        }
        .swiper-slide {
            position: relative;
            background-position: center;
            background-size: cover;
        }
        .swiper-slide::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, rgba(15,23,42,0.2) 0%, rgba(15,23,42,0.75) 100%);
            z-index: 1;
        }
        .slide-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            align-items: center;
            color: white;
            text-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        .destination-card-img {
            height: 250px;
            object-fit: cover;
            border-radius: 16px;
        }
        .rating-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--dark);
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            backdrop-filter: blur(4px);
            z-index: 5;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
        .search-widget {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
            margin-top: -80px;
            position: relative;
            z-index: 100;
        }
    </style>
@endsection

@section('content')

    <!-- Hero Section Carousel -->
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <!-- Slide 1 -->
            <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2073&auto=format&fit=crop');">
                <div class="container slide-content">
                    <div class="col-lg-8 animate-fade-in-up">
                        <span class="badge bg-teal-accent mb-3 text-uppercase fw-bold px-3 py-2 fs-6 text-white" style="background-color: var(--primary);">Explore the Wonders</span>
                        <h1 class="display-3 fw-bold mb-3">Chasing Sunsets in Bali</h1>
                        <p class="fs-5 mb-4">Discover golden sandy beaches, ancient temples, and vibrant local culture on the tropical paradise of Bali.</p>
                        <a href="{{ route('destinations.index') }}" class="btn btn-premium btn-lg">Start Exploring</a>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1499856871958-5b9627545d1a?q=80&w=2020&auto=format&fit=crop');">
                <div class="container slide-content">
                    <div class="col-lg-8">
                        <span class="badge bg-teal-accent mb-3 text-uppercase fw-bold px-3 py-2 fs-6 text-white" style="background-color: var(--primary);">Romantic Escapes</span>
                        <h1 class="display-3 fw-bold mb-3">Fall in Love with Paris</h1>
                        <p class="fs-5 mb-4">Stroll along the Seine, admire world-famous art, and experience the romantic lights of the Eiffel Tower.</p>
                        <a href="{{ route('destinations.index') }}" class="btn btn-premium btn-lg">View Destinations</a>
                    </div>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=2070&auto=format&fit=crop');">
                <div class="container slide-content">
                    <div class="col-lg-8">
                        <span class="badge bg-teal-accent mb-3 text-uppercase fw-bold px-3 py-2 fs-6 text-white" style="background-color: var(--primary);">Mountain Retreats</span>
                        <h1 class="display-3 fw-bold mb-3">Adventures in the Swiss Alps</h1>
                        <p class="fs-5 mb-4">Experience majestic snow-covered peaks, alpine lakes, and luxury ski chalets in the heart of Switzerland.</p>
                        <a href="{{ route('destinations.index') }}" class="btn btn-premium btn-lg">Browse Tours</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next text-white d-none d-md-flex"></div>
        <div class="swiper-button-prev text-white d-none d-md-flex"></div>
    </div>

    <!-- Advanced Travel Search Bar Widget -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="search-widget">
                    <form action="{{ route('search') }}" method="GET">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary small"><i class="fa-solid fa-map-pin me-2 text-primary"></i>Where are you going?</label>
                                <input type="text" name="search" class="form-control border-0 bg-light p-3" placeholder="Enter country, city, destination..." required style="border-radius: 12px;">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-secondary small"><i class="fa-solid fa-layer-group me-2 text-primary"></i>Search Category</label>
                                <select name="type" class="form-select border-0 bg-light p-3" style="border-radius: 12px;">
                                    <option value="all">All Products</option>
                                    <option value="destination">Destinations</option>
                                    <option value="hotel">Hotels</option>
                                    <option value="package">Tour Packages</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold text-secondary small"><i class="fa-solid fa-indian-rupee-sign me-2 text-primary"></i>Max Budget</label>
                                <input type="number" name="budget" class="form-control border-0 bg-light p-3" placeholder="Max price limit" style="border-radius: 12px;">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-premium w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                                    <i class="fa-solid fa-magnifying-glass"></i>Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Destinations -->
    <section class="py-5 mt-5">
        <div class="container">
            <div class="row align-items-end mb-4">
                <div class="col-md-8">
                    <span class="text-uppercase fw-bold text-primary small">Recommended Locations</span>
                    <h2 class="display-5 fw-bold text-gradient-premium">Featured Destinations</h2>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('destinations.index') }}" class="btn btn-premium-outline">Explore All Destinations</a>
                </div>
            </div>
            
            <div class="row g-4">
                @foreach($featuredDestinations as $dest)
                    <div class="col-lg-4 col-md-6">
                        <div class="glass-card position-relative overflow-hidden h-100">
                            <!-- Wishlist button overlay -->
                            <button class="btn-wishlist-overlay btn-wishlist-toggle" data-id="{{ $dest->id }}" data-type="destination">
                                @if(auth()->check() && auth()->user()->wishlists()->where('wishlistable_type', \App\Models\Destination::class)->where('wishlistable_id', $dest->id)->exists())
                                    <i class="fa-solid fa-heart"></i>
                                @else
                                    <i class="fa-regular fa-heart"></i>
                                @endif
                            </button>
                            
                            <!-- Rating badge -->
                            <div class="rating-badge">
                                <i class="fa-solid fa-star text-warning me-1"></i>{{ number_format($dest->average_rating, 1) }}
                            </div>
                            
                            <div class="card-img-wrapper">
                                @if($dest->image)
                                    <img src="{{ image_url($dest->image) }}" class="w-100 card-img-zoom destination-card-img" alt="{{ $dest->name }}">
                                @else
                                    <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=2021&auto=format&fit=crop" class="w-100 card-img-zoom destination-card-img" alt="Placeholder">
                                @endif
                            </div>
                            
                            <div class="p-4">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="fa-solid fa-location-dot text-primary small"></i>
                                    <span class="text-secondary small fw-semibold">{{ $dest->city }}, {{ $dest->country }}</span>
                                </div>
                                <h4 class="fw-bold mb-3">{{ $dest->name }}</h4>
                                <p class="text-secondary small line-clamp">{{ Str::limit($dest->description, 120) }}</p>
                                <hr class="my-3 text-secondary-light">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-secondary small">Est. Budget</span>
                                        <div class="fw-bold text-primary">₹{{ number_format($dest->budget_min) }} - ₹{{ number_format($dest->budget_max) }}</div>
                                    </div>
                                    <a href="{{ route('destinations.show', $dest->slug) }}" class="btn btn-premium py-2 px-4">Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Popular Travel Packages -->
    <section class="py-5 bg-light" style="border-radius: 40px;">
        <div class="container">
            <div class="row align-items-end mb-4">
                <div class="col-md-8">
                    <span class="text-uppercase fw-bold text-primary small">Great Deals</span>
                    <h2 class="display-5 fw-bold text-gradient-premium">Popular Tour Packages</h2>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('packages.index') }}" class="btn btn-premium-outline">View All Packages</a>
                </div>
            </div>
            
            <div class="row g-4">
                @foreach($popularPackages as $pkg)
                    <div class="col-lg-4 col-md-6">
                        <div class="glass-card position-relative overflow-hidden h-100 bg-white">
                            <button class="btn-wishlist-overlay btn-wishlist-toggle" data-id="{{ $pkg->id }}" data-type="package">
                                @if(auth()->check() && auth()->user()->wishlists()->where('wishlistable_type', \App\Models\Package::class)->where('wishlistable_id', $pkg->id)->exists())
                                    <i class="fa-solid fa-heart"></i>
                                @else
                                    <i class="fa-regular fa-heart"></i>
                                @endif
                            </button>
                            
                            <div class="card-img-wrapper" style="height: 220px;">
                                @if($pkg->gallery && count($pkg->gallery) > 0)
                                    <img src="{{ image_url($pkg->gallery[0]) }}" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="{{ $pkg->name }}">
                                @else
                                    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=2070&auto=format&fit=crop" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="Placeholder">
                                @endif
                            </div>
                            
                            <div class="p-4">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-primary-light px-3 py-2 text-white" style="background-color: var(--primary-light);">{{ $pkg->duration_days }} Days / {{ $pkg->duration_days - 1 }} Nights</span>
                                    <div class="star-rating">
                                        <i class="fa-solid fa-star me-1 text-warning"></i>{{ number_format($pkg->average_rating, 1) }}
                                    </div>
                                </div>
                                <h4 class="fw-bold mb-3">{{ $pkg->name }}</h4>
                                <p class="text-secondary small">{{ Str::limit($pkg->description, 100) }}</p>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    @if($pkg->included_services)
                                        @foreach(array_slice($pkg->included_services, 0, 3) as $service)
                                            <span class="badge bg-light text-dark border"><i class="fa-solid fa-check text-success me-1"></i>{{ $service }}</span>
                                        @endforeach
                                    @endif
                                </div>
                                <hr class="my-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-secondary small">Starting at</span>
                                        <h3 class="fw-bold text-primary mb-0">₹{{ number_format($pkg->price) }}</h3>
                                    </div>
                                    <a href="{{ route('packages.show', $pkg->slug) }}" class="btn btn-premium py-2 px-4">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Hotels -->
    <section class="py-5 mt-5">
        <div class="container">
            <div class="row align-items-end mb-4">
                <div class="col-md-8">
                    <span class="text-uppercase fw-bold text-primary small">Exquisite Stays</span>
                    <h2 class="display-5 fw-bold text-gradient-premium">Popular Hotels & Resorts</h2>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('hotels.index') }}" class="btn btn-premium-outline">Explore All Hotels</a>
                </div>
            </div>
            
            <div class="row g-4">
                @foreach($featuredHotels as $hotel)
                    <div class="col-lg-3 col-md-6">
                        <div class="glass-card position-relative overflow-hidden h-100">
                            <button class="btn-wishlist-overlay btn-wishlist-toggle" data-id="{{ $hotel->id }}" data-type="hotel">
                                @if(auth()->check() && auth()->user()->wishlists()->where('wishlistable_type', \App\Models\Hotel::class)->where('wishlistable_id', $hotel->id)->exists())
                                    <i class="fa-solid fa-heart"></i>
                                @else
                                    <i class="fa-regular fa-heart"></i>
                                @endif
                            </button>
                            
                            <div class="card-img-wrapper" style="height: 200px;">
                                @if($hotel->gallery && count($hotel->gallery) > 0)
                                    <img src="{{ image_url($hotel->gallery[0]) }}" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="{{ $hotel->name }}">
                                @else
                                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="Placeholder">
                                @endif
                            </div>
                            
                            <div class="p-3">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="text-warning small">
                                        @for($i=0; $i<$hotel->star_rating; $i++)
                                            <i class="fa-solid fa-star"></i>
                                        @endfor
                                    </div>
                                    <span class="badge bg-light text-primary border"><i class="fa-solid fa-star text-warning me-1"></i>{{ number_format($hotel->average_rating, 1) }}</span>
                                </div>
                                <h5 class="fw-bold mb-2">{{ $hotel->name }}</h5>
                                <div class="d-flex align-items-center gap-1 mb-3 text-secondary small">
                                    <i class="fa-solid fa-location-dot text-primary-light"></i>
                                    <span class="text-truncate">{{ $hotel->destination->name }}, {{ $hotel->destination->country }}</span>
                                </div>
                                <hr class="my-2 text-secondary-light">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-secondary small">Avg Price</span>
                                        <div class="fw-bold text-primary">₹{{ number_format($hotel->min_price) }}/night</div>
                                    </div>
                                    <a href="{{ route('hotels.show', $hotel->slug) }}" class="btn btn-premium py-1 px-3 fs-7">Rooms</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials section -->
    <section class="py-5 bg-gradient-premium text-white" style="border-radius: 40px;">
        <div class="container text-center py-4">
            <span class="text-uppercase fw-bold text-accent-light small">Feedback</span>
            <h2 class="display-5 fw-bold mb-5">What Our Travelers Say</h2>
            
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card glass-card text-dark h-100">
                        <i class="fa-solid fa-quote-left display-6 text-primary-light mb-3"></i>
                        <p class="text-secondary">"TravelSphere made our trip to Santorini absolutely perfect! We booked the 10 Days Greek Islands package, and everything from hotels to tour guides was top-tier."</p>
                        <hr class="my-4">
                        <h6 class="fw-bold mb-0">Sarah Jenkins</h6>
                        <span class="small text-secondary">Travel Enthusiast</span>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="testimonial-card glass-card text-dark h-100">
                        <i class="fa-solid fa-quote-left display-6 text-primary-light mb-3"></i>
                        <p class="text-secondary">"The custom Trip Planner feature is amazing. I planned our budget and added destinations for our Tokyo family trip. Saved so much time!"</p>
                        <hr class="my-4">
                        <h6 class="fw-bold mb-0">David Miller</h6>
                        <span class="small text-secondary">Family Traveler</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.heroSwiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    </script>
@endsection
