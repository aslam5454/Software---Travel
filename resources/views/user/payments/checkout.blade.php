@extends('layouts.app')

@section('title', 'Secure Checkout')

@section('styles')
    <style>
        .checkout-box {
            border-radius: 20px;
            background: white;
            border: 1px solid #e2e8f0;
            padding: 30px;
        }
        #card-element {
            padding: 16px 14px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            margin-bottom: 20px;
            transition: all 0.2s ease;
        }
        #card-element.StripeElement--focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.15);
        }
        #card-errors {
            color: #ef4444;
            font-size: 0.9em;
            margin-top: -10px;
            margin-bottom: 20px;
        }
        .spinner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.8);
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
        }
    </style>
@endsection

@section('content')

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 position-relative">
                <div class="checkout-box glass-card shadow-sm">
                    <!-- Loading Spinner -->
                    <div class="spinner-overlay" id="loadingSpinner" style="display: none;">
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-2" role="status" style="width: 3rem; height: 3rem;"></div>
                            <h5 class="fw-bold">Processing Secure Payment...</h5>
                            <p class="text-secondary small mb-0">Do not refresh this page.</p>
                        </div>
                    </div>

                    <div class="text-center mb-4">
                        <i class="fa-solid fa-shield-halved text-success display-4 mb-2"></i>
                        <h3 class="fw-bold">Secure Checkout</h3>
                        <p class="text-secondary small">Complete your payment details below to confirm booking.</p>
                    </div>

                    <!-- Booking Summary -->
                    <div class="p-3 bg-light rounded-4 mb-4 border">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary small">Booking Ref:</span>
                            <span class="fw-bold text-dark">{{ $booking->booking_ref }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary small">Booked Item:</span>
                            <span class="fw-semibold text-dark text-truncate" style="max-width: 250px;">{{ $booking->bookable->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary small">Travel Date:</span>
                            <span class="small fw-semibold">{{ $booking->check_in ? $booking->check_in->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark">Amount Due:</span>
                            <span class="display-6 fw-bold text-primary">₹{{ number_format($booking->total_price) }}</span>
                        </div>
                    </div>

                    <!-- Payment Form -->
                    <form id="paymentForm">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Cardholder Name</label>
                            <input type="text" id="cardholder-name" class="form-control p-3 bg-light border-0" placeholder="John Doe" required style="border-radius: 12px;" value="{{ auth()->user()->name }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Credit / Debit Card</label>
                            <div id="card-element">
                                <!-- Stripe Elements placeholder -->
                            </div>
                            <div id="card-errors" role="alert"></div>
                        </div>

                        <button id="submitBtn" type="submit" class="btn btn-premium w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-lock me-1"></i>Pay ₹{{ number_format($booking->total_price) }} Now
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <!-- Stripe JS SDK -->
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        $(document).ready(function() {
            const stripeKey = "{{ $stripeKey }}";
            const clientSecret = "{{ $clientSecret }}";
            const bookingId = "{{ $booking->id }}";
            const confirmUrl = "{{ route('payments.confirm') }}";
            const token = "{{ csrf_token() }}";

            // Initialize Stripe with Mock Fallback
            let stripe;
            let elements;
            let card;
            let stripeActive = false;

            try {
                if (stripeKey && !stripeKey.includes('your_stripe') && typeof Stripe !== 'undefined') {
                    stripe = Stripe(stripeKey);
                    elements = stripe.elements();

                    // Custom styling for card inputs
                    const style = {
                        base: {
                            color: '#0f172a',
                            fontFamily: '"Plus Jakarta Sans", Helvetica, Arial, sans-serif',
                            fontSmoothing: 'antialiased',
                            fontSize: '16px',
                            '::placeholder': {
                                color: '#94a3b8'
                            }
                        },
                        invalid: {
                            color: '#ef4444',
                            iconColor: '#ef4444'
                        }
                    };

                    card = elements.create('card', { style: style, hidePostalCode: true });
                    card.mount('#card-element');

                    // Handle errors on input change
                    card.on('change', function(event) {
                        const displayError = document.getElementById('card-errors');
                        if (event.error) {
                            displayError.textContent = event.error.message;
                        } else {
                            displayError.textContent = '';
                        }
                    });
                    
                    stripeActive = true;
                } else {
                    setupDummyForm();
                }
            } catch (e) {
                console.warn("Stripe load error, falling back to local test mock form: ", e);
                setupDummyForm();
            }

            function setupDummyForm() {
                stripeActive = false;
                $('#card-element').html(`
                    <div class="p-3 bg-light rounded-4 border text-start">
                        <div class="text-primary small mb-2 fw-semibold">
                            <i class="fa-solid fa-circle-info me-1"></i>Running in Offline/Local Test Mock Mode
                        </div>
                        <input type="text" class="form-control mb-2" placeholder="4242 4242 4242 4242 (Stripe Test Card)" value="4242 4242 4242 4242" disabled style="background: white; border-radius: 8px;">
                        <div class="row g-2">
                            <div class="col-6"><input type="text" class="form-control" placeholder="MM/YY" value="12/30" disabled style="background: white; border-radius: 8px;"></div>
                            <div class="col-6"><input type="text" class="form-control" placeholder="CVC" value="123" disabled style="background: white; border-radius: 8px;"></div>
                        </div>
                    </div>
                `);
            }

            // Handle Form Submit
            const form = document.getElementById('paymentForm');
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                $('#loadingSpinner').fadeIn();
                $('#submitBtn').prop('disabled', true);

                if (stripeActive) {
                    stripe.confirmCardPayment(clientSecret, {
                        payment_method: {
                            card: card,
                            billing_details: {
                                name: document.getElementById('cardholder-name').value
                            }
                        }
                    }).then(function(result) {
                        if (result.error) {
                            // Show error
                            $('#loadingSpinner').fadeOut();
                            $('#submitBtn').prop('disabled', false);
                            const errorElement = document.getElementById('card-errors');
                            errorElement.textContent = result.error.message;
                        } else {
                            // Payment succeeded
                            if (result.paymentIntent.status === 'succeeded') {
                                confirmPaymentOnBackend(result.paymentIntent.id);
                            }
                        }
                    });
                } else {
                    // Simulate Stripe Transaction delay
                    setTimeout(function() {
                        let mockIntentId = 'pi_mock_' + Math.random().toString(36).substr(2, 9);
                        confirmPaymentOnBackend(mockIntentId);
                    }, 1500);
                }
            });

            function confirmPaymentOnBackend(paymentIntentId) {
                $.ajax({
                    type: 'POST',
                    url: confirmUrl,
                    data: {
                        _token: token,
                        booking_id: bookingId,
                        payment_intent_id: paymentIntentId,
                        status: 'succeeded'
                    },
                    success: function(response) {
                        window.location.href = response.redirect;
                    },
                    error: function(err) {
                        $('#loadingSpinner').fadeOut();
                        $('#submitBtn').prop('disabled', false);
                        const errorElement = document.getElementById('card-errors');
                        errorElement.textContent = 'Backend verification failed. Please contact support.';
                    }
                });
            }
        });
    </script>
@endsection
