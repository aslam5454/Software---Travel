<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Package;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['bookable', 'payment'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::with(['bookable', 'payment'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('user.bookings.show', compact('booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bookable_type' => 'required|string',
            'bookable_id' => 'required|integer',
            'check_in' => 'nullable|date|after_or_equal:today',
            'check_out' => 'nullable|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);

        $bookableType = $request->bookable_type;
        $bookableId = $request->bookable_id;

        if ($bookableType === 'room') {
            $bookableClass = Room::class;
            $bookable = Room::with('hotel')->findOrFail($bookableId);
            
            $days = now()->parse($request->check_in)->diffInDays(now()->parse($request->check_out));
            $days = $days > 0 ? $days : 1;
            $totalPrice = $bookable->price_per_night * $days;
        } elseif ($bookableType === 'package') {
            $bookableClass = Package::class;
            $bookable = Package::findOrFail($bookableId);
            $totalPrice = $bookable->price * $request->guests;
        } else {
            return back()->with('error', 'Invalid booking type.');
        }

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'bookable_type' => $bookableClass,
            'bookable_id' => $bookableId,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guests' => $request->guests,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        // Send App Notification
        UserNotification::create([
            'user_id' => auth()->id(),
            'type' => 'booking_created',
            'title' => 'Booking Reference ' . $booking->booking_ref,
            'message' => 'Your booking has been created and is pending payment.',
            'data' => ['booking_id' => $booking->id]
        ]);

        // Send Email Confirmation
        try {
            \Illuminate\Support\Facades\Mail::to(auth()->user()->email)->send(new \App\Mail\BookingConfirmationMail($booking));
        } catch (\Exception $e) {
            logger()->error('Booking confirmation email failed: ' . $e->getMessage());
        }

        // Redirect to payment page
        return redirect()->route('payments.intent', ['booking_id' => $booking->id]);
    }

    public function cancel($id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Booking is already cancelled.');
        }

        $booking->update(['status' => 'cancelled']);

        // Update room availability if it was a room
        if ($booking->bookable_type === Room::class) {
            $booking->bookable->update(['is_available' => true]);
        }

        // Notify
        UserNotification::create([
            'user_id' => auth()->id(),
            'type' => 'booking_cancelled',
            'title' => 'Booking Cancelled',
            'message' => 'Your booking ' . $booking->booking_ref . ' has been cancelled.',
            'data' => ['booking_id' => $booking->id]
        ]);

        return back()->with('success', 'Booking cancelled successfully.');
    }

    public function invoice($id)
    {
        $booking = Booking::with(['bookable', 'payment'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        // Check if dompdf is loaded and render PDF
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = Pdf::loadView('user.bookings.invoice', compact('booking'));
            return $pdf->download("invoice-{$booking->booking_ref}.pdf");
        }

        return view('user.bookings.invoice', compact('booking'));
    }
}
