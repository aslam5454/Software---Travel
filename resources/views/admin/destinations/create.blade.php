@extends('layouts.admin')

@section('title', 'Create Destination')
@section('page_title', 'Create Destination')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="fw-bold mb-0">Destination Details Form</h5>
            <a href="{{ route('admin.destinations.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
        </div>

        <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Destination Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Bali" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Country</label>
                    <input type="text" name="country" class="form-control" placeholder="e.g. Indonesia" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">City</label>
                    <input type="text" name="city" class="form-control" placeholder="e.g. Denpasar" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Main Cover Image</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Gallery Images</label>
                    <input type="file" name="gallery[]" class="form-control" multiple>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold">Latitude</label>
                    <input type="number" step="any" name="lat" class="form-control" placeholder="-8.3405">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Longitude</label>
                    <input type="number" step="any" name="lng" class="form-control" placeholder="115.0920">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Min Est. Budget ($)</label>
                    <input type="number" name="budget_min" class="form-control" placeholder="500">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Max Est. Budget ($)</label>
                    <input type="number" name="budget_max" class="form-control" placeholder="3000">
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Write description..."></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold">Travel Tips</label>
                    <textarea name="tips" class="form-control" rows="3" placeholder="Write local weather tips, safety advice..."></textarea>
                </div>

                <div class="col-12 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeaturedSwitch">
                        <label class="form-check-label fw-bold small" for="isFeaturedSwitch">Mark as Featured Destination</label>
                    </div>
                </div>

                <div class="col-12 pt-3 border-top">
                    <button type="submit" class="btn btn-premium py-2 px-5">Create Destination</button>
                </div>
            </div>
        </form>
    </div>

@endsection
