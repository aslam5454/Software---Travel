@extends('layouts.app')

@section('title', $package->name)

@section('styles')
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .package-gallery {
            width: 100%;
            height: 45vh;
            min-height: 300px;
            border-radius: 20px;
            overflow: hidden;
        }
        .gallery-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .inclusion-badge {
            background-color: rgba(16, 185, 129, 0.1);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.2);
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 0.9em;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')

    <!-- Package Image Gallery Slider -->
    <div class="container mt-4">
        <div class="swiper package-gallery">
            <div class="swiper-wrapper">
                @if($package->gallery && count($package->gallery) > 0)
                    @foreach($package->gallery as $img)
                        <div class="swiper-slide gallery-slide">
                            <img src="{{ image_url($img) }}" alt="{{ $package->name }}">
                        </div>
                    @endforeach
                @else
                    <div class="swiper-slide gallery-slide">
                        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=2070&auto=format&fit=crop" alt="Placeholder">
                    </div>
                @endif
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next text-white"></div>
            <div class="swiper-button-prev text-white"></div>
        </div>
    </div>

    <!-- Package Details -->
    <div class="container mt-5">
        <div class="row g-4">
            <!-- Left Column: Details & Schedule -->
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <span class="badge bg-primary px-3 py-2 text-white">{{ $package->duration_days }} Days / {{ $package->duration_days - 1 }} Nights</span>
                    <div class="d-flex align-items-center gap-1 text-secondary small">
                        <i class="fa-solid fa-star text-warning"></i>
                        <span class="fw-bold">{{ number_format($package->average_rating, 1) }}</span>
                        <span>({{ $package->reviews->count() }} reviews)</span>
                    </div>
                </div>
                
                <h1 class="fw-bold mb-3">{{ $package->name }}</h1>
                
                <div class="d-flex align-items-center gap-2 mb-4 text-secondary">
                    <i class="fa-solid fa-location-dot text-primary"></i>
                    <span>Destination: <a href="{{ route('destinations.show', $package->destination->slug) }}" class="fw-semibold text-primary">{{ $package->destination->name }}</a></span>
                </div>

                <!-- Description -->
                <div class="glass-card p-4 bg-white mb-4">
                    <h5 class="fw-bold mb-3">Overview</h5>
                    <p class="text-secondary" style="line-height: 1.8;">{!! nl2br(e($package->description)) !!}</p>
                </div>

                <!-- Inclusions -->
                @if($package->included_services && count($package->included_services) > 0)
                    <div class="glass-card p-4 bg-white mb-4">
                        <h5 class="fw-bold mb-3"><i class="fa-solid fa-square-check text-success me-2"></i>What's Included</h5>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($package->included_services as $service)
                                <div class="inclusion-badge">
                                    <i class="fa-solid fa-circle-check"></i>{{ $service }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Day-by-Day Itinerary -->
                @if($package->itinerary && count($package->itinerary) > 0)
                    <div class="glass-card p-4 bg-white mb-4">
                        <h5 class="fw-bold mb-4"><i class="fa-solid fa-route text-primary me-2"></i>Day-by-Day Itinerary Schedule</h5>
                        <div class="itinerary-timeline">
                            @foreach($package->itinerary as $day)
                                <div class="itinerary-day-node">
                                    <div class="fw-bold text-primary mb-1">Day {{ $day['day'] ?? $loop->iteration }} — {{ $day['title'] ?? '' }}</div>
                                    <p class="text-secondary small mb-0">{{ $day['description'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Reviews and Rating Section -->
                <div class="glass-card p-4 bg-white mb-4">
                    <h3 class="fw-bold mb-4"><i class="fa-solid fa-comments text-primary me-2"></i>Reviews</h3>
                    
                    @auth
                        <form action="{{ route('reviews.store') }}" method="POST" class="mb-4 p-3 bg-light rounded-4">
                            @csrf
                            <input type="hidden" name="reviewable_type" value="package">
                            <input type="hidden" name="reviewable_id" value="{{ $package->id }}">
                            
                            <h5 class="fw-bold mb-3">Add your review</h5>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Star Rating</label>
                                <div class="text-warning d-flex gap-2 fs-4" id="starSelector">
                                    <i class="fa-regular fa-star cursor-pointer star-item" data-value="1"></i>
                                    <i class="fa-regular fa-star cursor-pointer star-item" data-value="2"></i>
                                    <i class="fa-regular fa-star cursor-pointer star-item" data-value="3"></i>
                                    <i class="fa-regular fa-star cursor-pointer star-item" data-value="4"></i>
                                    <i class="fa-regular fa-star cursor-pointer star-item" data-value="5"></i>
                                    <input type="hidden" name="rating" id="selectedRating" value="" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Your Comments</label>
                                <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-premium py-2 px-4">Submit Review</button>
                        </form>
                    @else
                        <div class="alert alert-light border text-center py-3 mb-4" style="border-radius: 12px;">
                            Please <a href="{{ route('login') }}" class="fw-bold">login</a> to write a review.
                        </div>
                    @endauth

                    <div class="review-list">
                        @if($package->reviews->count() > 0)
                            @foreach($package->reviews as $rev)
                                <div class="border-bottom py-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            @if($rev->user->avatar)
                                                <img src="{{ asset('storage/' . $rev->user->avatar) }}" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;" alt="Avatar">
                                            @else
                                                <i class="fa-solid fa-circle-user fs-4 text-secondary"></i>
                                            @endif
                                            <span class="fw-bold">{{ $rev->user->name }}</span>
                                        </div>
                                        <div class="text-warning small">
                                            @for($i=0; $i<$rev->rating; $i++)
                                                <i class="fa-solid fa-star"></i>
                                            @endfor
                                            @for($i=$rev->rating; $i<5; $i++)
                                                <i class="fa-regular fa-star"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-secondary small mb-0">{{ $rev->comment }}</p>
                                    <span class="small text-secondary-light fs-8">{{ $rev->created_at->diffForHumans() }}</span>
                                </div>
                            @endforeach
                        @else
                            <p class="text-secondary text-center py-3 mb-0">No reviews yet. Be the first to share your experience!</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Sidebar Booking Box -->
            <div class="col-lg-4">
                <div class="glass-card p-4 bg-white sticky-top" style="top: 100px;">
                    <span class="text-secondary small">Price per person</span>
                    <h2 class="display-5 fw-bold text-primary mb-4" id="basePrice" data-value="{{ $package->price }}">₹{{ number_format($package->price) }}</h2>
                    
                    <form action="{{ route('bookings.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="bookable_type" value="package">
                        <input type="hidden" name="bookable_id" value="{{ $package->id }}">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Select Travel Date</label>
                            <input type="date" name="check_in" class="form-control p-3 bg-light border-0" required min="{{ date('Y-m-d') }}">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Number of Guests</label>
                            <select name="guests" id="guestsSelect" class="form-select p-3 bg-light border-0" style="border-radius: 12px;">
                                <option value="1">1 Guest</option>
                                <option value="2">2 Guests</option>
                                <option value="3">3 Guests</option>
                                <option value="4">4 Guests</option>
                                <option value="5">5 Guests</option>
                            </select>
                        </div>
                        
                        <div class="mb-4 p-3 bg-light rounded-4">
                            <div class="d-flex justify-content-between small text-secondary mb-2">
                                <span>Subtotal</span>
                                <span id="summarySubtotal">₹{{ number_format($package->price) }}</span>
                            </div>
                            <div class="d-flex justify-content-between small text-secondary mb-2">
                                <span>Taxes & Fees</span>
                                <span>$0.00</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between fw-bold text-dark">
                                <span>Total Price</span>
                                <span id="summaryTotal">₹{{ number_format($package->price) }}</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-premium w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-credit-card"></i>Confirm & Pay
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Gallery
            const swiper = new Swiper('.package-gallery', {
                loop: true,
                autoplay: {
                    delay: 4500,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
            });

            // Review Star selector
            $('.star-item').on('click', function() {
                let rating = $(this).data('value');
                $('#selectedRating').val(rating);
                
                $('.star-item').each(function(index) {
                    if (index < rating) {
                        $(this).removeClass('fa-regular').addClass('fa-solid');
                    } else {
                        $(this).removeClass('fa-solid').addClass('fa-regular');
                    }
                });
            });

            // Recalculate price when guests change
            $('#guestsSelect').on('change', function() {
                let guests = parseInt($(this).val());
                let basePrice = parseFloat($('#basePrice').data('value'));
                let total = basePrice * guests;
                
                $('#summarySubtotal').text('₹' + total.toLocaleString());
                $('#summaryTotal').text('₹' + total.toLocaleString());
            });
        });
    </script>
@endsection
