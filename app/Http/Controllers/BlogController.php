<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\BlogComment;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::query()->with(['user', 'category'])->where('status', 'published');

        // Filter category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Search
        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%")
                  ->orWhere('content', 'like', "%{$request->search}%");
        }

        $blogs = $query->orderBy('created_at', 'desc')->paginate(6)->withQueryString();
        $categories = Category::where('type', 'blog')->get();

        return view('blogs.index', compact('blogs', 'categories'));
    }

    public function show($slug)
    {
        $blog = Blog::with(['user', 'category', 'comments' => function($q) {
            $q->whereNull('parent_id')->where('is_approved', true)->with('user', 'replies.user');
        }])->where('slug', $slug)->firstOrFail();

        $blog->incrementViews();

        $categories = Category::where('type', 'blog')->get();
        $recentBlogs = Blog::where('status', 'published')
            ->where('id', '!=', $blog->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('blogs.show', compact('blog', 'categories', 'recentBlogs'));
    }

    public function addComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:blog_comments,id',
        ]);

        BlogComment::create([
            'blog_id' => $id,
            'user_id' => auth()->id(),
            'parent_id' => $request->parent_id,
            'comment' => $request->comment,
            'is_approved' => true, // Auto-approve for simplicity, or false if moderated
        ]);

        return back()->with('success', 'Your comment has been posted!');
    }
}
