@extends('layouts.admin')

@section('title', 'Manage Blogs')
@section('page_title', 'Blog Management')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">Blog Articles List</h5>
            <a href="{{ route('admin.blogs.create') }}" class="btn btn-premium btn-sm py-2 px-3"><i class="fa-solid fa-plus me-1"></i>Create Article</a>
        </div>

        <!-- Search Bar -->
        <form action="{{ route('admin.blogs.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by article title..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-premium px-4"><i class="fa-solid fa-magnifying-glass me-2"></i>Search</button>
                @if(request()->anyFilled(['search']))
                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-light border"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </div>
        </form>

        <!-- Blogs Table -->
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Article Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Views</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blogs as $blog)
                        <tr>
                            <td>
                                <div class="rounded-3 overflow-hidden" style="width: 60px; height: 50px;">
                                    @if($blog->image)
                                        <img src="{{ asset('storage/' . $blog->image) }}" class="w-100 h-100" style="object-fit: cover;" alt="Image">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?q=80&w=2070&auto=format&fit=crop" class="w-100 h-100" style="object-fit: cover;" alt="Placeholder">
                                    @endif
                                </div>
                            </td>
                            <td class="fw-bold text-dark text-truncate" style="max-width: 250px;" title="{{ $blog->title }}">{{ $blog->title }}</td>
                            <td>
                                <span class="badge bg-light text-dark border small">{{ $blog->category ? $blog->category->name : 'N/A' }}</span>
                            </td>
                            <td>{{ $blog->user->name }}</td>
                            <td class="fw-bold">{{ number_format($blog->views) }}</td>
                            <td>
                                @if($blog->status === 'published')
                                    <span class="badge bg-success text-white px-2 py-1 small">Published</span>
                                @else
                                    <span class="badge bg-warning text-dark px-2 py-1 small">Draft</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-light btn-sm border py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-pen-to-square me-1"></i>Edit</a>
                                    
                                    <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Delete this blog article permanently?');">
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
            {{ $blogs->links() }}
        </div>
    </div>

@endsection
