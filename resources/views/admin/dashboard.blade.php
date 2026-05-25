@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')

    <!-- Stats Row -->
    <div class="row g-4 mb-4">
        <!-- Revenue Card -->
        <div class="col-xl-3 col-sm-6">
            <div class="glass-card p-3 bg-white border border-start border-4 border-start-primary shadow-sm" style="border-radius: 12px;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-secondary small fw-bold text-uppercase">Total Revenue</span>
                        <h3 class="fw-bold mb-0 mt-1">₹{{ number_format($stats['total_revenue']) }}</h3>
                    </div>
                    <div class="fs-2 text-primary"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                </div>
            </div>
        </div>
        
        <!-- Bookings Card -->
        <div class="col-xl-3 col-sm-6">
            <div class="glass-card p-3 bg-white border border-start border-4 border-start-success shadow-sm" style="border-radius: 12px;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-secondary small fw-bold text-uppercase">Bookings</span>
                        <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['bookings_count']) }}</h3>
                    </div>
                    <div class="fs-2 text-success"><i class="fa-solid fa-calendar-check"></i></div>
                </div>
            </div>
        </div>
        
        <!-- Users Card -->
        <div class="col-xl-3 col-sm-6">
            <div class="glass-card p-3 bg-white border border-start border-4 border-start-warning shadow-sm" style="border-radius: 12px;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-secondary small fw-bold text-uppercase">Registered Users</span>
                        <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['users_count']) }}</h3>
                    </div>
                    <div class="fs-2 text-warning"><i class="fa-solid fa-users"></i></div>
                </div>
            </div>
        </div>
        
        <!-- Products Card -->
        <div class="col-xl-3 col-sm-6">
            <div class="glass-card p-3 bg-white border border-start border-4 border-start-danger shadow-sm" style="border-radius: 12px;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-secondary small fw-bold text-uppercase">Total Packages</span>
                        <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['packages_count']) }}</h3>
                    </div>
                    <div class="fs-2 text-danger"><i class="fa-solid fa-suitcase"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Revenue Chart -->
        <div class="col-xl-8">
            <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
                <h5 class="fw-bold mb-4">Revenue Growth Reports</h5>
                <div style="height: 300px; width: 100%;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Inventory Stats -->
        <div class="col-xl-4">
            <div class="glass-card p-4 bg-white shadow-sm h-100" style="border-radius: 16px;">
                <h5 class="fw-bold mb-4">Product Inventory</h5>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                    <li class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary"><i class="fa-solid fa-map-location-dot text-primary me-2"></i>Destinations</span>
                        <span class="badge bg-light text-dark border fw-bold">{{ $stats['destinations_count'] }}</span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary"><i class="fa-solid fa-hotel text-success me-2"></i>Hotels & Resorts</span>
                        <span class="badge bg-light text-dark border fw-bold">{{ $stats['hotels_count'] }}</span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary"><i class="fa-solid fa-suitcase text-danger me-2"></i>Tour Packages</span>
                        <span class="badge bg-light text-dark border fw-bold">{{ $stats['packages_count'] }}</span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary"><i class="fa-solid fa-star-half-stroke text-warning me-2"></i>User Reviews</span>
                        <span class="badge bg-light text-dark border fw-bold">{{ $stats['reviews_count'] }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bookings & Payments Tables -->
    <div class="row g-4">
        <!-- Recent Bookings -->
        <div class="col-lg-6">
            <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
                <h5 class="fw-bold mb-3">Recent Bookings</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Ref</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentBookings as $rb)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $rb->booking_ref }}</td>
                                    <td>{{ $rb->user->name }}</td>
                                    <td class="fw-bold">₹{{ number_format($rb->total_price) }}</td>
                                    <td>
                                        @if($rb->status === 'confirmed')
                                            <span class="badge bg-success text-white">Paid</span>
                                        @elseif($rb->status === 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @else
                                            <span class="badge bg-danger text-white">Cancelled</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Payments -->
        <div class="col-lg-6">
            <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
                <h5 class="fw-bold mb-3">Recent Payments</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Transaction</th>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Method</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPayments as $rp)
                                <tr>
                                    <td class="text-truncate" style="max-width: 120px;" title="{{ $rp->transaction_id }}">
                                        <code>{{ $rp->transaction_id }}</code>
                                    </td>
                                    <td>{{ $rp->user->name }}</td>
                                    <td class="fw-bold text-success">₹{{ number_format($rp->amount) }}</td>
                                    <td class="text-uppercase small">{{ $rp->payment_method }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            const chartLabels = {!! json_encode($chartLabels) !!};
            const chartData = {!! json_encode($chartData) !!};

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartLabels.length > 0 ? chartLabels : ['No Data'],
                    datasets: [{
                        label: 'Monthly Revenue (₹)',
                        data: chartData.length > 0 ? chartData : [0],
                        borderColor: '#0f766e',
                        backgroundColor: 'rgba(15, 118, 110, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f1f5f9'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
