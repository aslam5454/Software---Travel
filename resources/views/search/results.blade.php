@extends('layouts.app')

@section('title', 'Search Results')

@section('content')

    <!-- Header Section -->
    <div class="bg-gradient-premium text-white py-5 mb-5 text-center">
        <div class="container py-4">
            <h1 class="display-4 fw-bold">Search Results</h1>
            <p class="fs-5 mb-0">Showing matching search results for: <span class="fw-bold text-warning">"{{ $search }}"</span></p>
        </div>
    </div>

    <!-- Results Grids -->
    <div class="container">
        <!-- Destinations Section -->
        @if($destinations->count() > 0)
            <div class="mb-5">
                <h3 class="fw-bold mb-4"><i class="fa-solid fa-map-location-dot text-primary me-2"></i>Matching Destinations ({{ $destinations->count() }})</h3>
                <div class="row g-4">
                    @foreach($destinations as $dest)
                        <div class="col-lg-3 col-md-6">
                            <div class="glass-card position-relative overflow-hidden h-100 bg-white">
                                <div class="card-img-wrapper" style="height: 160px;">
                                    @if($dest->image)
                                        <img src="{{ asset('storage/' . $dest->image) }}" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="{{ $dest->name }}">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=2021&auto=format&fit=crop" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="Placeholder">
                                    @endif
                                </div>
                                <div class="p-3">
                                    <h5 class="fw-bold mb-2">{{ $dest->name }}</h5>
                                    <div class="small text-secondary mb-3"><i class="fa-solid fa-location-dot me-1 text-primary-light"></i>{{ $dest->city }}, {{ $dest->country }}</div>
                                    <a href="{{ route('destinations.show', $dest->slug) }}" class="btn btn-premium btn-sm w-100">View Details</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Hotels Section -->
        @if($hotels->count() > 0)
            <div class="mb-5">
                <h3 class="fw-bold mb-4"><i class="fa-solid fa-hotel text-primary me-2"></i>Matching Hotels ({{ $hotels->count() }})</h3>
                <div class="row g-4">
                    @foreach($hotels as $hotel)
                        <div class="col-lg-3 col-md-6">
                            <div class="glass-card position-relative overflow-hidden h-100 bg-white">
                                <div class="card-img-wrapper" style="height: 160px;">
                                    @if($hotel->gallery && count($hotel->gallery) > 0)
                                        <img src="{{ asset('storage/' . $hotel->gallery[0]) }}" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="{{ $hotel->name }}">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="Placeholder">
                                    @endif
                                </div>
                                <div class="p-3">
                                    <h5 class="fw-bold mb-2">{{ $hotel->name }}</h5>
                                    <div class="small text-secondary mb-3"><i class="fa-solid fa-location-dot me-1 text-primary-light"></i>{{ $hotel->address }}</div>
                                    <a href="{{ route('hotels.show', $hotel->slug) }}" class="btn btn-premium btn-sm w-100">View Rooms</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Packages Section -->
        @if($packages->count() > 0)
            <div class="mb-5">
                <h3 class="fw-bold mb-4"><i class="fa-solid fa-suitcase text-primary me-2"></i>Matching Tour Packages ({{ $packages->count() }})</h3>
                <div class="row g-4">
                    @foreach($packages as $pkg)
                        <div class="col-lg-3 col-md-6">
                            <div class="glass-card position-relative overflow-hidden h-100 bg-white">
                                <div class="card-img-wrapper" style="height: 160px;">
                                    @if($pkg->gallery && count($pkg->gallery) > 0)
                                        <img src="{{ asset('storage/' . $pkg->gallery[0]) }}" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="{{ $pkg->name }}">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=2070&auto=format&fit=crop" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="Placeholder">
                                    @endif
                                </div>
                                <div class="p-3">
                                    <h5 class="fw-bold mb-2 text-truncate">{{ $pkg->name }}</h5>
                                    <div class="small text-secondary mb-3"><i class="fa-regular fa-clock me-1 text-primary-light"></i>{{ $pkg->duration_days }} Days</div>
                                    <a href="{{ route('packages.show', $pkg->slug) }}" class="btn btn-premium btn-sm w-100">Book Package</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($destinations->count() === 0 && $hotels->count() === 0 && $packages->count() === 0)
            <div class="glass-card text-center p-5 bg-white">
                <i class="fa-regular fa-face-frown display-3 text-secondary mb-3"></i>
                <h4 class="fw-bold">No Match Found</h4>
                <p class="text-secondary">We couldn't find any destination, hotel, or tour package matching your keyword. Please try a different query.</p>
                <a href="{{ route('home') }}" class="btn btn-premium">Back to Home</a>
            </div>
        @endif
    </div>

@endsection
