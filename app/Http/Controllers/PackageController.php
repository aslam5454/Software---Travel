<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Destination;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Package::query()->with(['destination'])->withCount('reviews');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhereHas('destination', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        // Filter duration
        if ($request->filled('duration')) {
            if ($request->duration == 'short') {
                $query->where('duration_days', '<=', 5);
            } elseif ($request->duration == 'medium') {
                $query->whereBetween('duration_days', [6, 9]);
            } elseif ($request->duration == 'long') {
                $query->where('duration_days', '>=', 10);
            }
        }

        // Filter budget max
        if ($request->filled('price')) {
            $query->where('price', '<=', $request->price);
        }

        $packages = $query->paginate(9)->withQueryString();
        $destinations = Destination::all();

        return view('packages.index', compact('packages', 'destinations'));
    }

    public function show($slug)
    {
        $package = Package::with(['destination', 'reviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('packages.show', compact('package'));
    }
}
