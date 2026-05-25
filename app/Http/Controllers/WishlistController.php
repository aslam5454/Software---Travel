<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Package;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.wishlist', compact('wishlists'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'wishlistable_type' => 'required|string',
            'wishlistable_id' => 'required|integer',
        ]);

        $typeMap = [
            'destination' => Destination::class,
            'hotel' => Hotel::class,
            'package' => Package::class,
        ];

        $type = $request->wishlistable_type;
        if (!array_key_exists($type, $typeMap)) {
            return response()->json(['success' => false, 'message' => 'Invalid type.'], 400);
        }

        $class = $typeMap[$type];
        
        // Find existing
        $exists = Wishlist::where('user_id', auth()->id())
            ->where('wishlistable_type', $class)
            ->where('wishlistable_id', $request->wishlistable_id)
            ->first();

        if ($exists) {
            $exists->delete();
            $added = false;
            $message = 'Removed from wishlist.';
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'wishlistable_type' => $class,
                'wishlistable_id' => $request->wishlistable_id,
            ]);
            $added = true;
            $message = 'Added to wishlist.';
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'added' => $added,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
