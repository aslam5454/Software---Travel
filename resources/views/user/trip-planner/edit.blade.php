@extends('layouts.app')

@section('title', 'Edit Trip Plan')

@section('styles')
    <style>
        .itinerary-day-row {
            background-color: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 15px;
            margin-bottom: 15px;
            position: relative;
        }
        .btn-remove-day {
            position: absolute;
            top: 10px;
            right: 10px;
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
                        <h3 class="fw-bold mb-0">Edit Trip Plan</h3>
                        <a href="{{ route('trip-planner.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
                    </div>
                    
                    <form action="{{ route('trip-planner.update', $itinerary->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Trip Title</label>
                                <input type="text" name="title" class="form-control p-3 bg-light border-0" placeholder="e.g. Summer Vacation in Europe" required value="{{ $itinerary->title }}" style="border-radius: 12px;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Est. Total Budget (₹)</label>
                                <input type="number" name="budget" class="form-control p-3 bg-light border-0" placeholder="e.g. 5000" min="0" value="{{ $itinerary->budget }}" style="border-radius: 12px;">
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label small fw-bold">Select Destinations</label>
                                <select name="destinations[]" class="form-select p-3 bg-light border-0" multiple required style="border-radius: 12px; height: 120px;">
                                    @foreach($destinations as $dest)
                                        <option value="{{ $dest->name }}" 
                                            {{ $itinerary->destinations && in_array($dest->name, $itinerary->destinations) ? 'selected' : '' }}>
                                            {{ $dest->name }} ({{ $dest->country }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-1">Hold Ctrl/Cmd to select multiple destinations.</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold">Trip Notes / Overview</label>
                                <textarea name="notes" class="form-control p-3 bg-light border-0" rows="3" placeholder="Write any notes about accommodation details, flight booking dates..." style="border-radius: 12px;">{{ $itinerary->notes }}</textarea>
                            </div>

                            <!-- Dynamic Daily Schedule List builder -->
                            <div class="col-12 mt-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h5 class="fw-bold mb-0">Daily Schedule Planner</h5>
                                    <button type="button" class="btn btn-outline-primary btn-sm py-2 px-3" id="btnAddDay" style="border-radius: 8px;"><i class="fa-solid fa-plus me-1"></i>Add Day</button>
                                </div>

                                <div id="itineraryDaysContainer">
                                    @if($itinerary->schedule && count($itinerary->schedule) > 0)
                                        @foreach($itinerary->schedule as $index => $day)
                                            <div class="itinerary-day-row" id="dayRow-{{ $index }}">
                                                <button type="button" class="btn btn-outline-danger btn-sm btn-remove-day" data-id="{{ $index }}" style="border-radius: 8px;"><i class="fa-solid fa-trash"></i></button>
                                                <div class="row g-2">
                                                    <div class="col-md-2 col-4">
                                                        <label class="form-label small fw-bold">Day</label>
                                                        <input type="number" name="schedule[{{ $index }}][day]" class="form-control" value="{{ $day['day'] ?? $loop->iteration }}" required>
                                                    </div>
                                                    <div class="col-md-10 col-8">
                                                        <label class="form-label small fw-bold">Activity Title</label>
                                                        <input type="text" name="schedule[{{ $index }}][title]" class="form-control" placeholder="Activity Title" value="{{ $day['title'] ?? '' }}" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label small fw-bold">Activity Description</label>
                                                        <textarea name="schedule[{{ $index }}][description]" class="form-control" rows="2" placeholder="Activity Description">{{ $day['description'] ?? '' }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <!-- Fallback first row -->
                                        <div class="itinerary-day-row" id="dayRow-0">
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-remove-day" data-id="0" style="border-radius: 8px;"><i class="fa-solid fa-trash"></i></button>
                                            <div class="row g-2">
                                                <div class="col-md-2 col-4">
                                                    <label class="form-label small fw-bold">Day</label>
                                                    <input type="number" name="schedule[0][day]" class="form-control" value="1" required>
                                                </div>
                                                <div class="col-md-10 col-8">
                                                    <label class="form-label small fw-bold">Activity Title</label>
                                                    <input type="text" name="schedule[0][title]" class="form-control" placeholder="e.g. Arrival & Hotel Check-in" required>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold">Activity Description</label>
                                                    <textarea name="schedule[0][description]" class="form-control" rows="2" placeholder="e.g. Flight pick up, dinner at local bistro..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-12 mt-4 pt-3 border-top">
                                <button type="submit" class="btn btn-premium py-3 px-5">Update Trip Plan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let dayCount = {{ $itinerary->schedule ? count($itinerary->schedule) : 1 }};

            $('#btnAddDay').on('click', function() {
                let html = `
                    <div class="itinerary-day-row animate-fade-in-up" id="dayRow-${dayCount}">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-day" data-id="${dayCount}" style="border-radius: 8px;"><i class="fa-solid fa-trash"></i></button>
                        <div class="row g-2">
                            <div class="col-md-2 col-4">
                                <label class="form-label small fw-bold">Day</label>
                                <input type="number" name="schedule[${dayCount}][day]" class="form-control" value="${dayCount + 1}" required>
                            </div>
                            <div class="col-md-10 col-8">
                                <label class="form-label small fw-bold">Activity Title</label>
                                <input type="text" name="schedule[${dayCount}][title]" class="form-control" placeholder="e.g. Activity Title" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Activity Description</label>
                                <textarea name="schedule[${dayCount}][description]" class="form-control" rows="2" placeholder="Activity Description"></textarea>
                            </div>
                        </div>
                    </div>
                `;
                $('#itineraryDaysContainer').append(html);
                dayCount++;
            });

            $(document).on('click', '.btn-remove-day', function() {
                let id = $(this).data('id');
                $(`#dayRow-${id}`).fadeOut(function() {
                    $(this).remove();
                });
            });
        });
    </script>
@endsection
