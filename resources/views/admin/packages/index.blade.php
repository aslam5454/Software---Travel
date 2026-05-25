@extends('layouts.admin')

@section('title', 'Manage Packages')
@section('page_title', 'Tour Packages Management')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">Tour Packages List</h5>
            <a href="{{ route('admin.packages.create') }}" class="btn btn-premium btn-sm py-2 px-3"><i class="fa-solid fa-plus me-1"></i>Create Tour Package</a>
        </div>

        <!-- Search Bar -->
        <form action="{{ route('admin.packages.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by package name..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-premium px-4"><i class="fa-solid fa-magnifying-glass me-2"></i>Search</button>
                @if(request()->anyFilled(['search']))
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </div>
        </form>

        <!-- Packages Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Package Name</th>
                        <th>Destination</th>
                        <th>Duration</th>
                        <th>Price/Person</th>
                        <th>Featured</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($packages as $pkg)
                        <tr>
                            <td>
                                <div class="rounded-3 overflow-hidden" style="width: 60px; height: 50px;">
                                    @if($pkg->gallery && count($pkg->gallery) > 0)
                                        <img src="{{ asset('storage/' . $pkg->gallery[0]) }}" class="w-100 h-100" style="object-fit: cover;" alt="Cover">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=2070&auto=format&fit=crop" class="w-100 h-100" style="object-fit: cover;" alt="Placeholder">
                                    @endif
                                </div>
                            </td>
                            <td class="fw-bold text-dark">{{ $pkg->name }}</td>
                            <td>{{ $pkg->destination ? $pkg->destination->name : 'N/A' }}</td>
                            <td>{{ $pkg->duration_days }} Days</td>
                            <td class="fw-bold text-primary">₹{{ number_format($pkg->price) }}</td>
                            <td>
                                @if($pkg->is_featured)
                                    <span class="badge bg-success text-white px-2 py-1 small">Featured</span>
                                @else
                                    <span class="badge bg-secondary text-white px-2 py-1 small">No</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.packages.edit', $pkg->id) }}" class="btn btn-light btn-sm border py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-pen-to-square me-1"></i>Edit</a>
                                    
                                    <form action="{{ route('admin.packages.destroy', $pkg->id) }}" method="POST" onsubmit="return confirm('Delete this tour package permanently?');">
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
            {{ $packages->links() }}
        </div>
    </div>

@endsection
