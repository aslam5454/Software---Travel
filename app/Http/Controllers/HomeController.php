<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Package;
use App\Models\Blog;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredDestinations = Destination::withCount('reviews')->where('is_featured', true)->take(6)->get();
        $popularPackages = Package::with('destination')->where('is_featured', true)->take(3)->get();
        $featuredHotels = Hotel::with('destination')->where('is_featured', true)->take(4)->get();
        $latestBlogs = Blog::with('user', 'category')->where('status', 'published')->orderBy('created_at', 'desc')->take(3)->get();

        return view('home.index', compact('featuredDestinations', 'popularPackages', 'featuredHotels', 'latestBlogs'));
    }
}
