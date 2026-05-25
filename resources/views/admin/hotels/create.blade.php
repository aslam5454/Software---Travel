@extends('layouts.admin')

@section('title', 'Create Hotel')
@section('page_title', 'Create Hotel')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="fw-bold mb-0">Hotel Details Form</h5>
            <a href="{{ route('admin.hotels.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
        </div>

        <form action="{{ route('admin.hotels.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Hotel Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. The Grand Palace Resort" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Destination Location</label>
                    <select name="destination_id" class="form-select" required>
                        <option value="">Select Destination</option>
                        @foreach($destinations as $dest)
                            <option value="{{ $dest->id }}">{{ $dest->name }} ({{ $dest->country }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-bold">Street Address</label>
                    <input type="text" name="address" class="form-control" placeholder="e.g. 123 Luxury Beach Road" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Star Rating</label>
                    <select name="star_rating" class="form-select" required>
                        <option value="3">3 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="5" selected>5 Stars</option>
                        <option value="2">2 Stars</option>
                        <option value="1">1 Star</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold">Check-In Time</label>
                    <input type="text" name="check_in_time" class="form-control" value="14:00" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Check-Out Time</label>
                    <input type="text" name="check_out_time" class="form-control" value="12:00" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Gallery Images</label>
                    <input type="file" name="gallery[]" class="form-control" multiple>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold d-block">Hotel Amenities</label>
                    <div class="row g-2">
                        @php 
                            $amenities = ['WiFi', 'Pool', 'Spa', 'Gym', 'Restaurant', 'Airport Transfer', 'Room Service', 'Bar', 'Beach Front', 'Valet Parking'];
                        @endphp
                        @foreach($amenities as $amenity)
                            <div class="col-md-3 col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="amenities[]" value="{{ $amenity }}" id="amenity-{{ $loop->index }}">
                                    <label class="form-check-label small" for="amenity-{{ $loop->index }}">{{ $amenity }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold">Description Profile</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Write description about luxury features, fine dining..."></textarea>
                </div>

                <div class="col-12 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeaturedSwitch">
                        <label class="form-check-label fw-bold small" for="isFeaturedSwitch">Mark as Featured Hotel</label>
                    </div>
                </div>

                <div class="col-12 pt-3 border-top">
                    <button type="submit" class="btn btn-premium py-2 px-5">Create Hotel</button>
                </div>
            </div>
        </form>
    </div>

@endsection
