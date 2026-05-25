<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Category;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::query()->withCount('reviews');

        // Search name/country/city
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by country
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        // Filter by budget max
        if ($request->filled('budget')) {
            $query->where('budget_min', '<=', $request->budget);
        }

        $destinations = $query->paginate(9)->withQueryString();
        $categories = Category::where('type', 'destination')->get();
        $countries = Destination::select('country')->distinct()->pluck('country');

        return view('destinations.index', compact('destinations', 'categories', 'countries'));
    }

    public function show($slug)
    {
        $destination = Destination::with(['category', 'hotels', 'packages', 'reviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Get weather API key if configured
        $weatherApiKey = config('services.openweather.key');

        return view('destinations.show', compact('destination', 'weatherApiKey'));
    }
}
