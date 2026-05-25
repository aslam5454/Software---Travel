<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Package;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->input('search');
        $type = $request->input('type', 'all');

        $destinations = collect();
        $hotels = collect();
        $packages = collect();

        if ($type == 'all' || $type == 'destination') {
            $destinations = Destination::where('name', 'like', "%{$search}%")
                ->orWhere('country', 'like', "%{$search}%")
                ->orWhere('city', 'like', "%{$search}%")
                ->take(6)->get();
        }

        if ($type == 'all' || $type == 'hotel') {
            $hotels = Hotel::with('destination')
                ->where('name', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%")
                ->take(6)->get();
        }

        if ($type == 'all' || $type == 'package') {
            $packages = Package::with('destination')
                ->where('name', 'like', "%{$search}%")
                ->take(6)->get();
        }

        return view('search.results', compact('destinations', 'hotels', 'packages', 'search', 'type'));
    }
}
