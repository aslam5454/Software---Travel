<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Destination;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        $query = Hotel::query()->with('destination');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $hotels = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.hotels.index', compact('hotels'));
    }

    public function create()
    {
        $destinations = Destination::all();
        return view('admin.hotels.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'star_rating' => 'required|integer|min:1|max:5',
            'amenities' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'check_in_time' => 'required|string',
            'check_out_time' => 'required|string',
            'is_featured' => 'boolean',
        ]);

        $data = $request->except(['gallery', 'is_featured']);
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(4);
        $data['is_featured'] = $request->has('is_featured');
        $data['amenities'] = $request->amenities ?? [];

        if ($request->hasFile('gallery')) {
            $gallery = [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('hotels/gallery', 'public');
            }
            $data['gallery'] = $gallery;
        }

        Hotel::create($data);

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel created successfully!');
    }

    public function edit($id)
    {
        $hotel = Hotel::findOrFail($id);
        $destinations = Destination::all();
        return view('admin.hotels.edit', compact('hotel', 'destinations'));
    }

    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);

        $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'star_rating' => 'required|integer|min:1|max:5',
            'amenities' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'check_in_time' => 'required|string',
            'check_out_time' => 'required|string',
            'is_featured' => 'boolean',
        ]);

        $data = $request->except(['gallery', 'is_featured']);
        $data['is_featured'] = $request->has('is_featured');
        $data['amenities'] = $request->amenities ?? [];

        if ($request->name !== $hotel->name) {
            $data['slug'] = Str::slug($request->name) . '-' . Str::random(4);
        }

        if ($request->hasFile('gallery')) {
            if ($hotel->gallery) {
                foreach ($hotel->gallery as $file) {
                    if (file_exists(public_path('storage/' . $file))) {
                        @unlink(public_path('storage/' . $file));
                    }
                }
            }
            $gallery = [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('hotels/gallery', 'public');
            }
            $data['gallery'] = $gallery;
        }

        $hotel->update($data);

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel updated successfully!');
    }

    public function destroy($id)
    {
        $hotel = Hotel::findOrFail($id);

        if ($hotel->gallery) {
            foreach ($hotel->gallery as $file) {
                if (file_exists(public_path('storage/' . $file))) {
                    @unlink(public_path('storage/' . $file));
                }
            }
        }

        $hotel->delete();

        return redirect()->route('admin.hotels.index')->with('success', 'Hotel deleted successfully!');
    }

    // Room management
    public function rooms($hotelId)
    {
        $hotel = Hotel::with('rooms')->findOrFail($hotelId);
        return view('admin.hotels.rooms.index', compact('hotel'));
    }

    public function createRoom($hotelId)
    {
        $hotel = Hotel::findOrFail($hotelId);
        return view('admin.hotels.rooms.create', compact('hotel'));
    }

    public function storeRoom(Request $request, $hotelId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'amenities' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_available' => 'boolean',
        ]);

        $data = $request->except(['images', 'is_available']);
        $data['hotel_id'] = $hotelId;
        $data['is_available'] = $request->has('is_available');
        $data['amenities'] = $request->amenities ?? [];

        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $file) {
                $images[] = $file->store('rooms', 'public');
            }
            $data['images'] = $images;
        }

        Room::create($data);

        return redirect()->route('admin.hotels.rooms', $hotelId)->with('success', 'Room created successfully!');
    }

    public function editRoom($hotelId, $roomId)
    {
        $hotel = Hotel::findOrFail($hotelId);
        $room = Room::findOrFail($roomId);
        return view('admin.hotels.rooms.edit', compact('hotel', 'room'));
    }

    public function updateRoom(Request $request, $hotelId, $roomId)
    {
        $room = Room::findOrFail($roomId);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'amenities' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_available' => 'boolean',
        ]);

        $data = $request->except(['images', 'is_available']);
        $data['is_available'] = $request->has('is_available');
        $data['amenities'] = $request->amenities ?? [];

        if ($request->hasFile('images')) {
            if ($room->images) {
                foreach ($room->images as $file) {
                    if (file_exists(public_path('storage/' . $file))) {
                        @unlink(public_path('storage/' . $file));
                    }
                }
            }
            $images = [];
            foreach ($request->file('images') as $file) {
                $images[] = $file->store('rooms', 'public');
            }
            $data['images'] = $images;
        }

        $room->update($data);

        return redirect()->route('admin.hotels.rooms', $hotelId)->with('success', 'Room updated successfully!');
    }

    public function destroyRoom($hotelId, $roomId)
    {
        $room = Room::findOrFail($roomId);

        if ($room->images) {
            foreach ($room->images as $file) {
                if (file_exists(public_path('storage/' . $file))) {
                    @unlink(public_path('storage/' . $file));
                }
            }
        }

        $room->delete();

        return redirect()->route('admin.hotels.rooms', $hotelId)->with('success', 'Room deleted successfully!');
    }
}
