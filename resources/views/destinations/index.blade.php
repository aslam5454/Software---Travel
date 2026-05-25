@extends('layouts.app')

@section('title', 'Destinations')

@section('content')

    <!-- Header Section -->
    <div class="bg-gradient-premium text-white py-5 mb-5 text-center">
        <div class="container py-4">
            <h1 class="display-4 fw-bold">Explore Destinations</h1>
            <p class="fs-5 mb-0">Find your next dream destination and plan your next journey with TravelSphere.</p>
        </div>
    </div>

    <!-- Filters and Destinations Grid -->
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="glass-card p-4" style="background: white;">
                    <h5 class="fw-bold mb-4"><i class="fa-solid fa-sliders text-primary me-2"></i>Filter Options</h5>
                    <form action="{{ route('destinations.index') }}" method="GET">
                        <!-- Search Name -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Search Location</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </div>
                        </div>

                        <!-- Categories -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Categories</label>
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->icon }} {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Countries -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Country</label>
                            <select name="country" class="form-select" onchange="this.form.submit()">
                                <option value="">All Countries</option>
                                @foreach($countries as $c)
                                    <option value="{{ $c }}" {{ request('country') == $c ? 'selected' : '' }}>
                                        {{ $c }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Budget Range -->
                        <div class="mb-4">
                            <label class="form-label small fw-bold d-flex justify-content-between">
                                <span>Max Est. Budget</span>
                                <span class="text-primary fw-bold" id="budgetVal">
                                    {{ request('budget') ? '₹' . number_format(request('budget')) : 'Any' }}
                                </span>
                            </label>
                            <input type="range" class="form-range" name="budget" min="100" max="10000" step="100" value="{{ request('budget', 10000) }}" id="budgetRange">
                        </div>

                        <button type="submit" class="btn btn-premium w-100 py-2">Apply Filters</button>
                        @if(request()->anyFilled(['search', 'category', 'country', 'budget']))
                            <a href="{{ route('destinations.index') }}" class="btn btn-light w-100 mt-2 py-2 border"><i class="fa-solid fa-rotate-left me-2"></i>Clear Filters</a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Destinations Grid -->
            <div class="col-lg-9">
                @if($destinations->count() > 0)
                    <div class="row g-4">
                        @foreach($destinations as $dest)
                            <div class="col-md-6 col-xl-4">
                                <div class="glass-card position-relative overflow-hidden h-100 bg-white">
                                    <button class="btn-wishlist-overlay btn-wishlist-toggle" data-id="{{ $dest->id }}" data-type="destination">
                                        @if(auth()->check() && auth()->user()->wishlists()->where('wishlistable_type', \App\Models\Destination::class)->where('wishlistable_id', $dest->id)->exists())
                                            <i class="fa-solid fa-heart"></i>
                                        @else
                                            <i class="fa-regular fa-heart"></i>
                                        @endif
                                    </button>
                                    
                                    <div class="rating-badge">
                                        <i class="fa-solid fa-star text-warning me-1"></i>{{ number_format($dest->average_rating, 1) }}
                                    </div>
                                    
                                    <div class="card-img-wrapper" style="height: 200px;">
                                        @if($dest->image)
                                            <img src="{{ image_url($dest->image) }}" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="{{ $dest->name }}">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=2021&auto=format&fit=crop" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="Placeholder">
                                        @endif
                                    </div>
                                    
                                    <div class="p-3">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <i class="fa-solid fa-location-dot text-primary small"></i>
                                            <span class="text-secondary small fw-semibold">{{ $dest->city }}, {{ $dest->country }}</span>
                                        </div>
                                        <h5 class="fw-bold mb-2">{{ $dest->name }}</h5>
                                        <p class="text-secondary small line-clamp" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 38px;">
                                            {{ Str::limit($dest->description, 80) }}
                                        </p>
                                        <hr class="my-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span class="text-secondary small d-block">Budget</span>
                                                <span class="fw-bold text-primary">₹{{ number_format($dest->budget_min) }} - ₹{{ number_format($dest->budget_max) }}</span>
                                            </div>
                                            <a href="{{ route('destinations.show', $dest->slug) }}" class="btn btn-premium py-1 px-3">Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-5">
                        {{ $destinations->links() }}
                    </div>
                @else
                    <div class="glass-card text-center p-5 bg-white">
                        <i class="fa-regular fa-face-frown display-3 text-secondary mb-3"></i>
                        <h4 class="fw-bold">No Destinations Found</h4>
                        <p class="text-secondary">Try adjusting your filters or search keywords to find your dream destination.</p>
                        <a href="{{ route('destinations.index') }}" class="btn btn-premium">Refresh Results</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#budgetRange').on('input', function() {
                let val = $(this).val();
                $('#budgetVal').text('₹' + parseInt(val).toLocaleString());
            });
        });
    </script>
@endsection
