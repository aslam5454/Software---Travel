@extends('layouts.admin')

@section('title', 'Manage Payments')
@section('page_title', 'Payment Transactions Management')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <!-- Filters Bar -->
        <form action="{{ route('admin.payments.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by transaction ID or user..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-premium px-4"><i class="fa-solid fa-magnifying-glass me-2"></i>Search</button>
                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </div>
        </form>

        <!-- Payments Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>User</th>
                        <th>Booking Ref</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Payment Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                        <tr>
                            <td class="text-truncate" style="max-width: 150px;" title="{{ $payment->transaction_id }}">
                                <code>{{ $payment->transaction_id }}</code>
                            </td>
                            <td>
                                <span class="fw-bold d-block">{{ $payment->user->name }}</span>
                                <small class="text-secondary">{{ $payment->user->email }}</small>
                            </td>
                            <td>
                                @if($payment->booking)
                                    <a href="{{ route('admin.bookings.show', $payment->booking->id) }}" class="fw-bold text-primary">{{ $payment->booking->booking_ref }}</a>
                                @else
                                    <span class="text-muted">Deleted booking</span>
                                @endif
                            </td>
                            <td class="fw-bold text-dark">₹{{ number_format($payment->amount) }}</td>
                            <td class="text-uppercase small">{{ $payment->payment_method }}</td>
                            <td>
                                @if($payment->status === 'paid')
                                    <span class="badge bg-success text-white px-2 py-1 small">Paid</span>
                                @elseif($payment->status === 'refunded')
                                    <span class="badge bg-warning text-dark px-2 py-1 small">Refunded</span>
                                @else
                                    <span class="badge bg-danger text-white px-2 py-1 small">{{ ucfirst($payment->status) }}</span>
                                @endif
                            </td>
                            <td class="small text-secondary">{{ $payment->created_at->format('M d, Y H:i') }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-light btn-sm border py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-eye me-1"></i>View</a>
                                    @if($payment->status === 'paid')
                                        <form action="{{ route('admin.payments.refund', $payment->id) }}" method="POST" onsubmit="return confirm('Refund this payment transaction? This will refund via Stripe and cancel the related booking.');" class="d-inline-block">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-warning btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-rotate-left me-1"></i>Refund</button>
                                        </form>
                                    @else
                                        <button class="btn btn-light btn-sm border py-2 px-3" disabled style="border-radius: 8px;">Refunded</button>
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
            {{ $payments->links() }}
        </div>
    </div>

@endsection
