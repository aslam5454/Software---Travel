@extends('layouts.app')

@section('title', 'Payment History')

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
                            <a class="nav-link py-2 px-3 fw-semibold text-secondary rounded-3" href="{{ route('notifications.index') }}">
                                <i class="fa-solid fa-bell me-2"></i>Notifications
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2 px-3 fw-semibold rounded-3 bg-light text-primary" href="{{ route('payments.history') }}">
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
                    <h3 class="fw-bold mb-4">Payment History</h3>
                    
                    @if($payments->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Booking Ref</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Status</th>
                                        <th>Payment Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payments as $payment)
                                        <tr>
                                            <td class="text-truncate" style="max-width: 150px;" title="{{ $payment->transaction_id }}">
                                                <code>{{ $payment->transaction_id }}</code>
                                            </td>
                                            <td>
                                                @if($payment->booking)
                                                    <a href="{{ route('bookings.show', $payment->booking->id) }}" class="fw-bold text-primary">{{ $payment->booking->booking_ref }}</a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold text-dark">₹{{ number_format($payment->amount) }}</td>
                                            <td class="text-uppercase small">{{ $payment->payment_method }}</td>
                                            <td>
                                                @if($payment->status === 'paid')
                                                    <span class="badge bg-success text-white px-3 py-2 rounded-pill">Paid</span>
                                                @elseif($payment->status === 'refunded')
                                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Refunded</span>
                                                @else
                                                    <span class="badge bg-danger text-white px-3 py-2 rounded-pill">{{ ucfirst($payment->status) }}</span>
                                                @endif
                                            </td>
                                            <td class="small text-secondary">{{ $payment->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $payments->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa-solid fa-credit-card display-2 text-secondary mb-3"></i>
                            <h4 class="fw-bold">No Transactions Found</h4>
                            <p class="text-secondary">Your payment transactions receipts list will show here once you book and pay.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
