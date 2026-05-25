@extends('layouts.admin')

@section('title', 'Payment Audit Detail')
@section('page_title', 'Payment Transaction ID: ' . $payment->transaction_id)

@section('content')

    <div class="row g-4">
        <!-- Main Details -->
        <div class="col-lg-8">
            <div class="glass-card p-4 bg-white shadow-sm mb-4" style="border-radius: 16px;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="fw-bold mb-0">Transaction Audit</h5>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
                </div>

                <div class="p-3 bg-light rounded-4 mb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Transaction ID</small>
                            <code class="fw-bold text-dark fs-6">{{ $payment->transaction_id }}</code>
                        </div>
                        <div class="col-md-6">
                            <small class="text-secondary d-block">Transaction Status</small>
                            @if($payment->status === 'paid')
                                <span class="badge bg-success text-white px-3 py-2 rounded-pill">Paid</span>
                            @elseif($payment->status === 'refunded')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Refunded</span>
                            @else
                                <span class="badge bg-danger text-white px-3 py-2 rounded-pill text-uppercase">{{ $payment->status }}</span>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <small class="text-secondary d-block">Amount Charged</small>
                            <span class="fw-bold text-primary fs-4">₹{{ number_format($payment->amount) }}</span>
                            <span class="small text-uppercase text-secondary font-monospace">({{ $payment->currency }})</span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-secondary d-block">Gateway Method</small>
                            <span class="fw-bold text-dark text-uppercase fs-6">{{ $payment->payment_method }}</span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-secondary d-block">Transaction Time</small>
                            <span class="fw-semibold text-secondary">{{ $payment->created_at->format('M d, Y H:i:s') }}</span>
                        </div>
                        
                        @if($payment->stripe_payment_intent_id)
                            <div class="col-12 border-top pt-3 mt-3">
                                <small class="text-secondary d-block">Stripe Payment Intent ID</small>
                                <code class="text-secondary">{{ $payment->stripe_payment_intent_id }}</code>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Gateway Log details -->
                <div class="border-top pt-4">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-code text-primary me-2"></i>Gateway Webhook / Meta-Logs</h6>
                    @if($payment->gateway_response)
                        <div class="bg-dark rounded-4 p-3 overflow-auto" style="max-height: 250px;">
                            <pre class="text-light-green mb-0" style="font-size: 0.85em; font-family: monospace;"><code>{{ json_encode($payment->gateway_response, JSON_PRETTY_PRINT) }}</code></pre>
                        </div>
                    @else
                        <p class="text-secondary small">No raw log response recorded for this transaction.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Widgets -->
        <div class="col-lg-4">
            <!-- Customer info -->
            <div class="glass-card p-4 bg-white shadow-sm mb-4" style="border-radius: 16px;">
                <h5 class="fw-bold mb-3">Customer Profile</h5>
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($payment->user->avatar)
                        <img src="{{ asset('storage/' . $payment->user->avatar) }}" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;" alt="Avatar">
                    @else
                        <i class="fa-solid fa-circle-user fs-1 text-secondary"></i>
                    @endif
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">{{ $payment->user->name }}</h6>
                        <small class="text-secondary">Role: {{ ucfirst($payment->user->role) }}</small>
                    </div>
                </div>
                <hr>
                <div class="small text-secondary mb-2"><i class="fa-solid fa-envelope me-2 text-primary-light"></i>{{ $payment->user->email }}</div>
                <div class="small text-secondary mb-2"><i class="fa-solid fa-phone me-2 text-primary-light"></i>{{ $payment->user->phone ?? 'N/A' }}</div>
                <div class="small text-secondary"><i class="fa-solid fa-map-location-dot me-2 text-primary-light"></i>{{ $payment->user->address ?? 'N/A' }}</div>
            </div>

            <!-- Booking details -->
            <div class="glass-card p-4 bg-white shadow-sm mb-4" style="border-radius: 16px;">
                <h5 class="fw-bold mb-3">Booking Details</h5>
                @if($payment->booking)
                    <div class="row g-2 small">
                        <div class="col-6 text-secondary">Ref Code</div>
                        <div class="col-6 fw-bold text-end"><a href="{{ route('admin.bookings.show', $payment->booking->id) }}" class="text-primary">{{ $payment->booking->booking_ref }}</a></div>
                        
                        <div class="col-6 text-secondary">Booked Product</div>
                        <div class="col-6 fw-semibold text-dark text-end text-truncate" title="{{ $payment->booking->bookable ? $payment->booking->bookable->name : 'N/A' }}">
                            {{ $payment->booking->bookable ? $payment->booking->bookable->name : 'Deleted Product' }}
                        </div>
                        
                        <div class="col-6 text-secondary">Travel Date</div>
                        <div class="col-6 text-dark text-end">{{ $payment->booking->check_in ? $payment->booking->check_in->format('M d, Y') : 'N/A' }}</div>
                        
                        <div class="col-6 text-secondary">Booking Status</div>
                        <div class="col-6 text-end">
                            <span class="badge {{ $payment->booking->status === 'confirmed' ? 'bg-success' : 'bg-secondary' }} px-2 py-1 fs-8 text-white text-capitalize">
                                {{ $payment->booking->status }}
                            </span>
                        </div>
                    </div>
                @else
                    <div class="text-center py-3 text-secondary small">
                        <i class="fa-solid fa-calendar-xmark display-6 mb-2 text-muted"></i>
                        <p class="mb-0">Booking record has been deleted.</p>
                    </div>
                @endif
            </div>

            <!-- Audit Actions / Refunds -->
            @if($payment->status === 'paid')
                <div class="glass-card p-4 bg-light border-0 shadow-sm" style="border-radius: 16px;">
                    <h5 class="fw-bold mb-3">Refund & Cancel</h5>
                    <p class="text-secondary small mb-4">Refund this payment back to the traveler. This triggers Stripe refund processes and sets the reservation status to Cancelled.</p>
                    <form action="{{ route('admin.payments.refund', $payment->id) }}" method="POST" onsubmit="return confirm('Refund this payment transaction? This will refund via Stripe and cancel the related booking.');">
                        @csrf
                        <button type="submit" class="btn btn-warning w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-rotate-left"></i>Refund Transaction
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

@endsection
