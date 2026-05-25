@extends('layouts.app')

@section('title', $destination->name)

@section('styles')
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .destination-gallery {
            width: 100%;
            height: 50vh;
            min-height: 350px;
            border-radius: 24px;
            overflow: hidden;
        }
        .gallery-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .weather-card {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: white;
            border: 0;
            border-radius: 16px;
        }
        .map-container {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.1);
        }
    </style>
@endsection

@section('content')

    <!-- Hero Gallery Slider -->
    <div class="container mt-4">
        <div class="swiper destination-gallery">
            <div class="swiper-wrapper">
                @if($destination->image)
                    <div class="swiper-slide gallery-slide">
                        <img src="{{ image_url($destination->image) }}" alt="{{ $destination->name }}">
                    </div>
                @endif
                @if($destination->gallery && count($destination->gallery) > 0)
                    @foreach($destination->gallery as $img)
                        <div class="swiper-slide gallery-slide">
                            <img src="{{ image_url($img) }}" alt="{{ $destination->name }}">
                        </div>
                    @endforeach
                @else
                    <div class="swiper-slide gallery-slide">
                        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=2021&auto=format&fit=crop" alt="Placeholder">
                    </div>
                @endif
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next text-white"></div>
            <div class="swiper-button-prev text-white"></div>
        </div>
    </div>

    <!-- Main Content Details -->
    <div class="container mt-5">
        <div class="row g-4">
            <!-- Left Info Panel -->
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="badge bg-primary px-3 py-2 text-white">{{ $destination->category ? $destination->category->name : 'Destination' }}</span>
                    <div class="d-flex align-items-center gap-1">
                        <i class="fa-solid fa-star text-warning"></i>
                        <span class="fw-bold">{{ number_format($destination->average_rating, 1) }}</span>
                        <span class="text-secondary">({{ $destination->reviews->count() }} reviews)</span>
                    </div>
                </div>
                
                <h1 class="display-4 fw-bold mb-4">{{ $destination->name }}</h1>
                
                <div class="d-flex align-items-center gap-2 mb-4">
                    <i class="fa-solid fa-location-dot text-primary fs-5"></i>
                    <span class="fs-5 fw-semibold text-secondary">{{ $destination->city }}, {{ $destination->country }}</span>
                </div>

                <div class="glass-card p-4 mb-4 bg-white">
                    <h4 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-primary me-2"></i>About Destination</h4>
                    <p class="text-secondary" style="line-height: 1.8;">{!! nl2br(e($destination->description)) !!}</p>
                </div>

                <!-- Travel Tips -->
                @if($destination->tips)
                    <div class="glass-card p-4 mb-4" style="background-color: #fafaf9;">
                        <h4 class="fw-bold mb-3 text-warning"><i class="fa-solid fa-lightbulb me-2"></i>Local Travel Tips</h4>
                        <p class="text-secondary mb-0" style="line-height: 1.8;">{!! nl2br(e($destination->tips)) !!}</p>
                    </div>
                @endif

                <!-- Related Hotels -->
                @if($destination->hotels->count() > 0)
                    <div class="mb-5">
                        <h3 class="fw-bold mb-4"><i class="fa-solid fa-hotel text-primary me-2"></i>Where to Stay</h3>
                        <div class="row g-4">
                            @foreach($destination->hotels->take(3) as $hotel)
                                <div class="col-md-6">
                                    <div class="glass-card h-100 bg-white">
                                        <div class="p-3">
                                            <h5 class="fw-bold">{{ $hotel->name }}</h5>
                                            <div class="text-warning small mb-2">
                                                @for($i=0; $i<$hotel->star_rating; $i++)
                                                    <i class="fa-solid fa-star"></i>
                                                @endfor
                                            </div>
                                            <p class="text-secondary small line-clamp">{{ Str::limit($hotel->description, 100) }}</p>
                                            <div class="d-flex align-items-center justify-content-between mt-3">
                                                <span class="fw-bold text-primary">₹{{ number_format($hotel->min_price) }}/night</span>
                                                <a href="{{ route('hotels.show', $hotel->slug) }}" class="btn btn-premium py-1 px-3 fs-7">View Rooms</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Related Packages -->
                @if($destination->packages->count() > 0)
                    <div class="mb-5">
                        <h3 class="fw-bold mb-4"><i class="fa-solid fa-route text-primary me-2"></i>Tour Packages</h3>
                        <div class="row g-4">
                            @foreach($destination->packages->take(3) as $pkg)
                                <div class="col-md-6">
                                    <div class="glass-card h-100 bg-white">
                                        <div class="p-3">
                                            <span class="badge bg-light text-primary mb-2 border">{{ $pkg->duration_days }} Days</span>
                                            <h5 class="fw-bold">{{ $pkg->name }}</h5>
                                            <p class="text-secondary small">{{ Str::limit($pkg->description, 100) }}</p>
                                            <div class="d-flex align-items-center justify-content-between mt-3">
                                                <span class="fw-bold text-primary">₹{{ number_format($pkg->price) }}</span>
                                                <a href="{{ route('packages.show', $pkg->slug) }}" class="btn btn-premium py-1 px-3 fs-7">Book Now</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Reviews and Rating Section -->
                <div class="glass-card p-4 bg-white mb-4">
                    <h3 class="fw-bold mb-4"><i class="fa-solid fa-comments text-primary me-2"></i>Traveler Reviews</h3>
                    
                    @auth
                        <form action="{{ route('reviews.store') }}" method="POST" class="mb-4 p-3 bg-light rounded-4">
                            @csrf
                            <input type="hidden" name="reviewable_type" value="destination">
                            <input type="hidden" name="reviewable_id" value="{{ $destination->id }}">
                            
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
                        @if($destination->reviews->count() > 0)
                            @foreach($destination->reviews as $rev)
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

            <!-- Right Widget Panels -->
            <div class="col-lg-4">
                <!-- Weather Widget -->
                <div class="card weather-card p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-cloud-sun me-2"></i>Live Weather Updates</h5>
                    <div id="weatherLoading" class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-white" role="status"></div>
                        <span class="ms-2">Fetching live conditions...</span>
                    </div>
                    <div id="weatherContent" style="display: none;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h2 class="display-5 fw-bold mb-0" id="weatherTemp">--°C</h2>
                                <p class="mb-0" id="weatherDesc">--</p>
                            </div>
                            <img id="weatherIcon" src="" alt="Weather" style="width: 70px;">
                        </div>
                        <hr class="my-3 rgba-white-border">
                        <div class="row text-center text-white-50">
                            <div class="col-6">
                                <small>Humidity</small>
                                <div class="fw-bold text-white" id="weatherHumidity">--%</div>
                            </div>
                            <div class="col-6">
                                <small>Wind Speed</small>
                                <div class="fw-bold text-white" id="weatherWind">-- m/s</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Google Maps Widget -->
                @if($destination->lat && $destination->lng)
                    <div class="glass-card p-4 bg-white mb-4">
                        <h5 class="fw-bold mb-3"><i class="fa-solid fa-map-location-dot text-primary me-2"></i>Location Map</h5>
                        <div class="map-container" style="height: 250px;">
                            <iframe 
                                width="100%" 
                                height="100%" 
                                frameborder="0" 
                                style="border:0" 
                                src="https://maps.google.com/maps?q={{ $destination->lat }},{{ $destination->lng }}&hl=en&z=10&output=embed" 
                                allowfullscreen>
                            </iframe>
                        </div>
                        <div class="small text-secondary mt-2 text-center">
                            Coordinates: {{ $destination->lat }}, {{ $destination->lng }}
                        </div>
                    </div>
                @endif

                <!-- Estimate Box -->
                <div class="glass-card p-4 mb-4" style="background-color: var(--primary); color: white;">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-wallet me-2"></i>Trip Cost Indicator</h5>
                    <p class="text-white-50 small">This budget is an average estimate per traveler for standard stays, local dining, and selected tours.</p>
                    <div class="display-6 fw-bold mb-2">₹{{ number_format($destination->budget_min) }} - ₹{{ number_format($destination->budget_max) }}</div>
                    <span class="text-white-50 small">Average cost range</span>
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
            // Gallery Slider
            const swiper = new Swiper('.destination-gallery', {
                loop: true,
                autoplay: {
                    delay: 4000,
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
                
                // Highlight stars
                $('.star-item').each(function(index) {
                    if (index < rating) {
                        $(this).removeClass('fa-regular').addClass('fa-solid');
                    } else {
                        $(this).removeClass('fa-solid').addClass('fa-regular');
                    }
                });
            });

            // Fetch Weather API AJAX
            const lat = "{{ $destination->lat }}";
            const lng = "{{ $destination->lng }}";
            const apiKey = "{{ $weatherApiKey }}";

            if (lat && lng && apiKey && apiKey !== 'your_openweathermap_api_key') {
                $.ajax({
                    type: 'GET',
                    url: `https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lng}&appid=${apiKey}&units=metric`,
                    dataType: 'json',
                    success: function(data) {
                        $('#weatherLoading').hide();
                        $('#weatherTemp').text(Math.round(data.main.temp) + '°C');
                        $('#weatherDesc').text(data.weather[0].description);
                        $('#weatherHumidity').text(data.main.humidity + '%');
                        $('#weatherWind').text(data.wind.speed + ' m/s');
                        $('#weatherIcon').attr('src', `https://openweathermap.org/img/wn/${data.weather[0].icon}@2x.png`);
                        $('#weatherContent').show();
                    },
                    error: function(err) {
                        // Mock fallback on fail or no key
                        loadMockWeather();
                    }
                });
            } else {
                loadMockWeather();
            }

            function loadMockWeather() {
                $('#weatherLoading').hide();
                $('#weatherTemp').text('24°C');
                $('#weatherDesc').text('Sunny Clear Sky');
                $('#weatherHumidity').text('65%');
                $('#weatherWind').text('3.2 m/s');
                $('#weatherIcon').attr('src', `https://openweathermap.org/img/wn/01d@2x.png`);
                $('#weatherContent').show();
            }
        });
    </script>
@endsection
