<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display the public gallery page
     */
    public function index(Request $request)
    {
        $query = Gallery::active()->ordered();
        
        // Filter by category if provided
        if ($request->has('category') && $request->category && $request->category !== 'all') {
            $query->byCategory($request->category);
        }
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('tags', 'like', '%' . $request->search . '%');
            });
        }
        
        // Paginate galleries for initial load
        $galleries = $query->paginate(12);
        
        // Get unique categories for filter buttons
        $categories = Gallery::active()
            ->select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();
        
        // If AJAX request, return JSON
        if ($request->ajax()) {
            return response()->json([
                'galleries' => $galleries->items(),
                'categories' => $categories,
                'has_more_pages' => $galleries->hasMorePages()
            ]);
        }
        
        return view('gallery', compact('galleries', 'categories'));
    }
    
    /**
     * Load more galleries for infinite scroll
     */
    public function loadMore(Request $request)
    {
        $page = $request->get('page', 1);
        
        $query = Gallery::active()->ordered();
        
        // Filter by category if provided
        if ($request->has('category') && $request->category && $request->category !== 'all') {
            $query->byCategory($request->category);
        }
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('tags', 'like', '%' . $request->search . '%');
            });
        }
        
        $galleries = $query->paginate(12, ['*'], 'page', $page);
        
        $data = $galleries->map(function($gallery) {
            return [
                'id' => $gallery->id,
                'title' => $gallery->title,
                'description' => $gallery->description,
                'category' => $gallery->category,
                'image_url' => $gallery->image ? asset('storage/' . $gallery->image) : null,
                'tags' => $gallery->tags
            ];
        });
        
        return response()->json([
            'success' => true,
            'data' => $data,
            'has_more_pages' => $galleries->hasMorePages()
        ]);
    }
}