@extends('layouts.app')

@section('title', 'Trip Planner')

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
                            <a class="nav-link py-2 px-3 fw-semibold rounded-3 bg-light text-primary" href="{{ route('trip-planner.index') }}">
                                <i class="fa-solid fa-map-location-dot me-2"></i>Trip Planner
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 fw-semibold text-secondary rounded-3" href="{{ route('wishlist.index') }}">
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
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                        <h3 class="fw-bold mb-0">My Trip Plans</h3>
                        <a href="{{ route('trip-planner.create') }}" class="btn btn-premium btn-sm py-2 px-3"><i class="fa-solid fa-plus me-1"></i>Create New Plan</a>
                    </div>
                    
                    @if($itineraries->count() > 0)
                        <div class="row g-4">
                            @foreach($itineraries as $itinerary)
                                <div class="col-md-6">
                                    <div class="glass-card p-4 bg-white border h-100 d-flex flex-column justify-content-between" style="border-radius: 16px;">
                                        <div>
                                            <h4 class="fw-bold mb-3 text-gradient-premium">{{ $itinerary->title }}</h4>
                                            
                                            <div class="mb-3 small text-secondary">
                                                <i class="fa-solid fa-wallet text-primary me-2"></i>Budget Plan: <span class="fw-bold text-dark">₹{{ number_format($itinerary->budget) }}</span>
                                            </div>

                                            <div class="mb-3">
                                                <small class="text-secondary d-block">Destinations Included:</small>
                                                <div class="d-flex flex-wrap gap-1 mt-1">
                                                    @if($itinerary->destinations)
                                                        @foreach($itinerary->destinations as $dest)
                                                            <span class="badge bg-light text-dark border small">{{ $dest }}</span>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>

                                            @if($itinerary->notes)
                                                <p class="text-secondary small line-clamp">{{ Str::limit($itinerary->notes, 120) }}</p>
                                            @endif
                                        </div>

                                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                            <a href="{{ route('trip-planner.edit', $itinerary->id) }}" class="btn btn-light btn-sm border py-2 px-3"><i class="fa-solid fa-pen-to-square me-1"></i>Edit</a>
                                            <form action="{{ route('trip-planner.destroy', $itinerary->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this trip plan?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm py-2 px-3"><i class="fa-solid fa-trash-can"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa-solid fa-map-location-dot display-2 text-secondary mb-3"></i>
                            <h4 class="fw-bold">No Trip Plans Saved</h4>
                            <p class="text-secondary">Create a daily travel itinerary schedule, plan your budget, and track destinations.</p>
                            <a href="{{ route('trip-planner.create') }}" class="btn btn-premium">Build Itinerary</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
