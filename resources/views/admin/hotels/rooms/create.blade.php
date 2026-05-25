@extends('layouts.admin')

@section('title', 'Add Room Type - ' . $hotel->name)
@section('page_title', 'Add Room Type')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="fw-bold mb-0">Room Details Form</h5>
            <a href="{{ route('admin.hotels.rooms', $hotel->id) }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
        </div>

        <form action="{{ route('admin.hotels.rooms.store', $hotel->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Room Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Deluxe Sea View Suite" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Room Type</label>
                    <select name="type" class="form-select" required>
                        <option value="standard" selected>Standard</option>
                        <option value="deluxe">Deluxe</option>
                        <option value="suite">Suite</option>
                        <option value="family">Family Room</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold">Price per Night ($)</label>
                    <input type="number" name="price_per_night" class="form-control" placeholder="150" required min="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Max Capacity (Guests)</label>
                    <input type="number" name="capacity" class="form-control" value="2" required min="1">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Room Images</label>
                    <input type="file" name="images[]" class="form-control" multiple>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold d-block">Room Amenities</label>
                    <div class="row g-2">
                        @php 
                            $amenities = ['AC', 'TV', 'WiFi', 'Mini Bar', 'Balcony', 'Safe', 'Bathtub', 'Sea View', 'Desk', 'Ironing Board'];
                        @endphp
                        @foreach($amenities as $amenity)
                            <div class="col-md-3 col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="amenities[]" value="{{ $amenity }}" id="ramenity-{{ $loop->index }}">
                                    <label class="form-check-label small" for="ramenity-{{ $loop->index }}">{{ $amenity }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_available" value="1" id="isAvailableSwitch" checked>
                        <label class="form-check-label fw-bold small" for="isAvailableSwitch">Room is Available for Bookings</label>
                    </div>
                </div>

                <div class="col-12 pt-3 border-top">
                    <button type="submit" class="btn btn-premium py-2 px-5">Add Room Type</button>
                </div>
            </div>
        </form>
    </div>

@endsection
