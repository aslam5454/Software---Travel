@extends('layouts.app')

@section('title', $hotel->name)

@section('styles')
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .hotel-gallery {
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
        .amenity-badge {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 0.9em;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .room-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            background: white;
            transition: var(--transition-smooth);
        }
        .room-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
    </style>
@endsection

@section('content')

    <!-- Hotel Image Gallery Slider -->
    <div class="container mt-4">
        <div class="swiper hotel-gallery">
            <div class="swiper-wrapper">
                @if($hotel->gallery && count($hotel->gallery) > 0)
                    @foreach($hotel->gallery as $img)
                        <div class="swiper-slide gallery-slide">
                            <img src="{{ image_url($img) }}" alt="{{ $hotel->name }}">
                        </div>
                    @endforeach
                @else
                    <div class="swiper-slide gallery-slide">
                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop" alt="Placeholder">
                    </div>
                @endif
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next text-white"></div>
            <div class="swiper-button-prev text-white"></div>
        </div>
    </div>

    <!-- Hotel Details -->
    <div class="container mt-5">
        <div class="row g-4">
            <!-- Left Details Column -->
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="text-warning">
                        @for($i=0; $i<$hotel->star_rating; $i++)
                            <i class="fa-solid fa-star"></i>
                        @endfor
                    </div>
                    <div class="d-flex align-items-center gap-1 text-secondary small">
                        <i class="fa-solid fa-star text-warning"></i>
                        <span class="fw-bold">{{ number_format($hotel->average_rating, 1) }}</span>
                        <span>({{ $hotel->reviews->count() }} reviews)</span>
                    </div>
                </div>
                
                <h1 class="fw-bold mb-3">{{ $hotel->name }}</h1>
                
                <div class="d-flex align-items-center gap-2 mb-4 text-secondary">
                    <i class="fa-solid fa-location-dot text-primary"></i>
                    <span>{{ $hotel->address }}, <a href="{{ route('destinations.show', $hotel->destination->slug) }}" class="fw-semibold text-primary">{{ $hotel->destination->name }}</a></span>
                </div>

                <!-- Description -->
                <div class="glass-card p-4 bg-white mb-4">
                    <h5 class="fw-bold mb-3">Hotel Profile</h5>
                    <p class="text-secondary" style="line-height: 1.8;">{!! nl2br(e($hotel->description)) !!}</p>
                </div>

                <!-- Amenities -->
                @if($hotel->amenities && count($hotel->amenities) > 0)
                    <div class="glass-card p-4 bg-white mb-4">
                        <h5 class="fw-bold mb-3">Hotel Amenities</h5>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($hotel->amenities as $amenity)
                                <div class="amenity-badge">
                                    <i class="fa-solid fa-circle-check text-primary"></i>{{ $amenity }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Room Availability / Room Selection -->
                <div class="mb-5">
                    <h3 class="fw-bold mb-4" id="rooms-section">Available Room Types</h3>
                    
                    <div class="row g-4" id="roomsListContainer">
                        @foreach($hotel->rooms as $room)
                            <div class="col-12">
                                <div class="room-card p-3">
                                    <div class="row align-items-center g-3">
                                        <div class="col-md-3">
                                            <div class="rounded-3 overflow-hidden" style="height: 120px;">
                                                @if($room->images && count($room->images) > 0)
                                                    <img src="{{ image_url($room->images[0]) }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $room->name }}">
                                                @else
                                                    <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=2074&auto=format&fit=crop" class="w-100 h-100" style="object-fit: cover;" alt="Placeholder">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <span class="badge bg-light text-primary border text-uppercase mb-1 small">{{ $room->type }}</span>
                                            <h5 class="fw-bold mb-2">{{ $room->name }}</h5>
                                            <div class="small text-secondary mb-2"><i class="fa-solid fa-users me-1 text-primary"></i>Capacity: Up to {{ $room->capacity }} guests</div>
                                            <div class="d-flex flex-wrap gap-1">
                                                @if($room->amenities)
                                                    @foreach($room->amenities as $ra)
                                                        <span class="badge bg-light text-secondary border small">{{ $ra }}</span>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-md-end">
                                            <span class="text-secondary small">Price per night</span>
                                            <h3 class="fw-bold text-primary mb-3">₹{{ number_format($room->price_per_night) }}</h3>
                                            
                                            <form action="{{ route('bookings.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="bookable_type" value="room">
                                                <input type="hidden" name="bookable_id" value="{{ $room->id }}">
                                                <input type="hidden" name="guests" value="1">
                                                
                                                <!-- Date values loaded from availability check -->
                                                <input type="hidden" name="check_in" class="bookingCheckIn" value="{{ session('check_in') }}">
                                                <input type="hidden" name="check_out" class="bookingCheckOut" value="{{ session('check_out') }}">
                                                
                                                @if($room->is_available)
                                                    <button type="submit" class="btn btn-premium btn-book-room">Book Room</button>
                                                @else
                                                    <button class="btn btn-secondary" disabled>Fully Booked</button>
                                                @endif
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Reviews and Rating Section -->
                <div class="glass-card p-4 bg-white mb-4">
                    <h3 class="fw-bold mb-4"><i class="fa-solid fa-comments text-primary me-2"></i>Reviews</h3>
                    
                    @auth
                        <form action="{{ route('reviews.store') }}" method="POST" class="mb-4 p-3 bg-light rounded-4">
                            @csrf
                            <input type="hidden" name="reviewable_type" value="hotel">
                            <input type="hidden" name="reviewable_id" value="{{ $hotel->id }}">
                            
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
                        @if($hotel->reviews->count() > 0)
                            @foreach($hotel->reviews as $rev)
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

            <!-- Right Widget Panels (Availability Checker Sidebar) -->
            <div class="col-lg-4">
                <div class="glass-card p-4 bg-white sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-calendar-days text-primary me-2"></i>Availability Checker</h5>
                    
                    <form id="availabilityForm" action="{{ route('hotels.availability', $hotel->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Check-In Date</label>
                            <input type="date" name="check_in" id="checkInInput" class="form-control p-3 bg-light border-0" required value="{{ session('check_in') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Check-Out Date</label>
                            <input type="date" name="check_out" id="checkOutInput" class="form-control p-3 bg-light border-0" required value="{{ session('check_out') }}">
                        </div>
                        <button type="submit" class="btn btn-premium w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-magnifying-glass"></i>Check Rooms
                        </button>
                    </form>

                    <div id="availabilityAlert" class="mt-3 alert border-0" style="display: none; border-radius: 12px;"></div>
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
            const swiper = new Swiper('.hotel-gallery', {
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

            // Handle Availability AJAX Form Submission
            $('#availabilityForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');
                let data = form.serialize();

                let checkInVal = $('#checkInInput').val();
                let checkOutVal = $('#checkOutInput').val();

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: data,
                    success: function(response) {
                        // Store check in / check out in form hidden values
                        $('.bookingCheckIn').val(checkInVal);
                        $('.bookingCheckOut').val(checkOutVal);

                        let alertBox = $('#availabilityAlert');
                        alertBox.removeClass('alert-danger').addClass('alert-success').html(`<i class="fa-solid fa-circle-check me-2"></i>Found ${response.rooms.length} rooms available for the selected dates! Scroll down to see options.`).fadeIn();
                        
                        // Optional: Highlight rooms list or filter rooms list
                        // In a real application, you can hide unavailable rooms
                        // Since we return all available rooms, we can update roomsListContainer
                        updateRoomsGrid(response.rooms, checkInVal, checkOutVal);
                    },
                    error: function(err) {
                        let alertBox = $('#availabilityAlert');
                        alertBox.removeClass('alert-success').addClass('alert-danger').html('<i class="fa-solid fa-circle-exclamation me-2"></i>Invalid dates. Check-in must be today/future, and check-out must be after check-in.').fadeIn();
                    }
                });
            });

            function updateRoomsGrid(rooms, checkIn, checkOut) {
                let container = $('#roomsListContainer');
                container.empty();

                if (rooms.length === 0) {
                    container.append('<div class="col-12 text-center py-4 text-secondary"><i class="fa-regular fa-face-frown display-6 mb-2"></i><p>No rooms available for the selected dates. Please try other dates.</p></div>');
                    return;
                }

                rooms.forEach(room => {
                    let imagePath = room.images && room.images.length > 0 
                        ? (room.images[0].startsWith('http') ? room.images[0] : `{{ asset('storage') }}/${room.images[0]}`) 
                        : 'https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=2074&auto=format&fit=crop';
                    
                    let amenitiesBadges = '';
                    if (room.amenities) {
                        room.amenities.forEach(a => {
                            amenitiesBadges += `<span class="badge bg-light text-secondary border small me-1">${a}</span>`;
                        });
                    }

                    let buttonHtml = room.is_available 
                        ? `<button type="submit" class="btn btn-premium btn-book-room">Book Room</button>`
                        : `<button class="btn btn-secondary" disabled>Fully Booked</button>`;

                    let card = `
                        <div class="col-12">
                            <div class="room-card p-3">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-3">
                                        <div class="rounded-3 overflow-hidden" style="height: 120px;">
                                            <img src="${imagePath}" class="w-100 h-100" style="object-fit: cover;" alt="${room.name}">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <span class="badge bg-light text-primary border text-uppercase mb-1 small">${room.type}</span>
                                        <h5 class="fw-bold mb-2">${room.name}</h5>
                                        <div class="small text-secondary mb-2"><i class="fa-solid fa-users me-1 text-primary"></i>Capacity: Up to ${room.capacity} guests</div>
                                        <div class="d-flex flex-wrap gap-1">${amenitiesBadges}</div>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <span class="text-secondary small">Price per night</span>
                                        <h3 class="fw-bold text-primary mb-3">₹${room.price_per_night}</h3>
                                        
                                        <form action="{{ route('bookings.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="bookable_type" value="room">
                                            <input type="hidden" name="bookable_id" value="${room.id}">
                                            <input type="hidden" name="guests" value="1">
                                            <input type="hidden" name="check_in" value="${checkIn}">
                                            <input type="hidden" name="check_out" value="${checkOut}">
                                            ${buttonHtml}
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    container.append(card);
                });
            }

            // Book Room Client Validation
            $(document).on('click', '.btn-book-room', function(e) {
                let form = $(this).closest('form');
                let checkIn = form.find('input[name="check_in"]').val();
                let checkOut = form.find('input[name="check_out"]').val();

                if (!checkIn || !checkOut) {
                    e.preventDefault();
                    let alertBox = $('#availabilityAlert');
                    alertBox.removeClass('alert-success').addClass('alert-danger').html('<i class="fa-solid fa-circle-exclamation me-2"></i>Please select check-in and check-out dates using the Availability Checker first.').fadeIn();
                    $('html, body').animate({
                        scrollTop: $("#availabilityForm").offset().top - 120
                    }, 500);
                }
            });
        });
    </script>
@endsection
