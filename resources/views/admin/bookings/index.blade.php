@extends('layouts.admin')

@section('title', 'Manage Bookings')
@section('page_title', 'Customer Bookings Management')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <!-- Filters Bar -->
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by reference or customer..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Payment</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-premium px-4"><i class="fa-solid fa-magnifying-glass me-2"></i>Search</button>
                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </div>
        </form>

        <!-- Bookings Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Ref Code</th>
                        <th>Customer</th>
                        <th>Bookable Item</th>
                        <th>Travel Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td class="fw-bold text-primary">{{ $booking->booking_ref }}</td>
                            <td>
                                <span class="fw-bold d-block">{{ $booking->user->name }}</span>
                                <small class="text-secondary">{{ $booking->user->email }}</small>
                            </td>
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
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td class="fw-bold text-dark">₹{{ number_format($booking->total_price) }}</td>
                            <td>
                                @if($booking->status === 'confirmed')
                                    <span class="badge bg-success text-white px-2 py-1 small">Confirmed</span>
                                @elseif($booking->status === 'pending')
                                    <span class="badge bg-warning text-dark px-2 py-1 small">Pending</span>
                                @elseif($booking->status === 'cancelled')
                                    <span class="badge bg-danger text-white px-2 py-1 small">Cancelled</span>
                                @else
                                    <span class="badge bg-secondary text-white px-2 py-1 small">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-light btn-sm border py-2 px-3" style="border-radius: 8px;">Manage</a>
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
    </div>

@endsection
