@extends('layouts.app')

@section('title', 'Tour Packages')

@section('content')

    <!-- Header Section -->
    <div class="bg-gradient-premium text-white py-5 mb-5 text-center">
        <div class="container py-4">
            <h1 class="display-4 fw-bold">All-Inclusive Tour Packages</h1>
            <p class="fs-5 mb-0">Browse handcrafted holiday packages, family tours, and romantic adventure plans.</p>
        </div>
    </div>

    <!-- Filters and Packages Grid -->
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="glass-card p-4 bg-white">
                    <h5 class="fw-bold mb-4"><i class="fa-solid fa-sliders text-primary me-2"></i>Filter Options</h5>
                    <form action="{{ route('packages.index') }}" method="GET">
                        <!-- Search Name -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Search Packages</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search keywords..." value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </div>
                        </div>

                        <!-- Duration -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Duration</label>
                            <select name="duration" class="form-select" onchange="this.form.submit()">
                                <option value="">All Durations</option>
                                <option value="short" {{ request('duration') == 'short' ? 'selected' : '' }}>Short (1-5 Days)</option>
                                <option value="medium" {{ request('duration') == 'medium' ? 'selected' : '' }}>Medium (6-9 Days)</option>
                                <option value="long" {{ request('duration') == 'long' ? 'selected' : '' }}>Long (10+ Days)</option>
                            </select>
                        </div>

                        <!-- Price Limit -->
                        <div class="mb-4">
                            <label class="form-label small fw-bold d-flex justify-content-between">
                                <span>Max Price Limit</span>
                                <span class="text-primary fw-bold" id="priceVal">
                                    {{ request('price') ? '₹' . number_format(request('price')) : 'Any' }}
                                </span>
                            </label>
                            <input type="range" class="form-range" name="price" min="200" max="8000" step="100" value="{{ request('price', 8000) }}" id="priceRange">
                        </div>

                        <button type="submit" class="btn btn-premium w-100 py-2">Apply Filters</button>
                        @if(request()->anyFilled(['search', 'duration', 'price']))
                            <a href="{{ route('packages.index') }}" class="btn btn-light w-100 mt-2 py-2 border"><i class="fa-solid fa-rotate-left me-2"></i>Clear Filters</a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Packages Grid -->
            <div class="col-lg-9">
                @if($packages->count() > 0)
                    <div class="row g-4">
                        @foreach($packages as $pkg)
                            <div class="col-md-6 col-xl-4">
                                <div class="glass-card position-relative overflow-hidden h-100 bg-white">
                                    <button class="btn-wishlist-overlay btn-wishlist-toggle" data-id="{{ $pkg->id }}" data-type="package">
                                        @if(auth()->check() && auth()->user()->wishlists()->where('wishlistable_type', \App\Models\Package::class)->where('wishlistable_id', $pkg->id)->exists())
                                            <i class="fa-solid fa-heart"></i>
                                        @else
                                            <i class="fa-regular fa-heart"></i>
                                        @endif
                                    </button>
                                    
                                    <div class="card-img-wrapper" style="height: 180px;">
                                        @if($pkg->gallery && count($pkg->gallery) > 0)
                                            <img src="{{ image_url($pkg->gallery[0]) }}" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="{{ $pkg->name }}">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=2070&auto=format&fit=crop" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="Placeholder">
                                        @endif
                                    </div>
                                    
                                    <div class="p-3">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="badge bg-light text-primary border small"><i class="fa-regular fa-clock me-1 text-primary"></i>{{ $pkg->duration_days }} Days</span>
                                            <div class="star-rating small">
                                                <i class="fa-solid fa-star me-1 text-warning"></i>{{ number_format($pkg->average_rating, 1) }}
                                            </div>
                                        </div>
                                        
                                        <h5 class="fw-bold mb-2 text-truncate">{{ $pkg->name }}</h5>
                                        
                                        <div class="d-flex align-items-center gap-1 mb-3 text-secondary small">
                                            <i class="fa-solid fa-location-dot text-primary-light"></i>
                                            <span>{{ $pkg->destination->name }}, {{ $pkg->destination->country }}</span>
                                        </div>
                                        
                                        <p class="text-secondary small line-clamp" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 38px;">
                                            {{ Str::limit($pkg->description, 80) }}
                                        </p>
                                        
                                        <hr class="my-2">
                                        
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span class="text-secondary small d-block">Price per person</span>
                                                <span class="fw-bold text-primary">₹{{ number_format($pkg->price) }}</span>
                                            </div>
                                            <a href="{{ route('packages.show', $pkg->slug) }}" class="btn btn-premium py-1 px-3">Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-5">
                        {{ $packages->links() }}
                    </div>
                @else
                    <div class="glass-card text-center p-5 bg-white">
                        <i class="fa-regular fa-face-frown display-3 text-secondary mb-3"></i>
                        <h4 class="fw-bold">No Tour Packages Found</h4>
                        <p class="text-secondary">Try adjusting your filters or search keywords to find your holiday package.</p>
                        <a href="{{ route('packages.index') }}" class="btn btn-premium">Refresh Results</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#priceRange').on('input', function() {
                let val = $(this).val();
                $('#priceVal').text('₹' + parseInt(val).toLocaleString());
            });
        });
    </script>
@endsection
