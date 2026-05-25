<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\Destination;
use Illuminate\Http\Request;

class TripPlannerController extends Controller
{
    public function index()
    {
        $itineraries = Itinerary::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.trip-planner.index', compact('itineraries'));
    }

    public function create()
    {
        $destinations = Destination::all();
        return view('user.trip-planner.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'destinations' => 'required|array',
            'budget' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:5000',
            'schedule' => 'nullable|array',
        ]);

        Itinerary::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'destinations' => $request->destinations,
            'budget' => $request->budget,
            'notes' => $request->notes,
            'schedule' => $request->schedule ?? [],
        ]);

        return redirect()->route('trip-planner.index')->with('success', 'Travel plan saved successfully!');
    }

    public function edit($id)
    {
        $itinerary = Itinerary::where('user_id', auth()->id())->findOrFail($id);
        $destinations = Destination::all();
        return view('user.trip-planner.edit', compact('itinerary', 'destinations'));
    }

    public function update(Request $request, $id)
    {
        $itinerary = Itinerary::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'destinations' => 'required|array',
            'budget' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:5000',
            'schedule' => 'nullable|array',
        ]);

        $itinerary->update([
            'title' => $request->title,
            'destinations' => $request->destinations,
            'budget' => $request->budget,
            'notes' => $request->notes,
            'schedule' => $request->schedule ?? [],
        ]);

        return redirect()->route('trip-planner.index')->with('success', 'Travel plan updated successfully!');
    }

    public function destroy($id)
    {
        $itinerary = Itinerary::where('user_id', auth()->id())->findOrFail($id);
        $itinerary->delete();

        return redirect()->route('trip-planner.index')->with('success', 'Travel plan deleted.');
    }
}
