@extends('layouts.admin')

@section('title', 'Manage Rooms - ' . $hotel->name)
@section('page_title', 'Rooms for: ' . $hotel->name)

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">Rooms List</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.hotels.rooms.create', $hotel->id) }}" class="btn btn-premium btn-sm py-2 px-3"><i class="fa-solid fa-plus me-1"></i>Add Room Type</a>
                <a href="{{ route('admin.hotels.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back to Hotels</a>
            </div>
        </div>

        <!-- Rooms Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Room Name</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Price/Night</th>
                        <th>Available</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if($hotel->rooms->count() > 0)
                        @foreach($hotel->rooms as $room)
                            <tr>
                                <td>
                                    <div class="rounded-3 overflow-hidden" style="width: 60px; height: 50px;">
                                        @if($room->images && count($room->images) > 0)
                                            <img src="{{ asset('storage/' . $room->images[0]) }}" class="w-100 h-100" style="object-fit: cover;" alt="Room Image">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=2074&auto=format&fit=crop" class="w-100 h-100" style="object-fit: cover;" alt="Placeholder">
                                        @endif
                                    </div>
                                </td>
                                <td class="fw-bold text-dark">{{ $room->name }}</td>
                                <td class="text-uppercase small">{{ $room->type }}</td>
                                <td>{{ $room->capacity }} Guests</td>
                                <td class="fw-bold text-primary">₹{{ number_format($room->price_per_night) }}</td>
                                <td>
                                    @if($room->is_available)
                                        <span class="badge bg-success text-white px-2 py-1 small">Yes</span>
                                    @else
                                        <span class="badge bg-danger text-white px-2 py-1 small">Blocked</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.hotels.rooms.edit', [$hotel->id, $room->id]) }}" class="btn btn-light btn-sm border py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-pen-to-square me-1"></i>Edit</a>
                                        
                                        <form action="{{ route('admin.hotels.rooms.destroy', [$hotel->id, $room->id]) }}" method="POST" onsubmit="return confirm('Delete this room type?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">
                                No room types registered for this hotel yet. Click "Add Room Type" to configure rooms.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

@endsection
