@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')

    <div class="container mt-5">
        <div class="row g-4">
            <!-- Sidebar Navigation Links for User Dashboard -->
            <div class="col-lg-3">
                <div class="glass-card p-4 bg-white">
                    <h5 class="fw-bold mb-4">Traveler Dashboard</h5>
                    <ul class="nav flex-column gap-2 mb-0">
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 fw-semibold rounded-3 bg-light text-primary" href="{{ route('bookings.index') }}">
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
                    <h3 class="fw-bold mb-4">My Bookings</h3>
                    
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Ref Code</th>
                                        <th>Product</th>
                                        <th>Travel Date</th>
                                        <th>Total Price</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                        <tr>
                                            <td class="fw-bold text-primary">{{ $booking->booking_ref }}</td>
                                            <td>
                                                @if($booking->bookable)
                                                    <span class="fw-semibold text-dark">{{ $booking->bookable->name }}</span>
                                                    <small class="text-secondary d-block">{{ class_basename($booking->bookable_type) }}</small>
                                                @else
                                                    <span class="text-muted">Item deleted</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($booking->check_in)
                                                    <span class="small">{{ $booking->check_in->format('M d, Y') }}</span>
                                                    @if($booking->check_out)
                                                        <i class="fa-solid fa-arrow-right text-muted mx-1"></i>
                                                        <span class="small">{{ $booking->check_out->format('M d, Y') }}</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold text-dark">₹{{ number_format($booking->total_price) }}</td>
                                            <td>
                                                @if($booking->status === 'pending')
                                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending Payment</span>
                                                @elseif($booking->status === 'confirmed')
                                                    <span class="badge bg-success text-white px-3 py-2 rounded-pill">Confirmed</span>
                                                @elseif($booking->status === 'cancelled')
                                                    <span class="badge bg-danger text-white px-3 py-2 rounded-pill">Cancelled</span>
                                                @else
                                                    <span class="badge bg-secondary text-white px-3 py-2 rounded-pill">{{ ucfirst($booking->status) }}</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="d-flex justify-content-end gap-2">
                                                    @if($booking->status === 'pending')
                                                        <a href="{{ route('payments.intent', ['booking_id' => $booking->id]) }}" class="btn btn-primary btn-sm py-2 px-3 border-0" style="border-radius: 8px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);">Pay</a>
                                                    @endif
                                                    <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-light btn-sm border py-2 px-3" style="border-radius: 8px;">View</a>
                                                    @if($booking->status === 'confirmed')
                                                        <a href="{{ route('bookings.invoice', $booking->id) }}" class="btn btn-outline-secondary btn-sm py-2 px-3" style="border-radius: 8px;" title="Invoice PDF"><i class="fa-solid fa-file-pdf"></i></a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $bookings->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa-solid fa-suitcase display-2 text-secondary mb-3"></i>
                            <h4 class="fw-bold">No Bookings Yet</h4>
                            <p class="text-secondary">Explore destinations, hotels, and packages and make your first booking today!</p>
                            <a href="{{ route('home') }}" class="btn btn-premium">Find Adventures</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
