@extends('layouts.admin')

@section('title', 'Manage Hotels')
@section('page_title', 'Hotel Management')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">Hotels & Resorts List</h5>
            <a href="{{ route('admin.hotels.create') }}" class="btn btn-premium btn-sm py-2 px-3"><i class="fa-solid fa-plus me-1"></i>Create Hotel</a>
        </div>

        <!-- Search Bar -->
        <form action="{{ route('admin.hotels.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by hotel name..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-premium px-4"><i class="fa-solid fa-magnifying-glass me-2"></i>Search</button>
                @if(request()->anyFilled(['search']))
                    <a href="{{ route('admin.hotels.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </div>
        </form>

        <!-- Hotels Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Star Rating</th>
                        <th>Featured</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hotels as $hotel)
                        <tr>
                            <td>
                                <div class="rounded-3 overflow-hidden" style="width: 60px; height: 50px;">
                                    @if($hotel->gallery && count($hotel->gallery) > 0)
                                        <img src="{{ asset('storage/' . $hotel->gallery[0]) }}" class="w-100 h-100" style="object-fit: cover;" alt="Cover">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop" class="w-100 h-100" style="object-fit: cover;" alt="Placeholder">
                                    @endif
                                </div>
                            </td>
                            <td class="fw-bold text-dark">{{ $hotel->name }}</td>
                            <td>{{ $hotel->destination->name }} ({{ $hotel->destination->country }})</td>
                            <td>
                                <div class="text-warning">
                                    @for($i=0; $i<$hotel->star_rating; $i++)
                                        <i class="fa-solid fa-star small"></i>
                                    @endfor
                                </div>
                            </td>
                            <td>
                                @if($hotel->is_featured)
                                    <span class="badge bg-success text-white px-2 py-1 small">Featured</span>
                                @else
                                    <span class="badge bg-secondary text-white px-2 py-1 small">No</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2 flex-wrap">
                                    <a href="{{ route('admin.hotels.rooms', $hotel->id) }}" class="btn btn-outline-primary btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-bed me-1"></i>Rooms ({{ $hotel->rooms->count() }})</a>
                                    
                                    <a href="{{ route('admin.hotels.edit', $hotel->id) }}" class="btn btn-light btn-sm border py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-pen-to-square me-1"></i>Edit</a>
                                    
                                    <form action="{{ route('admin.hotels.destroy', $hotel->id) }}" method="POST" onsubmit="return confirm('Delete this hotel and all its rooms permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $hotels->links() }}
        </div>
    </div>

@endsection
