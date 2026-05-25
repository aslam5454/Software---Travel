@extends('layouts.admin')

@section('title', 'Manage Reviews')
@section('page_title', 'Reviews & Ratings Moderation')

@section('content')

    <div class="glass-card p-4 bg-white shadow-sm" style="border-radius: 16px;">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">Review Moderation List</h5>
            
            <form action="{{ route('admin.reviews.index') }}" method="GET" class="d-flex gap-2">
                <select name="approved" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Reviews</option>
                    <option value="1" {{ request('approved') === '1' ? 'selected' : '' }}>Approved Only</option>
                    <option value="0" {{ request('approved') === '0' ? 'selected' : '' }}>Pending Approval</option>
                </select>
                @if(request()->filled('approved'))
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-light btn-sm border"><i class="fa-solid fa-rotate-left"></i></a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Target Product</th>
                        <th>Rating</th>
                        <th style="max-width: 300px;">Review Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($review->user->avatar)
                                        <img src="{{ asset('storage/' . $review->user->avatar) }}" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;" alt="Avatar">
                                    @else
                                        <i class="fa-solid fa-circle-user fs-4 text-secondary"></i>
                                    @endif
                                    <div>
                                        <span class="fw-bold d-block text-dark small">{{ $review->user->name }}</span>
                                        <small class="text-secondary" style="font-size: 0.8em;">{{ $review->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($review->reviewable)
                                    <span class="fw-semibold text-dark">{{ $review->reviewable->name }}</span>
                                    <small class="text-secondary d-block" style="font-size: 0.8em;">{{ class_basename($review->reviewable_type) }}</small>
                                @else
                                    <span class="text-muted">Deleted Item</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-warning small" style="white-space: nowrap;">
                                    @for($i = 0; $i < $review->rating; $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                    @for($i = $review->rating; $i < 5; $i++)
                                        <i class="fa-regular fa-star text-muted"></i>
                                    @endfor
                                </div>
                                <small class="text-secondary font-monospace">({{ $review->rating }}/5)</small>
                            </td>
                            <td class="small text-secondary" style="max-width: 300px; white-space: normal; word-break: break-word;">
                                {{ $review->comment }}
                            </td>
                            <td>
                                @if($review->is_approved)
                                    <span class="badge bg-success text-white px-2 py-1 small">Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark px-2 py-1 small">Pending</span>
                                @endif
                            </td>
                            <td class="small text-secondary" style="white-space: nowrap;">
                                {{ $review->created_at->format('M d, Y') }}
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    @if(!$review->is_approved)
                                        <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-check me-1"></i>Approve</button>
                                        </form>
                                    @endif
                                    
                                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Delete this review permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm py-2 px-3" style="border-radius: 8px;"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="fa-regular fa-face-meh display-4 mb-3"></i>
                                <h6 class="fw-bold">No Reviews Submitted Yet</h6>
                                <p class="small text-secondary">Customer reviews for hotels, packages, and destinations will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $reviews->links() }}
        </div>
    </div>

@endsection
