@extends('layouts.app')

@section('title', 'Blogs')

@section('content')

    <!-- Header Section -->
    <div class="bg-gradient-premium text-white py-5 mb-5 text-center">
        <div class="container py-4">
            <h1 class="display-4 fw-bold">Travel Blog & Stories</h1>
            <p class="fs-5 mb-0">Get inspired by real travel guides, packing tips, and stories from our explorers.</p>
        </div>
    </div>

    <!-- Filters and Blogs Grid -->
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="glass-card p-4 bg-white">
                    <h5 class="fw-bold mb-4"><i class="fa-solid fa-sliders text-primary me-2"></i>Filter Options</h5>
                    <form action="{{ route('blogs.index') }}" method="GET">
                        <!-- Search Name -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Search Articles</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search keywords..." value="{{ request('search') }}">
                                <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Category</label>
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->icon }} {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-premium w-100 py-2">Apply Filters</button>
                        @if(request()->anyFilled(['search', 'category']))
                            <a href="{{ route('blogs.index') }}" class="btn btn-light w-100 mt-2 py-2 border"><i class="fa-solid fa-rotate-left me-2"></i>Clear Filters</a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Blogs Grid -->
            <div class="col-lg-9">
                @if($blogs->count() > 0)
                    <div class="row g-4">
                        @foreach($blogs as $blog)
                            <div class="col-md-6">
                                <div class="glass-card position-relative overflow-hidden h-100 bg-white">
                                    <div class="card-img-wrapper" style="height: 220px;">
                                        @if($blog->image)
                                            <img src="{{ asset('storage/' . $blog->image) }}" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="{{ $blog->title }}">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?q=80&w=2070&auto=format&fit=crop" class="w-100 h-100 card-img-zoom" style="object-fit: cover;" alt="Placeholder">
                                        @endif
                                    </div>
                                    
                                    <div class="p-4">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="badge bg-light text-primary border small">{{ $blog->category ? $blog->category->name : 'Travel' }}</span>
                                            <div class="text-secondary small">
                                                <i class="fa-solid fa-eye me-1 text-primary-light"></i>{{ number_format($blog->views) }} views
                                            </div>
                                        </div>
                                        
                                        <h4 class="fw-bold mb-3"><a href="{{ route('blogs.show', $blog->slug) }}" class="text-dark text-decoration-none hover-primary">{{ $blog->title }}</a></h4>
                                        <p class="text-secondary small">{{ Str::limit(strip_tags($blog->content), 120) }}</p>
                                        
                                        <hr class="my-3">
                                        
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="small fw-semibold text-dark"><i class="fa-solid fa-user-pen text-primary-light me-1"></i>{{ $blog->user->name }}</div>
                                            </div>
                                            <span class="small text-secondary-light">{{ $blog->created_at->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-5">
                        {{ $blogs->links() }}
                    </div>
                @else
                    <div class="glass-card text-center p-5 bg-white">
                        <i class="fa-regular fa-face-frown display-3 text-secondary mb-3"></i>
                        <h4 class="fw-bold">No Articles Found</h4>
                        <p class="text-secondary">Try adjusting your filters or search keywords to find other travel guides.</p>
                        <a href="{{ route('blogs.index') }}" class="btn btn-premium">Refresh Results</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
