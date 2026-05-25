@extends('layouts.admin')

@section('title', 'Edit Blog Article')
@section('page_title', 'Edit Blog Article')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="fw-bold mb-0">Blog Article Form</h5>
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-light border btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>
        </div>

        <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-bold">Article Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Packing Guide for Iceland" required value="{{ old('title', $blog->title) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Category</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $blog->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->icon }} {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-bold">Featured Image</label>
                    <input type="file" name="image" class="form-control mb-2">
                    @if($blog->image)
                        <div class="small text-secondary mb-1">Current Image:</div>
                        <div class="rounded-3 overflow-hidden border" style="width: 120px; height: 80px;">
                            <img src="{{ asset('storage/' . $blog->image) }}" class="w-100 h-100" style="object-fit: cover;" alt="Current Blog Image">
                        </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Publishing Status</label>
                    <select name="status" class="form-select" required>
                        <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ old('status', $blog->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold">Article Body Content (HTML allowed)</label>
                    <textarea name="content" class="form-control" rows="12" placeholder="Write article content using HTML formatting..." required>{{ old('content', $blog->content) }}</textarea>
                </div>

                <div class="col-12 pt-3 border-top">
                    <button type="submit" class="btn btn-premium py-2 px-5">Update Article</button>
                </div>
            </div>
        </form>
    </div>

@endsection
