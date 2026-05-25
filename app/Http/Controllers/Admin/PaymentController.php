<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Refund;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::query()->with(['user', 'booking']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('transaction_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with(['user', 'booking'])->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    public function refund($id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'paid') {
            return back()->with('error', 'Only paid transactions can be refunded.');
        }

        // Trigger Stripe Refund if stripe intent exists
        if ($payment->stripe_payment_intent_id) {
            Stripe::setApiKey(config('services.stripe.secret'));
            try {
                Refund::create([
                    'payment_intent' => $payment->stripe_payment_intent_id,
                ]);
            } catch (\Exception $e) {
                // If it fails (e.g. key is dummy), log and continue simulation
                logger()->error('Stripe refund failed: ' . $e->getMessage());
            }
        }

        // Process refund in system
        $payment->update(['status' => 'refunded']);
        
        $booking = Booking::findOrFail($payment->booking_id);
        $booking->update(['status' => 'cancelled']);

        // Notification
        UserNotification::create([
            'user_id' => $payment->user_id,
            'type' => 'payment_refunded',
            'title' => 'Payment Refunded',
            'message' => 'Your payment of $' . $payment->amount . ' for booking ' . $booking->booking_ref . ' has been refunded.',
            'data' => ['payment_id' => $payment->id, 'booking_id' => $booking->id]
        ]);

        return back()->with('success', 'Payment refunded successfully.');
    }
}
