@extends('layouts.app')

@section('title', 'Notifications')

@section('styles')
    <style>
        .notification-item {
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 12px;
            border: 1px solid #e2e8f0;
            background: white;
            transition: var(--transition-smooth);
        }
        .notification-item.unread {
            background-color: rgba(15, 118, 110, 0.04);
            border-left: 4px solid var(--primary);
        }
    </style>
@endsection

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
                            <a class="nav-link py-2 px-3 fw-semibold text-secondary rounded-3" href="{{ route('wishlist.index') }}">
                                <i class="fa-solid fa-heart me-2"></i>My Wishlist
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 fw-semibold rounded-3 bg-light text-primary" href="{{ route('notifications.index') }}">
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
                        <h3 class="fw-bold mb-0">Notifications</h3>
                        
                        @php $unreadCount = auth()->user()->notifications()->whereNull('read_at')->count(); @endphp
                        @if($unreadCount > 0)
                            <form action="{{ route('notifications.read_all') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-envelope-open me-1"></i>Mark All Read</button>
                            </form>
                        @endif
                    </div>
                    
                    @if($notifications->count() > 0)
                        <div class="notifications-container">
                            @foreach($notifications as $notif)
                                <div class="notification-item {{ is_null($notif->read_at) ? 'unread' : '' }} d-flex justify-content-between align-items-center g-3 flex-wrap">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="fs-4 text-primary mt-1">
                                            @if($notif->type === 'booking_created')
                                                <i class="fa-solid fa-file-invoice"></i>
                                            @elseif($notif->type === 'payment_success')
                                                <i class="fa-solid fa-circle-check text-success"></i>
                                            @elseif($notif->type === 'booking_cancelled')
                                                <i class="fa-solid fa-circle-xmark text-danger"></i>
                                            @elseif($notif->type === 'payment_refunded')
                                                <i class="fa-solid fa-rotate-left text-warning"></i>
                                            @else
                                                <i class="fa-solid fa-bell"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ $notif->title }}</h6>
                                            <p class="text-secondary small mb-1">{{ $notif->message }}</p>
                                            <small class="text-secondary-light fs-8">{{ $notif->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                    
                                    @if(is_null($notif->read_at))
                                        <form action="{{ route('notifications.read', $notif->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-light btn-sm border py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-check"></i></button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $notifications->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa-regular fa-bell-slash display-2 text-secondary mb-3"></i>
                            <h4 class="fw-bold">No Notifications</h4>
                            <p class="text-secondary">You are all caught up! When you register a booking, check out, or refund, alerts will show here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
