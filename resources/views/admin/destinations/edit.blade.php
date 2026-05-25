@extends('layouts.admin')

@section('title', 'Edit Destination')
@section('page_title', 'Edit Destination')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="fw-bold mb-0">Edit Destination Form</h5>
            <a href="{{ route('admin.destinations.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
        </div>

        <form action="{{ route('admin.destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Destination Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Bali" required value="{{ $destination->name }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $destination->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->icon }} {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Country</label>
                    <input type="text" name="country" class="form-control" placeholder="e.g. Indonesia" required value="{{ $destination->country }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">City</label>
                    <input type="text" name="city" class="form-control" placeholder="e.g. Denpasar" required value="{{ $destination->city }}">
                </div>
                
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Main Cover Image</label>
                    <input type="file" name="image" class="form-control">
                    @if($destination->image)
                        <div class="mt-2 small text-secondary">
                            Current Image:
                            <div class="rounded-3 overflow-hidden mt-1" style="width: 100px; height: 70px;">
                                <img src="{{ asset('storage/' . $destination->image) }}" class="w-100 h-100" style="object-fit: cover;">
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Gallery Images</label>
                    <input type="file" name="gallery[]" class="form-control" multiple>
                    @if($destination->gallery && count($destination->gallery) > 0)
                        <div class="mt-2 small text-secondary">
                            Current Gallery (will be replaced if you upload new files):
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @foreach($destination->gallery as $img)
                                    <div class="rounded-3 overflow-hidden" style="width: 50px; height: 50px;">
                                        <img src="{{ asset('storage/' . $img) }}" class="w-100 h-100" style="object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold">Latitude</label>
                    <input type="number" step="any" name="lat" class="form-control" placeholder="-8.3405" value="{{ $destination->lat }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Longitude</label>
                    <input type="number" step="any" name="lng" class="form-control" placeholder="115.0920" value="{{ $destination->lng }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Min Est. Budget ($)</label>
                    <input type="number" name="budget_min" class="form-control" placeholder="500" value="{{ $destination->budget_min }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Max Est. Budget ($)</label>
                    <input type="number" name="budget_max" class="form-control" placeholder="3000" value="{{ $destination->budget_max }}">
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Write description...">{{ $destination->description }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold">Travel Tips</label>
                    <textarea name="tips" class="form-control" rows="3" placeholder="Write local weather tips, safety advice...">{{ $destination->tips }}</textarea>
                </div>

                <div class="col-12 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeaturedSwitch" {{ $destination->is_featured ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold small" for="isFeaturedSwitch">Mark as Featured Destination</label>
                    </div>
                </div>

                <div class="col-12 pt-3 border-top">
                    <button type="submit" class="btn btn-premium py-2 px-5">Update Destination</button>
                </div>
            </div>
        </form>
    </div>

@endsection
