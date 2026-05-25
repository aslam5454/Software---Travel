@extends('layouts.app')

@section('title', 'Hotels')

@section('content')

    <!-- Header Section -->
    <div class="bg-gradient-premium text-white py-5 mb-5 text-center">
        <div class="container py-4">
            <h1 class="display-4 fw-bold">Exquisite Stays & Resorts</h1>
            <p class="fs-5 mb-0">Discover top-rated hotels, boutique villas, and luxury resorts across the globe.</p>
        </div>
    </div>

    <!-- Filters and Hotels Grid -->
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="glass-card p-4 bg-white">
                    <h5 class="fw-bold mb-4"><i class="fa-solid fa-sliders text-primary me-2"></i>Filter Options</h5>
                    <form action="{{ route('hotels.index') }}" method="GET">
                        <!-- Search Name -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Search Hotel</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Name or address..." value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </div>
                        </div>

                        <!-- Destination -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Destination</label>
                            <select name="destination" class="form-select" onchange="this.form.submit()">
                                <option value="">All Destinations</option>
                                @foreach($destinations as $dest)
                                    <option value="{{ $dest->id }}" {{ request('destination') == $dest->id ? 'selected' : '' }}>
                                        {{ $dest->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Star Rating -->
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Star Rating</label>
                            <select name="stars" class="form-select" onchange="this.form.submit()">
                                <option value="">All Ratings</option>
                                <option value="5" {{ request('stars') == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 Stars)</option>
                                <option value="4" {{ request('stars') == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ (4 Stars)</option>
                                <option value="3" {{ request('stars') == 3 ? 'selected' : '' }}>⭐⭐⭐ (3 Stars)</option>
                                <option value="2" {{ request('stars') == 2 ? 'selected' : '' }}>⭐⭐ (2 Stars)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-premium w-100 py-2">Apply Filters</button>
                        @if(request()->anyFilled(['search', 'destination', 'stars']))
                            <a href="{{ route('hotels.index') }}" class="btn btn-light w-100 mt-2 py-2 border"><i class="fa-solid fa-rotate-left me-2"></i>Clear Filters</a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Hotels Grid -->
            <div class="col-lg-9">
                @if($hotels->count() > 0)
                    <div class="row g-4">
                        @foreach($hotels as $hotel)
                            <div class="col-md-6 col-xl-4">
                                <div class="glass-card position-relative overflow-hidden h-100 bg-white">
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
                                                    <i class="fa-solid fa-star text-warning"></i>
                                                @endfor
                                                @for($i=$hotel->star_rating; $i<5; $i++)
                                                    <i class="fa-regular fa-star text-muted"></i>
                                                @endfor
                                            </div>
                                            <span class="badge bg-light text-primary border"><i class="fa-solid fa-star text-warning me-1"></i>{{ number_format($hotel->average_rating, 1) }}</span>
                                        </div>
                                        
                                        <h5 class="fw-bold mb-2 text-truncate">{{ $hotel->name }}</h5>
                                        
                                        <div class="d-flex align-items-center gap-1 mb-3 text-secondary small">
                                            <i class="fa-solid fa-location-dot text-primary-light"></i>
                                            <span class="text-truncate">{{ $hotel->destination->name }}, {{ $hotel->destination->country }}</span>
                                        </div>
                                        
                                        <hr class="my-2">
                                        
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span class="text-secondary small d-block">Starting from</span>
                                                <span class="fw-bold text-primary">₹{{ number_format($hotel->min_price) }}/night</span>
                                            </div>
                                            <a href="{{ route('hotels.show', $hotel->slug) }}" class="btn btn-premium py-1 px-3">Rooms</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-5">
                        {{ $hotels->links() }}
                    </div>
                @else
                    <div class="glass-card text-center p-5 bg-white">
                        <i class="fa-regular fa-face-frown display-3 text-secondary mb-3"></i>
                        <h4 class="fw-bold">No Hotels Found</h4>
                        <p class="text-secondary">Try adjusting your filters or search keywords to find your accommodation.</p>
                        <a href="{{ route('hotels.index') }}" class="btn btn-premium">Refresh Results</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
