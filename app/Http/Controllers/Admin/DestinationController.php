<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::query()->with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('country', 'like', "%{$request->search}%");
        }

        $destinations = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        $categories = Category::where('type', 'destination')->get();
        return view('admin.destinations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|min:0',
            'tips' => 'nullable|string',
            'is_featured' => 'boolean',
        ]);

        $data = $request->except(['image', 'gallery', 'is_featured']);
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(4);
        $data['is_featured'] = $request->has('is_featured');

        // Main Image Upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }

        // Gallery Images Upload
        if ($request->hasFile('gallery')) {
            $gallery = [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('destinations/gallery', 'public');
            }
            $data['gallery'] = $gallery;
        }

        Destination::create($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination created successfully!');
    }

    public function edit($id)
    {
        $destination = Destination::findOrFail($id);
        $categories = Category::where('type', 'destination')->get();
        return view('admin.destinations.edit', compact('destination', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|min:0',
            'tips' => 'nullable|string',
            'is_featured' => 'boolean',
        ]);

        $data = $request->except(['image', 'gallery', 'is_featured']);
        $data['is_featured'] = $request->has('is_featured');

        if ($request->name !== $destination->name) {
            $data['slug'] = Str::slug($request->name) . '-' . Str::random(4);
        }

        // Main Image Upload
        if ($request->hasFile('image')) {
            if ($destination->image && file_exists(public_path('storage/' . $destination->image))) {
                @unlink(public_path('storage/' . $destination->image));
            }
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }

        // Gallery Images Upload
        if ($request->hasFile('gallery')) {
            // Delete old gallery files if needed, or append. Let's replace for now.
            if ($destination->gallery) {
                foreach ($destination->gallery as $file) {
                    if (file_exists(public_path('storage/' . $file))) {
                        @unlink(public_path('storage/' . $file));
                    }
                }
            }
            $gallery = [];
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('destinations/gallery', 'public');
            }
            $data['gallery'] = $gallery;
        }

        $destination->update($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destination updated successfully!');
    }

    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);

        // Delete images
        if ($destination->image && file_exists(public_path('storage/' . $destination->image))) {
            @unlink(public_path('storage/' . $destination->image));
        }
        if ($destination->gallery) {
            foreach ($destination->gallery as $file) {
                if (file_exists(public_path('storage/' . $file))) {
                    @unlink(public_path('storage/' . $file));
                }
            }
        }

        $destination->delete();

        return redirect()->route('admin.destinations.index')->with('success', 'Destination deleted successfully!');
    }
}
