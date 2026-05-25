<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Package;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'reviewable_type' => 'required|string',
            'reviewable_id' => 'required|integer',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:2000',
        ]);

        $typeMap = [
            'destination' => Destination::class,
            'hotel' => Hotel::class,
            'package' => Package::class,
        ];

        $type = $request->reviewable_type;
        if (!array_key_exists($type, $typeMap)) {
            return back()->with('error', 'Invalid review type.');
        }

        $class = $typeMap[$type];

        Review::create([
            'user_id' => auth()->id(),
            'reviewable_type' => $class,
            'reviewable_id' => $request->reviewable_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => true, // auto approve
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        if ($review->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $review->delete();

        return back()->with('success', 'Review deleted successfully!');
    }
}
