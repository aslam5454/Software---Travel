@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

    <!-- Header Section -->
    <div class="bg-gradient-premium text-white py-5 mb-5 text-center">
        <div class="container py-4">
            <h1 class="display-4 fw-bold">Get In Touch</h1>
            <p class="fs-5 mb-0">Have questions? We would love to hear from you. Contact our travel experts today.</p>
        </div>
    </div>

    <!-- Contact details and Form -->
    <div class="container">
        <div class="row g-4">
            <!-- Contact Info -->
            <div class="col-lg-4">
                <div class="glass-card p-4 bg-white mb-4">
                    <h5 class="fw-bold mb-4">Contact Information</h5>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="btn btn-premium rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;"><i class="fa-solid fa-phone"></i></div>
                        <div>
                            <small class="text-secondary d-block">Phone Support</small>
                            <span class="fw-bold text-dark">+1 (555) 123-4567</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="btn btn-premium rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;"><i class="fa-solid fa-envelope"></i></div>
                        <div>
                            <small class="text-secondary d-block">Email Support</small>
                            <span class="fw-bold text-dark">support@travelsphere.com</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="btn btn-premium rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;"><i class="fa-solid fa-map-location-dot"></i></div>
                        <div>
                            <small class="text-secondary d-block">Headquarters</small>
                            <span class="fw-bold text-dark">123 Travel Blvd, San Francisco, CA</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="glass-card p-4 bg-white">
                    <h5 class="fw-bold mb-4">Send Us a Message</h5>
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control p-3 bg-light border-0" placeholder="John Doe" required style="border-radius: 12px;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control p-3 bg-light border-0" placeholder="john@example.com" required style="border-radius: 12px;">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Subject</label>
                                <input type="text" name="subject" class="form-control p-3 bg-light border-0" placeholder="How can we help you?" required style="border-radius: 12px;">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Message</label>
                                <textarea name="message" class="form-control p-3 bg-light border-0" rows="5" placeholder="Write your message here..." required style="border-radius: 12px;"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-premium py-3 px-5">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
