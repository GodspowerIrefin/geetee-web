<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class TestimonialController extends Controller
{
    /**
     * Display a listing of testimonials
     */
    public function index(Request $request)
    {
        $query = Testimonial::where('status', true);

        // Search functionality
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('position', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $testimonials = $query->orderBy('sort_order', 'asc')
                             ->orderBy('created_at', 'desc')
                             ->paginate(12);
        
        $featuredTestimonials = Testimonial::where('status', true)
                                          ->where('featured', true)
                                          ->orderBy('sort_order', 'asc')
                                          ->limit(6)
                                          ->get();

        // Define available programs for filtering
        $programs = [
            'leadership_development',
            'character_development', 
            'family_life',
            'youth_leadership',
            'community_outreach',
            'manhood_fatherhood',
            'relationship_education',
            'values_based_education'
        ];

        return view('testimonials.index', compact('testimonials', 'featuredTestimonials', 'programs'));
    }

    /**
     * Show the form for creating a new testimonial
     */
    public function create()
    {
        return view('testimonials.create');
    }

    /**
     * Store a newly created testimonial in storage
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'testimonial' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'required|integer|min:1|max:5',
            'status' => 'boolean',
            'featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $validator->validated();
        $data['status'] = $request->has('status') ? true : false;
        $data['featured'] = $request->has('featured') ? true : false;
        $data['sort_order'] = $data['sort_order'] ?? (Testimonial::max('sort_order') + 1);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('testimonials', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        Testimonial::create($data);

        return redirect()->route('testimonials.index')
                        ->with('success', 'Testimonial created successfully!');
    }

    /**
     * Display the specified testimonial
     */
    public function show(Testimonial $testimonial)
    {
        if (!$testimonial->status) {
            abort(404);
        }

        $relatedTestimonials = Testimonial::where('status', true)
                                         ->where('id', '!=', $testimonial->id)
                                         ->orderBy('sort_order', 'asc')
                                         ->limit(6)
                                         ->get();

        return view('testimonials.show', compact('testimonial', 'relatedTestimonials'));
    }

    /**
     * Show the form for editing the specified testimonial
     */
    public function edit(Testimonial $testimonial)
    {
        return view('testimonials.edit', compact('testimonial'));
    }

    /**
     * Update the specified testimonial in storage
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'testimonial' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rating' => 'required|integer|min:1|max:5',
            'status' => 'boolean',
            'featured' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $validator->validated();
        $data['status'] = $request->has('status') ? true : false;
        $data['featured'] = $request->has('featured') ? true : false;

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($testimonial->image && Storage::disk('public')->exists($testimonial->image)) {
                Storage::disk('public')->delete($testimonial->image);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('testimonials', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        $testimonial->update($data);

        return redirect()->route('testimonials.index')
                        ->with('success', 'Testimonial updated successfully!');
    }

    /**
     * Remove the specified testimonial from storage
     */
    public function destroy(Testimonial $testimonial)
    {
        // Delete image if exists
        if ($testimonial->image && Storage::disk('public')->exists($testimonial->image)) {
            Storage::disk('public')->delete($testimonial->image);
        }

        $testimonial->delete();

        return redirect()->route('testimonials.index')
                        ->with('success', 'Testimonial deleted successfully!');
    }

    /**
     * Get featured testimonials (AJAX)
     */
    public function getFeatured()
    {
        $testimonials = Testimonial::where('status', true)
                                  ->where('featured', true)
                                  ->orderBy('sort_order', 'asc')
                                  ->get();

        return response()->json($testimonials);
    }
}