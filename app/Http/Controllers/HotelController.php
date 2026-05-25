<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Destination;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        $query = Hotel::query()->with(['destination'])->withCount('reviews');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhereHas('destination', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                  });
        }

        // Filter stars
        if ($request->filled('stars')) {
            $query->where('star_rating', $request->stars);
        }

        // Filter destination
        if ($request->filled('destination')) {
            $query->where('destination_id', $request->destination);
        }

        $hotels = $query->paginate(9)->withQueryString();
        $destinations = Destination::all();

        return view('hotels.index', compact('hotels', 'destinations'));
    }

    public function show($slug)
    {
        $hotel = Hotel::with(['destination', 'rooms', 'reviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('hotels.show', compact('hotel'));
    }

    public function checkAvailability(Request $request, $id)
    {
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $hotel = Hotel::findOrFail($id);
        $checkIn = $request->check_in;
        $checkOut = $request->check_out;

        // Fetch all rooms for this hotel
        $rooms = $hotel->rooms;

        $availableRooms = [];
        foreach ($rooms as $room) {
            // Find bookings for this room type/hotel that conflict with these dates
            // Bookings are morphed as 'bookable'
            $conflictingBookings = Booking::where('bookable_type', Room::class)
                ->where('bookable_id', $room->id)
                ->where('status', '!=', 'cancelled')
                ->where(function($query) use ($checkIn, $checkOut) {
                    $query->where(function($q) use ($checkIn, $checkOut) {
                        $q->where('check_in', '<=', $checkIn)
                          ->where('check_out', '>', $checkIn);
                    })->orWhere(function($q) use ($checkIn, $checkOut) {
                        $q->where('check_in', '<', $checkOut)
                          ->where('check_out', '>=', $checkOut);
                    })->orWhere(function($q) use ($checkIn, $checkOut) {
                        $q->where('check_in', '>=', $checkIn)
                          ->where('check_out', '<=', $checkOut);
                    });
                })->count();

            if ($conflictingBookings == 0) {
                $availableRooms[] = $room;
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'rooms' => $availableRooms,
                'check_in' => $checkIn,
                'check_out' => $checkOut
            ]);
        }

        return back()->with([
            'checked' => true,
            'availableRooms' => $availableRooms,
            'check_in' => $checkIn,
            'check_out' => $checkOut
        ]);
    }
}
