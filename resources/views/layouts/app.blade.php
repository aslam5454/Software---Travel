<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TravelSphere') - Discover Your Next Adventure</title>
    
    <!-- Meta tags for SEO -->
    <meta name="description" content="@yield('meta_description', 'Discover and book your dream destinations, luxury hotels, and custom travel packages with TravelSphere.')">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <!-- Custom style.css -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    
    @yield('styles')
</head>
<body>

    <!-- Premium Navbar -->
    <nav class="navbar navbar-expand-lg glass-nav sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-gradient-premium" href="{{ route('home') }}">
                <i class="fa-solid fa-earth-americas me-2"></i>TravelSphere
            </a>
            <button class="navbar-brand d-lg-none border-0 bg-transparent ms-auto me-2 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSearchCollapse" aria-expanded="false" aria-controls="mobileSearchCollapse">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars fs-4"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-2">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('home') ? 'active text-primary' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('destinations.*') ? 'active text-primary' : '' }}" href="{{ route('destinations.index') }}">Destinations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('hotels.*') ? 'active text-primary' : '' }}" href="{{ route('hotels.index') }}">Hotels</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('packages.*') ? 'active text-primary' : '' }}" href="{{ route('packages.index') }}">Packages</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('blogs.*') ? 'active text-primary' : '' }}" href="{{ route('blogs.index') }}">Blogs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('contact') ? 'active text-primary' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-premium-outline dropdown-toggle d-flex align-items-center gap-2" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="rounded-circle" style="width: 25px; height: 25px; object-fit: cover;" alt="Avatar">
                                @else
                                    <i class="fa-solid fa-circle-user fs-5"></i>
                                @endif
                                {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2" aria-labelledby="userMenu" style="border-radius: 12px; min-width: 200px;">
                                @if(auth()->user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item py-2 fw-semibold" href="{{ route('admin.dashboard') }}">
                                            <i class="fa-solid fa-gauge me-2 text-primary"></i>Admin Panel
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <a class="dropdown-item py-2 fw-semibold" href="{{ route('bookings.index') }}">
                                        <i class="fa-solid fa-suitcase me-2 text-primary"></i>My Bookings
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 fw-semibold" href="{{ route('trip-planner.index') }}">
                                        <i class="fa-solid fa-map-location-dot me-2 text-primary"></i>Trip Planner
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 fw-semibold" href="{{ route('wishlist.index') }}">
                                        <i class="fa-solid fa-heart me-2 text-primary"></i>My Wishlist
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 fw-semibold" href="{{ route('notifications.index') }}">
                                        <i class="fa-solid fa-bell me-2 text-primary"></i>Notifications
                                        @php $unreadCount = auth()->user()->notifications()->whereNull('read_at')->count(); @endphp
                                        @if($unreadCount > 0)
                                            <span class="badge bg-danger rounded-circle ms-1">{{ $unreadCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 fw-semibold" href="{{ route('payments.history') }}">
                                        <i class="fa-solid fa-credit-card me-2 text-primary"></i>Payment History
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 fw-semibold" href="{{ route('profile.edit') }}">
                                        <i class="fa-solid fa-user-gear me-2 text-primary"></i>Edit Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 fw-semibold text-danger">
                                            <i class="fa-solid fa-right-from-bracket me-2"></i>Log Out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-premium-outline">Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-premium">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Content yields here -->
    <main>
        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 12px; background: rgba(209, 231, 221, 0.95); backdrop-filter: blur(8px);">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 12px; background: rgba(248, 215, 218, 0.95); backdrop-filter: blur(8px);">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="premium-footer mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <a class="fw-bold fs-3 text-white mb-3 d-inline-block text-decoration-none" href="{{ route('home') }}">
                        <i class="fa-solid fa-earth-americas me-2 text-primary-light"></i>TravelSphere
                    </a>
                    <p class="mt-2 text-secondary-light">
                        Exploring the world has never been easier. Design your custom itinerary, book luxury hotels, and embark on perfect guided tour packages with ease.
                    </p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('destinations.index') }}">Destinations</a></li>
                        <li><a href="{{ route('hotels.index') }}">Hotels</a></li>
                        <li><a href="{{ route('packages.index') }}">Packages</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Resources</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="{{ route('blogs.index') }}">Blogs</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5>Newsletter</h5>
                    <p>Subscribe to our newsletter to receive the latest travel guides, tips, and promotional offers.</p>
                    <form id="newsletterForm" action="{{ route('newsletter.subscribe') }}" method="POST">
                        @csrf
                        <div class="input-group mb-3">
                            <input type="email" name="email" class="form-control border-0" placeholder="Enter your email" required style="border-radius: 12px 0 0 12px; padding: 12px 20px;">
                            <button class="btn btn-premium" type="submit" style="border-radius: 0 12px 12px 0;">Subscribe</button>
                        </div>
                    </form>
                    <div id="newsletterResponse" class="small mt-2" style="display: none;"></div>
                </div>
            </div>
            <hr class="my-5 bg-secondary-light">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; {{ date('Y') }} TravelSphere. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <p class="mb-0">Designed with <i class="fa-solid fa-heart text-danger"></i> for unforgettable travel experiences.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- AJAX Newsletter Submission & Global JS -->
    <script>
        $(document).ready(function() {
            $('#newsletterForm').on('submit', function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');
                let data = form.serialize();

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: data,
                    success: function(response) {
                        $('#newsletterResponse').removeClass('text-danger').addClass('text-success').html(response.message).fadeIn();
                        form.trigger('reset');
                    },
                    error: function(err) {
                        $('#newsletterResponse').removeClass('text-success').addClass('text-danger').html('Please enter a valid email address.').fadeIn();
                    }
                });
            });

            // AJAX Toggle Wishlist
            $(document).on('click', '.btn-wishlist-toggle', function(e) {
                e.preventDefault();
                let button = $(this);
                let id = button.data('id');
                let type = button.data('type');
                let token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    type: 'POST',
                    url: '{{ route("wishlist.toggle") }}',
                    data: {
                        _token: token,
                        wishlistable_id: id,
                        wishlistable_type: type
                    },
                    success: function(response) {
                        if (response.added) {
                            button.find('i').removeClass('fa-regular').addClass('fa-solid');
                        } else {
                            button.find('i').removeClass('fa-solid').addClass('fa-regular');
                        }
                        // Create brief toast or alert if needed
                    },
                    error: function(err) {
                        if (err.status === 401) {
                            window.location.href = '{{ route("login") }}';
                        }
                    }
                });
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>
