<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    public function createIntent(Request $request)
    {
        $bookingId = $request->get('booking_id');
        $booking = Booking::with('bookable')->where('user_id', auth()->id())->findOrFail($bookingId);

        if ($booking->status === 'confirmed') {
            return redirect()->route('bookings.show', $booking->id)->with('info', 'This booking is already paid.');
        }

        // Set Stripe Key
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            // Amount in cents
            $amountInCents = intval($booking->total_price * 100);

            $paymentIntent = PaymentIntent::create([
                'amount' => $amountInCents,
                'currency' => 'inr',
                'metadata' => [
                    'booking_id' => $booking->id,
                    'user_id' => auth()->id(),
                ],
            ]);

            $clientSecret = $paymentIntent->client_secret;
            $stripeKey = config('services.stripe.key');

            return view('user.payments.checkout', compact('booking', 'clientSecret', 'stripeKey'));

        } catch (\Exception $e) {
            $stripeKey = config('services.stripe.key');
            $clientSecret = null;
            return view('user.payments.checkout', compact('booking', 'clientSecret', 'stripeKey'));
        }
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'payment_intent_id' => 'required|string',
            'status' => 'required|string',
        ]);

        $booking = Booking::where('user_id', auth()->id())->findOrFail($request->booking_id);

        if ($request->status === 'succeeded') {
            // Update booking status
            $booking->update(['status' => 'confirmed']);

            // Create Payment record
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'user_id' => auth()->id(),
                'amount' => $booking->total_price,
                'currency' => 'inr',
                'payment_method' => 'stripe',
                'transaction_id' => $request->payment_intent_id,
                'stripe_payment_intent_id' => $request->payment_intent_id,
                'status' => 'paid',
                'gateway_response' => $request->all(),
            ]);

            // If room booking, block availability or similar logic
            if ($booking->bookable_type === Room::class) {
                $booking->bookable->update(['is_available' => false]);
            }

            // Create notifications
            UserNotification::create([
                'user_id' => auth()->id(),
                'type' => 'payment_success',
                'title' => 'Payment Confirmed',
                'message' => 'Thank you! Your payment of ₹' . $booking->total_price . ' for booking ' . $booking->booking_ref . ' has been processed successfully.',
                'data' => ['payment_id' => $payment->id, 'booking_id' => $booking->id]
            ]);

            // Send Email Receipt
            try {
                \Illuminate\Support\Facades\Mail::to(auth()->user()->email)->send(new \App\Mail\PaymentReceiptMail($payment));
            } catch (\Exception $e) {
                logger()->error('Payment receipt email failed: ' . $e->getMessage());
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'redirect' => route('bookings.show', $booking->id),
                    'message' => 'Payment processed successfully!'
                ]);
            }

            return redirect()->route('bookings.show', $booking->id)->with('success', 'Payment processed successfully!');
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Payment failed.'
            ], 400);
        }

        return redirect()->route('bookings.show', $booking->id)->with('error', 'Payment failed. Please try again.');
    }

    public function history()
    {
        $payments = Payment::with('booking')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.payments.history', compact('payments'));
    }
}
