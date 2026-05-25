@extends('layouts.app')

@section('title', 'Booking #' . $booking->booking_ref)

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
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                        <h3 class="fw-bold mb-0">Booking Details</h3>
                        <a href="{{ route('bookings.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
                    </div>
                    
                    <div class="row g-4">
                        <!-- Details Panel -->
                        <div class="col-md-7">
                            <div class="p-3 bg-light rounded-4 mb-4">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <small class="text-secondary d-block">Booking Reference</small>
                                        <span class="fw-bold text-primary">{{ $booking->booking_ref }}</span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-secondary d-block">Status</small>
                                        @if($booking->status === 'pending')
                                            <span class="badge bg-warning text-dark">Pending Payment</span>
                                        @elseif($booking->status === 'confirmed')
                                            <span class="badge bg-success text-white">Confirmed</span>
                                        @elseif($booking->status === 'cancelled')
                                            <span class="badge bg-danger text-white">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary text-white">{{ ucfirst($booking->status) }}</span>
                                        @endif
                                    </div>
                                    <div class="col-12">
                                        <small class="text-secondary d-block">Booked Item</small>
                                        @if($booking->bookable)
                                            <span class="fw-bold text-dark fs-5">{{ $booking->bookable->name }}</span>
                                            <span class="badge bg-white text-secondary border ms-2 small">{{ class_basename($booking->bookable_type) }}</span>
                                        @else
                                            <span class="text-muted">Deleted item</span>
                                        @endif
                                    </div>
                                    <div class="col-6">
                                        <small class="text-secondary d-block">Check-In / Travel Date</small>
                                        <span class="fw-semibold">{{ $booking->check_in ? $booking->check_in->format('M d, Y') : 'N/A' }}</span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-secondary d-block">Check-Out Date</small>
                                        <span class="fw-semibold">{{ $booking->check_out ? $booking->check_out->format('M d, Y') : 'N/A' }}</span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-secondary d-block">Number of Guests</small>
                                        <span class="fw-semibold">{{ $booking->guests }} guests</span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-secondary d-block">Total Price</small>
                                        <span class="fw-bold text-primary fs-5">₹{{ number_format($booking->total_price) }}</span>
                                    </div>
                                </div>
                            </div>

                            @if($booking->notes)
                                <div class="p-3 bg-light rounded-4">
                                    <small class="text-secondary d-block mb-1">Notes / Instructions</small>
                                    <p class="mb-0 small text-secondary">{{ $booking->notes }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Billing & Payment Panel -->
                        <div class="col-md-5">
                            <div class="glass-card p-3 bg-white mb-4 border" style="border-radius: 16px;">
                                <h5 class="fw-bold mb-3">Traveler Info</h5>
                                <p class="mb-1 fw-bold text-dark">{{ $booking->user->name }}</p>
                                <p class="mb-1 text-secondary small"><i class="fa-solid fa-envelope me-1"></i>{{ $booking->user->email }}</p>
                                <p class="mb-0 text-secondary small"><i class="fa-solid fa-phone me-1"></i>{{ $booking->user->phone ?? 'No phone' }}</p>
                            </div>

                            @if($booking->payment)
                                <div class="glass-card p-3 bg-white border" style="border-radius: 16px;">
                                    <h5 class="fw-bold mb-3">Payment Receipt</h5>
                                    <div class="row g-2 small">
                                        <div class="col-6 text-secondary">Amount Paid</div>
                                        <div class="col-6 fw-bold text-dark text-end">₹{{ number_format($booking->payment->amount) }}</div>
                                        
                                        <div class="col-6 text-secondary">Method</div>
                                        <div class="col-6 fw-semibold text-dark text-end">{{ strtoupper($booking->payment->payment_method) }}</div>
                                        
                                        <div class="col-6 text-secondary">Transaction ID</div>
                                        <div class="col-6 text-truncate text-end" title="{{ $booking->payment->transaction_id }}">{{ Str::limit($booking->payment->transaction_id, 15) }}</div>
                                        
                                        <div class="col-6 text-secondary">Payment Date</div>
                                        <div class="col-6 text-end">{{ $booking->payment->created_at->format('M d, Y') }}</div>
                                    </div>
                                </div>
                            @else
                                <div class="glass-card p-3 bg-light border text-center" style="border-radius: 16px;">
                                    <i class="fa-solid fa-credit-card display-6 text-secondary mb-2"></i>
                                    <p class="small text-secondary mb-3">No payment details available for this booking yet.</p>
                                    @if($booking->status === 'pending')
                                        <a href="{{ route('payments.intent', ['booking_id' => $booking->id]) }}" class="btn btn-premium btn-sm w-100 py-2">Complete Payment</a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footnote Action Triggers -->
                    <div class="d-flex align-items-center justify-content-between mt-5 pt-3 border-top flex-wrap gap-2">
                        @if($booking->status === 'confirmed')
                            <a href="{{ route('bookings.invoice', $booking->id) }}" class="btn btn-premium-outline py-2 px-4"><i class="fa-solid fa-file-pdf me-2"></i>Download PDF Invoice</a>
                        @endif
                        
                        @if($booking->status === 'pending' || $booking->status === 'confirmed')
                            <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking? This action is permanent.');" class="ms-auto">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger py-2 px-4"><i class="fa-solid fa-ban me-2"></i>Cancel Booking</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
