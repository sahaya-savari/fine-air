<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    // Frontend - Show all blogs
    public function index()
    {
        $blogs = Blog::published()
        ->orderBy('published_at', 'desc')
        ->paginate(9);
        
    $featuredBlogs = Blog::published()
        ->featured()
        ->take(3)
        ->get();
        
    $categories = Blog::published()
        ->select('category')
        ->distinct()
        ->pluck('category')
        ->filter();

        
        
    // ✅ Make sure this returns the correct view
    return view('blog.index', compact('blogs', 'featuredBlogs', 'categories'));
    }

    // Frontend - Show single blog
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->published()
            ->firstOrFail();
            
        // Increment views
        $blog->increment('views');
        
        // Get related blogs
        $relatedBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->where('category', $blog->category)
            ->take(3)
            ->get();
            
        return view('blog.show', compact('blog', 'relatedBlogs'));
    }

    // Frontend - Filter by category
    public function category($category)
    {
        $blogs = Blog::published()
            ->where('category', $category)
            ->orderBy('published_at', 'desc')
            ->paginate(9);
            
        return view('blog.index', compact('blogs'));
    }

    // Admin - List all blogs
    public function adminIndex()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.blog.index', compact('blogs'));
    }

    // Admin - Create form
    public function create()
    {
        $categories = ['Product News', 'Company Updates', 'Fan Guide', 'Tips & Tricks', 'Events'];
        $statuses = ['draft', 'published', 'archived'];
        return view('admin.blog.create', compact('categories', 'statuses'));
    }

    // Admin - Store blog
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'category' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        // Handle featured image
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')
                ->store('blog', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = $image->store('blog/gallery', 'public');
            }
            $validated['gallery_images'] = $galleryPaths;
        }

        // Set author
        $validated['author'] = auth()->user()->name;
        $validated['is_featured'] = $request->has('is_featured');
        $validated['slug'] = Str::slug($request->title);

        Blog::create($validated);

        return redirect()->route('blog.index')
            ->with('success', 'Blog post created successfully!');
    }

    // Admin - Edit form
    public function edit(Blog $blog)
    {
        $categories = ['Product News', 'Company Updates', 'Fan Guide', 'Tips & Tricks', 'Events'];
        $statuses = ['draft', 'published', 'archived'];
        return view('admin.blogs.edit', compact('blog', 'categories', 'statuses'));
    }

    // Admin - Update blog
    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'category' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')
                ->store('blog', 'public');
        }

        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = $image->store('blog/gallery', 'public');
            }
            $existingGallery = $blog->gallery_images ?? [];
            $validated['gallery_images'] = array_merge($existingGallery, $galleryPaths);
        }

        $validated['is_featured'] = $request->has('is_featured');

        if ($request->title !== $blog->title) {
            $validated['slug'] = Str::slug($request->title);
        }

        $blog->update($validated);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post updated successfully!');
    }

    // Admin - Delete blog
    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post deleted successfully!');
    }
}
