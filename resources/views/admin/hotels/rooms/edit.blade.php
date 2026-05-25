@extends('layouts.admin')

@section('title', 'Edit Room Type - ' . $hotel->name)
@section('page_title', 'Edit Room Type')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="fw-bold mb-0">Edit Room Form</h5>
            <a href="{{ route('admin.hotels.rooms', $hotel->id) }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
        </div>

        <form action="{{ route('admin.hotels.rooms.update', [$hotel->id, $room->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Room Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Deluxe Sea View Suite" required value="{{ $room->name }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Room Type</label>
                    <select name="type" class="form-select" required>
                        <option value="standard" {{ $room->type === 'standard' ? 'selected' : '' }}>Standard</option>
                        <option value="deluxe" {{ $room->type === 'deluxe' ? 'selected' : '' }}>Deluxe</option>
                        <option value="suite" {{ $room->type === 'suite' ? 'selected' : '' }}>Suite</option>
                        <option value="family" {{ $room->type === 'family' ? 'selected' : '' }}>Family Room</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold">Price per Night ($)</label>
                    <input type="number" name="price_per_night" class="form-control" placeholder="150" required min="0" value="{{ $room->price_per_night }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Max Capacity (Guests)</label>
                    <input type="number" name="capacity" class="form-control" value="{{ $room->capacity }}" required min="1">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Room Images</label>
                    <input type="file" name="images[]" class="form-control" multiple>
                    @if($room->images && count($room->images) > 0)
                        <div class="mt-2 small text-secondary">
                            Current Images (will be replaced if you upload new files):
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @foreach($room->images as $file)
                                    <div class="rounded-3 overflow-hidden" style="width: 50px; height: 50px;">
                                        <img src="{{ asset('storage/' . $file) }}" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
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
                                    <input class="form-check-input" type="checkbox" name="amenities[]" value="{{ $amenity }}" id="ramenity-{{ $loop->index }}"
                                        {{ $room->amenities && in_array($amenity, $room->amenities) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="ramenity-{{ $loop->index }}">{{ $amenity }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_available" value="1" id="isAvailableSwitch" {{ $room->is_available ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold small" for="isAvailableSwitch">Room is Available for Bookings</label>
                    </div>
                </div>

                <div class="col-12 pt-3 border-top">
                    <button type="submit" class="btn btn-premium py-2 px-5">Update Room Type</button>
                </div>
            </div>
        </form>
    </div>

@endsection
