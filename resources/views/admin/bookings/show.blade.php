@extends('layouts.admin')

@section('title', 'Booking Details #' . $booking->booking_ref)
@section('page_title', 'Booking: ' . $booking->booking_ref)

@section('content')

    <div class="row g-4">
        <!-- Main Details -->
        <div class="col-lg-8">
            <div class="glass-card p-4 bg-white shadow-sm mb-4" style="border-radius: 16px;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="fw-bold mb-0">Booking Information</h5>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
                </div>

                <div class="p-3 bg-light rounded-4 mb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Booking Reference</small>
                            <span class="fw-bold text-primary fs-5">{{ $booking->booking_ref }}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Current Status</small>
                            @if($booking->status === 'confirmed')
                                <span class="badge bg-success text-white">Confirmed</span>
                            @elseif($booking->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending Payment</span>
                            @elseif($booking->status === 'cancelled')
                                <span class="badge bg-danger text-white">Cancelled</span>
                            @else
                                <span class="badge bg-secondary text-white">{{ ucfirst($booking->status) }}</span>
                            @endif
                        </div>
                        <div class="col-md-12">
                            <small class="text-secondary d-block">Travel Product Name</small>
                            @if($booking->bookable)
                                <span class="fw-bold text-dark fs-5">{{ $booking->bookable->name }}</span>
                                <span class="badge bg-white text-secondary border ms-2 small">{{ class_basename($booking->bookable_type) }}</span>
                            @else
                                <span class="text-muted">Deleted item</span>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Travel / Check-in Date</small>
                            <span class="fw-semibold">{{ $booking->check_in ? $booking->check_in->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Check-out Date</small>
                            <span class="fw-semibold">{{ $booking->check_out ? $booking->check_out->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Guests registered</small>
                            <span class="fw-semibold">{{ $booking->guests }} guests</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Total Price Charged</small>
                            <span class="fw-bold text-primary fs-5">₹{{ number_format($booking->total_price) }}</span>
                        </div>
                    </div>
                </div>

                @if($booking->notes)
                    <div class="p-3 bg-light rounded-4">
                        <small class="text-secondary d-block mb-1">Customer Notes</small>
                        <p class="mb-0 small text-secondary">{{ $booking->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Update Status Box -->
            <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
                <h5 class="fw-bold mb-3">Update Booking Status</h5>
                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="row g-2 align-items-center">
                    @csrf
                    <div class="col-md-8">
                        <select name="status" class="form-select p-3 bg-light border-0" style="border-radius: 12px;">
                            <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending Payment</option>
                            <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed / Paid</option>
                            <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-premium w-100 py-3">Update Status</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar Widgets -->
        <div class="col-lg-4">
            <!-- Customer info -->
            <div class="glass-card p-4 bg-white shadow-sm mb-4" style="border-radius: 16px;">
                <h5 class="fw-bold mb-3">Customer Information</h5>
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($booking->user->avatar)
                        <img src="{{ asset('storage/' . $booking->user->avatar) }}" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;" alt="Avatar">
                    @else
                        <i class="fa-solid fa-circle-user fs-1 text-secondary"></i>
                    @endif
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">{{ $booking->user->name }}</h6>
                        <small class="text-secondary">Role: {{ ucfirst($booking->user->role) }}</small>
                    </div>
                </div>
                <hr>
                <div class="small text-secondary mb-2"><i class="fa-solid fa-envelope me-2 text-primary-light"></i>{{ $booking->user->email }}</div>
                <div class="small text-secondary mb-2"><i class="fa-solid fa-phone me-2 text-primary-light"></i>{{ $booking->user->phone ?? 'N/A' }}</div>
                <div class="small text-secondary"><i class="fa-solid fa-map-location-dot me-2 text-primary-light"></i>{{ $booking->user->address ?? 'N/A' }}</div>
            </div>

            <!-- Payment details -->
            <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
                <h5 class="fw-bold mb-3">Payment Receipt Details</h5>
                @if($booking->payment)
                    <div class="row g-2 small">
                        <div class="col-6 text-secondary">Amount Paid</div>
                        <div class="col-6 fw-bold text-dark text-end">₹{{ number_format($booking->payment->amount) }}</div>
                        <div class="col-6 text-secondary">Gateway Method</div>
                        <div class="col-6 fw-semibold text-dark text-end">{{ strtoupper($booking->payment->payment_method) }}</div>
                        <div class="col-6 text-secondary">Transaction ID</div>
                        <div class="col-6 text-truncate text-end" title="{{ $booking->payment->transaction_id }}">{{ Str::limit($booking->payment->transaction_id, 15) }}</div>
                        <div class="col-6 text-secondary">Receipt Date</div>
                        <div class="col-6 text-end">{{ $booking->payment->created_at->format('M d, Y H:i') }}</div>
                    </div>
                @else
                    <div class="text-center py-3 text-secondary small">
                        <i class="fa-solid fa-credit-card display-6 mb-2 text-muted"></i>
                        <p class="mb-0">No payment transaction has been processed for this booking.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
