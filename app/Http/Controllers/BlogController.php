<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    /**
     * Display a listing of blog posts
     */
    public function index(Request $request)
    {
        $query = Post::with(['category', 'admin', 'tags'])
            ->published()
            ->orderBy('published_at', 'desc');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('content', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('excerpt', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Category filter
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        // Tag filter
        if ($request->has('tag') && $request->tag) {
            $query->byTag($request->tag);
        }

        $posts = $query->paginate(6);
        
        // Get sidebar data
        $categories = Category::withCount('posts')->orderBy('name')->get();
        $tags = Tag::withCount('posts')->orderBy('name')->get();
        $recentPosts = Post::published()
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();
        $featuredPosts = Post::published()
            ->featured()
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        // Handle AJAX requests
        if (request()->ajax()) {
            $html = view('blog.partials.posts', compact('posts'))->render();
            return response()->json([
                'success' => true,
                'html' => $html
            ]);
        }

        return view('blog.index', compact('posts', 'categories', 'tags', 'recentPosts', 'featuredPosts'));
    }

    /**
     * Display the specified blog post
     */
    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->with(['category', 'admin', 'tags'])
            ->firstOrFail();

        // Increment views
        $post->increment('views');

        // Get previous and next posts
        $previousPost = Post::where('status', 'published')
            ->where('published_at', '<', $post->published_at)
            ->orderBy('published_at', 'desc')
            ->first();

        $nextPost = Post::where('status', 'published')
            ->where('published_at', '>', $post->published_at)
            ->orderBy('published_at', 'asc')
            ->first();

        // Get related posts (same category, excluding current post)
        $relatedPosts = Post::where('status', 'published')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        // Get sidebar data
        $categories = \App\Models\Category::withCount('posts')
            ->orderBy('name')
            ->get();

        $recentPosts = Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        $popularTags = \App\Models\Tag::withCount('posts')
            ->orderBy('posts_count', 'desc')
            ->limit(10)
            ->get();

        return view('blog.show', compact(
            'post', 
            'previousPost', 
            'nextPost', 
            'relatedPosts',
            'categories',
            'recentPosts',
            'popularTags'
        ));
    }

    /**
     * Display posts by category
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $posts = Post::with(['category', 'admin', 'tags'])
            ->published()
            ->byCategory($slug)
            ->orderBy('published_at', 'desc')
            ->paginate(6);

        // Get sidebar data
        $categories = Category::withCount('posts')->orderBy('name')->get();
        $tags = Tag::withCount('posts')->orderBy('name')->get();
        $recentPosts = Post::published()
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        return view('blog.category', compact('posts', 'category', 'categories', 'tags', 'recentPosts'));
    }

    /**
     * Display posts by tag
     */
    public function tag($slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();
        
        $posts = Post::with(['category', 'admin', 'tags'])
            ->published()
            ->byTag($slug)
            ->orderBy('published_at', 'desc')
            ->paginate(6);

        // Get sidebar data
        $categories = Category::withCount('posts')->orderBy('name')->get();
        $tags = Tag::withCount('posts')->orderBy('name')->get();
        $recentPosts = Post::published()
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        return view('blog.tag', compact('posts', 'tag', 'categories', 'tags', 'recentPosts'));
    }

    /**
     * Search posts
     */
    public function search(Request $request)
    {
        $searchTerm = $request->get('q', '');
        
        if (empty($searchTerm)) {
            return redirect()->route('blog.index');
        }

        $posts = Post::with(['category', 'admin', 'tags'])
            ->published()
            ->where(function ($query) use ($searchTerm) {
                $query->where('title', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('content', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('excerpt', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('meta_keywords', 'LIKE', "%{$searchTerm}%");
            })
            ->orderBy('published_at', 'desc')
            ->paginate(6);

        // Get sidebar data
        $categories = Category::withCount('posts')->orderBy('name')->get();
        $tags = Tag::withCount('posts')->orderBy('name')->get();
        $recentPosts = Post::published()
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        return view('blog.search', compact('posts', 'searchTerm', 'categories', 'tags', 'recentPosts'));
    }
}