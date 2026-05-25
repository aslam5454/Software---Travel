<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Package::query()->with('destination');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $packages = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $destinations = Destination::all();
        return view('admin.packages.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'destination_id' => 'nullable|exists:destinations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'itinerary' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'included_services' => 'nullable|array',
            'is_featured' => 'boolean',
        ]);

        $data = $request->except(['gallery', 'is_featured']);
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(4);
        $data['is_featured'] = $request->has('is_featured');
        $data['included_services'] = $request->included_services ?? [];
        $data['itinerary'] = $request->itinerary ?? [];

        if ($request->hasFile('gallery')) {
            $gallery = [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('packages/gallery', 'public');
            }
            $data['gallery'] = $gallery;
        }

        Package::create($data);

        return redirect()->route('admin.packages.index')->with('success', 'Package created successfully!');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        $destinations = Destination::all();
        return view('admin.packages.edit', compact('package', 'destinations'));
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'destination_id' => 'nullable|exists:destinations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'itinerary' => 'nullable|array',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'included_services' => 'nullable|array',
            'is_featured' => 'boolean',
        ]);

        $data = $request->except(['gallery', 'is_featured']);
        $data['is_featured'] = $request->has('is_featured');
        $data['included_services'] = $request->included_services ?? [];
        $data['itinerary'] = $request->itinerary ?? [];

        if ($request->name !== $package->name) {
            $data['slug'] = Str::slug($request->name) . '-' . Str::random(4);
        }

        if ($request->hasFile('gallery')) {
            if ($package->gallery) {
                foreach ($package->gallery as $file) {
                    if (file_exists(public_path('storage/' . $file))) {
                        @unlink(public_path('storage/' . $file));
                    }
                }
            }
            $gallery = [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('packages/gallery', 'public');
            }
            $data['gallery'] = $gallery;
        }

        $package->update($data);

        return redirect()->route('admin.packages.index')->with('success', 'Package updated successfully!');
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);

        if ($package->gallery) {
            foreach ($package->gallery as $file) {
                if (file_exists(public_path('storage/' . $file))) {
                    @unlink(public_path('storage/' . $file));
                }
            }
        }

        $package->delete();

        return redirect()->route('admin.packages.index')->with('success', 'Package deleted successfully!');
    }
}
