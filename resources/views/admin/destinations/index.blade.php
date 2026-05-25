@extends('layouts.admin')

@section('title', 'Manage Destinations')
@section('page_title', 'Destination Management')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">Destinations List</h5>
            <a href="{{ route('admin.destinations.create') }}" class="btn btn-premium btn-sm py-2 px-3"><i class="fa-solid fa-plus me-1"></i>Create Destination</a>
        </div>

        <!-- Search Bar -->
        <form action="{{ route('admin.destinations.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by name, country, or city..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-premium px-4"><i class="fa-solid fa-magnifying-glass me-2"></i>Search</button>
                @if(request()->anyFilled(['search']))
                    <a href="{{ route('admin.destinations.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </div>
        </form>

        <!-- Destinations Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Category</th>
                        <th>Budget Range</th>
                        <th>Featured</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($destinations as $dest)
                        <tr>
                            <td>
                                <div class="rounded-3 overflow-hidden" style="width: 60px; height: 50px;">
                                    @if($dest->image)
                                        <img src="{{ asset('storage/' . $dest->image) }}" class="w-100 h-100" style="object-fit: cover;" alt="Image">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=2021&auto=format&fit=crop" class="w-100 h-100" style="object-fit: cover;" alt="Placeholder">
                                    @endif
                                </div>
                            </td>
                            <td class="fw-bold text-dark">{{ $dest->name }}</td>
                            <td>{{ $dest->city }}, {{ $dest->country }}</td>
                            <td>
                                <span class="badge bg-light text-dark border small">{{ $dest->category ? $dest->category->name : 'N/A' }}</span>
                            </td>
                            <td class="fw-semibold text-primary">${{ number_format($dest->budget_min) }} - ${{ number_format($dest->budget_max) }}</td>
                            <td>
                                @if($dest->is_featured)
                                    <span class="badge bg-success text-white px-2 py-1 small">Featured</span>
                                @else
                                    <span class="badge bg-secondary text-white px-2 py-1 small">No</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.destinations.edit', $dest->id) }}" class="btn btn-light btn-sm border py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-pen-to-square me-1"></i>Edit</a>
                                    
                                    <form action="{{ route('admin.destinations.destroy', $dest->id) }}" method="POST" onsubmit="return confirm('Delete this destination?');">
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
            {{ $destinations->links() }}
        </div>
    </div>

@endsection
