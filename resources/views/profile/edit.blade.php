@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')

    <div class="container mt-5">
        <div class="row g-4">
            <!-- Left Profile Overview Card -->
            <div class="col-lg-4">
                <div class="glass-card p-4 bg-white text-center shadow-sm" style="border-radius: 20px;">
                    <h5 class="fw-bold mb-4">My Account Profile</h5>
                    
                    <div class="position-relative d-inline-block mb-3">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="rounded-circle border border-4 border-white shadow" style="width: 130px; height: 130px; object-fit: cover;" alt="Avatar">
                        @else
                            <div class="bg-light rounded-circle border border-4 border-white d-flex align-items-center justify-content-center mx-auto shadow" style="width: 130px; height: 130px;">
                                <i class="fa-solid fa-circle-user text-secondary" style="font-size: 5rem;"></i>
                            </div>
                        @endif
                    </div>

                    <h4 class="fw-bold text-dark mb-1">{{ auth()->user()->name }}</h4>
                    <p class="text-secondary small mb-3">{{ auth()->user()->email }}</p>
                    <span class="badge bg-primary-light text-white px-3 py-2 rounded-pill text-capitalize mb-4" style="background-color: var(--primary);">
                        {{ auth()->user()->role === 'admin' ? 'Administrator' : 'Traveler Member' }}
                    </span>

                    <hr class="my-4 text-secondary-light">
                    
                    <!-- Quick Stats or Info -->
                    <div class="row text-center g-2 small">
                        <div class="col-6 border-end">
                            <span class="text-secondary d-block">Member Since</span>
                            <span class="fw-bold text-dark">{{ auth()->user()->created_at->format('M Y') }}</span>
                        </div>
                        <div class="col-6">
                            <span class="text-secondary d-block">My Bookings</span>
                            <span class="fw-bold text-dark">{{ auth()->user()->bookings()->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Forms Pane -->
            <div class="col-lg-8">
                <!-- Status Alerts -->
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px; background: rgba(209, 231, 221, 0.95); backdrop-filter: blur(8px);">
                        <i class="fa-solid fa-circle-check me-2"></i>Profile details updated successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px; background: rgba(209, 231, 221, 0.95); backdrop-filter: blur(8px);">
                        <i class="fa-solid fa-circle-check me-2"></i>Password updated successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Profile Information Card -->
                <div class="glass-card p-4 bg-white shadow-sm mb-4" style="border-radius: 20px;">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-user-pen text-primary me-2"></i>Profile Information</h5>
                    <p class="text-secondary small mb-4">Update your account's profile information, avatar image, phone number, and address.</p>
                    
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}" required autocomplete="email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Phone Number</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', auth()->user()->phone) }}" placeholder="+1-555-0100">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Profile Picture (Avatar)</label>
                                <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror">
                                <small class="text-secondary" style="font-size: 0.8em;">Supports JPEG, PNG, JPG, GIF, WEBP up to 2MB.</small>
                                @error('avatar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold">Street Address</label>
                                <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" placeholder="123 Ocean Drive, Apartment 4B...">{{ old('address', auth()->user()->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-premium py-2 px-4">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Update Password Card -->
                <div class="glass-card p-4 bg-white shadow-sm mb-4" style="border-radius: 20px;">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-key text-primary me-2"></i>Update Password</h5>
                    <p class="text-secondary small mb-4">Ensure your account is using a long, random password to stay secure.</p>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Current Password</label>
                                <input type="password" name="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required autocomplete="current-password">
                                @error('current_password', 'updatePassword')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">New Password</label>
                                <input type="password" name="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" required autocomplete="new-password">
                                @error('password', 'updatePassword')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" required autocomplete="new-password">
                                @error('password_confirmation', 'updatePassword')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-premium py-2 px-4">Change Password</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Delete Account Card -->
                <div class="glass-card p-4 bg-white shadow-sm border border-danger-subtle" style="border-radius: 20px;">
                    <h5 class="fw-bold text-danger mb-3"><i class="fa-solid fa-triangle-exclamation me-2"></i>Danger Zone</h5>
                    <p class="text-secondary small mb-4">Once your account is deleted, all of its resources and booking data will be permanently deleted. Please download any invoice data before proceeding.</p>

                    <button class="btn btn-danger py-2 px-4" data-bs-toggle="modal" data-bs-target="#deleteProfileModal">
                        Delete Account
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Account Delete Modal -->
    <div class="modal fade" id="deleteProfileModal" tabindex="-1" aria-labelledby="deleteProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark" id="deleteProfileModalLabel">Are you sure you want to delete your account?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('profile.destroy') }}" class="p-3">
                    @csrf
                    @method('DELETE')
                    
                    <div class="modal-body py-3">
                        <p class="text-secondary small">Once your account is deleted, all of its booking history and travel plans will be permanently lost. Please enter your password to confirm deletion.</p>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Enter Password</label>
                            <input type="password" name="password" class="form-control p-3 bg-light border-0" placeholder="Password" required style="border-radius: 12px;">
                            @error('password', 'userDeletion')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light border py-2 px-4" data-bs-dismiss="modal" style="border-radius: 10px;">Cancel</button>
                        <button type="submit" class="btn btn-danger py-2 px-4" style="border-radius: 10px;">Permanently Delete Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <!-- Automatically open delete modal if validation failed during delete user -->
    @if ($errors->userDeletion->isNotEmpty())
        <script>
            $(document).ready(function() {
                var myModal = new bootstrap.Modal(document.getElementById('deleteProfileModal'));
                myModal.show();
            });
        </script>
    @endif
@endsection
