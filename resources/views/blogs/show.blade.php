@extends('layouts.app')

@section('title', $blog->title)

@section('styles')
    <style>
        .blog-header-img {
            width: 100%;
            height: 45vh;
            min-height: 300px;
            object-fit: cover;
            border-radius: 20px;
        }
        .comment-node {
            border-left: 3px solid var(--primary-light);
            padding-left: 20px;
            margin-bottom: 20px;
        }
        .reply-node {
            border-left: 2px dashed #cbd5e1;
            padding-left: 15px;
            margin-top: 15px;
            margin-left: 30px;
        }
    </style>
@endsection

@section('content')

    <!-- Main Content Details -->
    <div class="container mt-4">
        <!-- Cover Image -->
        @if($blog->image)
            <img src="{{ asset('storage/' . $blog->image) }}" class="blog-header-img mb-4 shadow-sm" alt="{{ $blog->title }}">
        @else
            <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?q=80&w=2070&auto=format&fit=crop" class="blog-header-img mb-4 shadow-sm" alt="Placeholder">
        @endif

        <div class="row g-4">
            <!-- Left Column: Blog Post content -->
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-3 mb-2 small text-secondary">
                    <span class="badge bg-primary text-white px-3 py-2">{{ $blog->category ? $blog->category->name : 'Travel' }}</span>
                    <span><i class="fa-solid fa-user-pen text-primary-light me-1"></i>{{ $blog->user->name }}</span>
                    <span><i class="fa-regular fa-calendar text-primary-light me-1"></i>{{ $blog->created_at->format('M d, Y') }}</span>
                    <span><i class="fa-solid fa-eye text-primary-light me-1"></i>{{ number_format($blog->views) }} views</span>
                </div>
                
                <h1 class="fw-bold mb-4">{{ $blog->title }}</h1>

                <!-- Body Content -->
                <div class="glass-card p-4 bg-white mb-5">
                    <div class="blog-post-body text-secondary" style="line-height: 1.8; font-size: 1.05rem;">
                        {!! $blog->content !!}
                    </div>
                </div>

                <!-- Comments & Discussion Section -->
                <div class="glass-card p-4 bg-white mb-4">
                    <h3 class="fw-bold mb-4"><i class="fa-solid fa-comments text-primary me-2"></i>Comments ({{ $blog->comments->count() }})</h3>
                    
                    <!-- Write comment form -->
                    @auth
                        <form action="{{ route('blogs.comments.store', $blog->id) }}" method="POST" class="mb-4 p-3 bg-light rounded-4">
                            @csrf
                            <input type="hidden" name="parent_id" value="">
                            <h5 class="fw-bold mb-2">Leave a Comment</h5>
                            <div class="mb-3">
                                <textarea name="comment" class="form-control" rows="3" placeholder="Share your thoughts on this story..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-premium py-2 px-4">Post Comment</button>
                        </form>
                    @else
                        <div class="alert alert-light border text-center py-3 mb-4" style="border-radius: 12px;">
                            Please <a href="{{ route('login') }}" class="fw-bold">login</a> to participate in the discussion.
                        </div>
                    @endauth

                    <!-- Comments List -->
                    <div class="comments-list">
                        @if($blog->comments->count() > 0)
                            @foreach($blog->comments as $com)
                                <div class="comment-node">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            @if($com->user->avatar)
                                                <img src="{{ asset('storage/' . $com->user->avatar) }}" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover;" alt="Avatar">
                                            @else
                                                <i class="fa-solid fa-circle-user fs-5 text-secondary"></i>
                                            @endif
                                            <span class="fw-bold small">{{ $com->user->name }}</span>
                                        </div>
                                        <span class="small text-secondary-light fs-8">{{ $com->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-secondary small mb-2">{{ $com->comment }}</p>
                                    
                                    @auth
                                        <button class="btn btn-link text-primary-light p-0 small fw-bold text-decoration-none btn-trigger-reply" data-id="{{ $com->id }}">
                                            <i class="fa-solid fa-reply me-1"></i>Reply
                                        </button>
                                        
                                        <!-- Reply Form (Hidden by default) -->
                                        <form action="{{ route('blogs.comments.store', $blog->id) }}" method="POST" class="reply-form mt-3 p-3 bg-light rounded-4" id="replyForm-{{ $com->id }}" style="display: none;">
                                            @csrf
                                            <input type="hidden" name="parent_id" value="{{ $com->id }}">
                                            <div class="mb-2">
                                                <textarea name="comment" class="form-control" rows="2" placeholder="Write a reply..." required></textarea>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-premium btn-sm py-1 px-3">Submit</button>
                                                <button type="button" class="btn btn-light btn-sm py-1 px-3 border btn-cancel-reply" data-id="{{ $com->id }}">Cancel</button>
                                            </div>
                                        </form>
                                    @endauth

                                    <!-- Nested Replies -->
                                    @if($com->replies->count() > 0)
                                        @foreach($com->replies as $rep)
                                            @if($rep->is_approved)
                                                <div class="reply-node">
                                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                                        <div class="d-flex align-items-center gap-2">
                                                            @if($rep->user->avatar)
                                                                <img src="{{ asset('storage/' . $rep->user->avatar) }}" class="rounded-circle" style="width: 25px; height: 25px; object-fit: cover;" alt="Avatar">
                                                            @else
                                                                <i class="fa-solid fa-circle-user fs-6 text-secondary"></i>
                                                            @endif
                                                            <span class="fw-bold small text-dark">{{ $rep->user->name }}</span>
                                                            <span class="badge bg-light text-secondary border small">Author</span>
                                                        </div>
                                                        <span class="small text-secondary-light fs-8">{{ $rep->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <p class="text-secondary small mb-0">{{ $rep->comment }}</p>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <p class="text-secondary text-center py-3 mb-0">No comments yet. Start the conversation!</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar -->
            <div class="col-lg-4">
                <!-- Categories Card -->
                <div class="glass-card p-4 bg-white mb-4">
                    <h5 class="fw-bold mb-3">Blog Categories</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('blogs.index', ['category' => $cat->id]) }}" class="text-secondary text-decoration-none d-flex justify-content-between align-items-center hover-primary">
                                    <span>{{ $cat->icon }} {{ $cat->name }}</span>
                                    <span class="badge bg-light text-dark border">{{ $cat->blogs()->where('status', 'published')->count() }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Recent Posts Card -->
                @if($recentBlogs->count() > 0)
                    <div class="glass-card p-4 bg-white mb-4">
                        <h5 class="fw-bold mb-3">Recent Stories</h5>
                        <div class="d-flex flex-column gap-3">
                            @foreach($recentBlogs as $rb)
                                <div class="d-flex gap-2">
                                    <div class="rounded-3 overflow-hidden" style="width: 70px; height: 60px; flex-shrink: 0;">
                                        @if($rb->image)
                                            <img src="{{ asset('storage/' . $rb->image) }}" class="w-100 h-100" style="object-fit: cover;" alt="Image">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?q=80&w=2070&auto=format&fit=crop" class="w-100 h-100" style="object-fit: cover;" alt="Placeholder">
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1 text-truncate" style="max-width: 200px;"><a href="{{ route('blogs.show', $rb->slug) }}" class="text-dark text-decoration-none hover-primary">{{ $rb->title }}</a></h6>
                                        <span class="small text-secondary-light fs-8">{{ $rb->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Trigger reply form
            $('.btn-trigger-reply').on('click', function(e) {
                e.preventDefault();
                let id = $(this).data('id');
                $(`#replyForm-${id}`).slideDown();
            });

            // Cancel reply
            $('.btn-cancel-reply').on('click', function() {
                let id = $(this).data('id');
                $(`#replyForm-${id}`).slideUp();
            });
        });
    </script>
@endsection
