@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')

    <div class="container mt-5">
        <div class="row g-4">
            <!-- Sidebar Navigation Links for User Dashboard -->
            <div class="col-lg-3">
                <div class="glass-card p-4 bg-white">
                    <h5 class="fw-bold mb-4">Traveler Dashboard</h5>
                    <ul class="nav flex-column gap-2 mb-0">
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 fw-semibold text-secondary rounded-3" href="{{ route('bookings.index') }}">
                                <i class="fa-solid fa-suitcase me-2"></i>My Bookings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 fw-semibold text-secondary rounded-3" href="{{ route('trip-planner.index') }}">
                                <i class="fa-solid fa-map-location-dot me-2"></i>Trip Planner
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 fw-semibold rounded-3 bg-light text-primary" href="{{ route('wishlist.index') }}">
                                <i class="fa-solid fa-heart me-2"></i>My Wishlist
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 fw-semibold text-secondary rounded-3" href="{{ route('notifications.index') }}">
                                <i class="fa-solid fa-bell me-2"></i>Notifications
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 fw-semibold text-secondary rounded-3" href="{{ route('payments.history') }}">
                                <i class="fa-solid fa-credit-card me-2"></i>Payment History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 fw-semibold text-secondary rounded-3" href="{{ route('profile.edit') }}">
                                <i class="fa-solid fa-user-gear me-2"></i>Profile Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9">
                <div class="glass-card p-4 bg-white h-100">
                    <h3 class="fw-bold mb-4">My Wishlist</h3>
                    
                    @if($wishlists->count() > 0)
                        <div class="row g-4">
                            @foreach($wishlists as $wish)
                                @php $item = $wish->wishlistable; @endphp
                                @if($item)
                                    <div class="col-md-6 col-xl-4" id="wishcard-{{ $wish->id }}">
                                        <div class="glass-card position-relative overflow-hidden h-100 border bg-white" style="border-radius: 16px;">
                                            <div class="card-img-wrapper" style="height: 150px;">
                                                @if(class_basename($wish->wishlistable_type) === 'Destination')
                                                    <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=2021&auto=format&fit=crop' }}" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="Destination">
                                                @elseif(class_basename($wish->wishlistable_type) === 'Hotel' || class_basename($wish->wishlistable_type) === 'Package')
                                                    <img src="{{ $item->gallery && count($item->gallery) > 0 ? asset('storage/' . $item->gallery[0]) : 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=2070&auto=format&fit=crop' }}" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="Item Image">
                                                @endif
                                            </div>
                                            
                                            <div class="p-3">
                                                <span class="badge bg-light text-primary border mb-1 small">{{ class_basename($wish->wishlistable_type) }}</span>
                                                <h5 class="fw-bold text-truncate mb-3">{{ $item->name }}</h5>
                                                
                                                <div class="d-flex align-items-center justify-content-between">
                                                    @if(class_basename($wish->wishlistable_type) === 'Destination')
                                                        <a href="{{ route('destinations.show', $item->slug) }}" class="btn btn-premium btn-sm py-2 px-3">View</a>
                                                    @elseif(class_basename($wish->wishlistable_type) === 'Hotel')
                                                        <a href="{{ route('hotels.show', $item->slug) }}" class="btn btn-premium btn-sm py-2 px-3">Rooms</a>
                                                    @elseif(class_basename($wish->wishlistable_type) === 'Package')
                                                        <a href="{{ route('packages.show', $item->slug) }}" class="btn btn-premium btn-sm py-2 px-3">Book</a>
                                                    @endif
                                                    
                                                    <form action="{{ route('wishlist.toggle') }}" method="POST" class="remove-wish-form">
                                                        @csrf
                                                        <input type="hidden" name="wishlistable_type" value="{{ strtolower(class_basename($wish->wishlistable_type)) }}">
                                                        <input type="hidden" name="wishlistable_id" value="{{ $item->id }}">
                                                        <button type="submit" class="btn btn-outline-danger btn-sm py-2 px-3"><i class="fa-solid fa-trash-can"></i></button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa-regular fa-heart display-2 text-secondary mb-3"></i>
                            <h4 class="fw-bold">Your Wishlist is Empty</h4>
                            <p class="text-secondary">Save your favorite destinations, hotels, or tour packages for later reference.</p>
                            <a href="{{ route('home') }}" class="btn btn-premium">Browse Adventures</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
