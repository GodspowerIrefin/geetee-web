<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Gallery::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->get('category'));
        }

        // Featured filter
        if ($request->filled('featured')) {
            $query->where('featured', $request->get('featured') === '1');
        }

        // Event filter
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->get('event_id'));
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'sort_order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $galleries = $query->with('event')->paginate(15)->withQueryString();
        $categories = Gallery::distinct()->pluck('category')->filter();
        
        // Get events for filter dropdown
        $events = Event::active()->orderBy('event_date', 'desc')->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.galleries.partials.table', compact('galleries'))->render(),
                'pagination' => $galleries->links()->render()
            ]);
        }

        return view('admin.galleries.index', compact('galleries', 'categories', 'events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Gallery::distinct()->pluck('category')->filter();
        $events = Event::active()->orderBy('event_date', 'desc')->get();
        return view('admin.galleries.create', compact('categories', 'events'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
            'featured' => 'boolean',
            'alt_text' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:500',
            'event_id' => 'nullable|exists:events,id',
        ]);

        // Handle main image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('gallery', 'public');
        }

        // Handle thumbnail upload or generate from main image
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('gallery/thumbnails', 'public');
        }

        // Convert status string to boolean
        if (isset($validated['status'])) {
            $validated['status'] = $validated['status'] === 'active';
        }

        $gallery = Gallery::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Gallery item created successfully!',
                'redirect' => route('admin.galleries.index')
            ]);
        }

        return redirect()->route('admin.galleries.index')
                        ->with('success', 'Gallery item created successfully!');
    }

    /**
     * Store multiple gallery items at once.
     */
    public function storeBatch(Request $request)
    {
        // Increase PHP limits for batch upload
        ini_set('upload_max_filesize', '50M');
        ini_set('post_max_size', '200M');
        ini_set('max_file_uploads', '50');
        ini_set('max_execution_time', '300');
        ini_set('max_input_time', '300');
        ini_set('memory_limit', '512M');
        
        // Custom validation with detailed error messages
        $validator = Validator::make($request->all(), [
            'shared_title' => 'nullable|string|max:255',
            'shared_description' => 'nullable|string|max:1000',
            'shared_category' => 'nullable|string|max:100',
            'shared_tags' => 'nullable|string|max:255',
            'shared_status' => 'nullable|in:active,inactive',
            'shared_caption' => 'nullable|string|max:500',
            'shared_event_id' => 'nullable|exists:events,id',
            'images' => 'required|array|min:1|max:20',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120|dimensions:min_width=100,min_height=100',
            'metadata' => 'nullable|array',
            'metadata.*.title' => 'nullable|string|max:255',
            'metadata.*.description' => 'nullable|string|max:1000',
            'metadata.*.alt_text' => 'nullable|string|max:255',
            'metadata.*.caption' => 'nullable|string|max:500',
            'metadata.*.category' => 'nullable|string|max:100',
            'metadata.*.tags' => 'nullable|string|max:255',
            'metadata.*.status' => 'required|in:active,inactive',
            'metadata.*.sort_order' => 'nullable|integer|min:0|max:9999',
            'metadata.*.is_featured' => 'nullable|boolean',
            'metadata.*.event_id' => 'nullable|exists:events,id',
            'metadata.*.meta_title' => 'nullable|string|max:60',
            'metadata.*.meta_keywords' => 'nullable|string|max:255',
            'metadata.*.meta_description' => 'nullable|string|max:160'
        ], [
            'images.required' => 'Please select at least one image to upload.',
            'images.min' => 'You must upload at least one image.',
            'images.max' => 'You can upload a maximum of 20 images at once.',
            'images.*.required' => 'Each selected file must be a valid image.',
            'images.*.image' => 'All uploaded files must be valid images.',
            'images.*.mimes' => 'Images must be in JPEG, PNG, JPG, GIF, or WebP format.',
            'images.*.max' => 'Each image must be smaller than 5MB.',
            'images.*.dimensions' => 'Images must be at least 100x100 pixels.',
            'metadata.*.status.required' => 'Status is required for each image.',
            'metadata.*.status.in' => 'Status must be either active or inactive.',
            'metadata.*.sort_order.integer' => 'Sort order must be a valid number.',
            'metadata.*.sort_order.min' => 'Sort order cannot be negative.',
            'metadata.*.sort_order.max' => 'Sort order cannot exceed 9999.',
            'metadata.*.event_id.exists' => 'Selected event does not exist.',
            'metadata.*.meta_title.max' => 'Meta title should not exceed 60 characters for better SEO.',
            'metadata.*.meta_description.max' => 'Meta description should not exceed 160 characters for better SEO.',
            'metadata.*.category.max' => 'Category name is too long.',
            'metadata.*.alt_text.max' => 'Alt text is too long.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed. Please check your inputs.',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // No need to validate metadata count - we'll use defaults for missing metadata

        $uploadedCount = 0;
        $errors = [];

        foreach ($request->file('images') as $index => $image) {
            try {
                $metadata = $request->input("metadata.{$index}", []);
                
                // Use individual metadata, fallback to shared values, then defaults
                $title = $metadata['title'] ?? $request->input('shared_title') ?? pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $description = $metadata['description'] ?? $request->input('shared_description') ?? 'General gallery image';
                $category = $metadata['category'] ?? $request->input('shared_category') ?? 'General';
                $caption = $metadata['caption'] ?? $request->input('shared_caption') ?? null;
                $status = $metadata['status'] ?? $request->input('shared_status') ?? 'active';
                $eventId = $metadata['event_id'] ?? $request->input('shared_event_id') ?? null;
                
                // Store the image
                $imagePath = $image->store('gallery', 'public');
                
                // Process tags - use individual or shared, with default fallback
                $tags = null;
                $tagsInput = $metadata['tags'] ?? $request->input('shared_tags') ?? 'gallery,general';
                if (!empty($tagsInput)) {
                    $tags = array_map('trim', explode(',', $tagsInput));
                    $tags = array_filter($tags); // Remove empty values
                }
                
                // Create gallery item
                Gallery::create([
                    'title' => $title,
                    'description' => $description,
                    'image' => $imagePath,
                    'alt_text' => $metadata['alt_text'] ?? null,
                    'caption' => $caption,
                    'category' => $category,
                    'tags' => $tags,
                    'status' => $status === 'active',
                    'sort_order' => $metadata['sort_order'] ?? 0,
                    'featured' => isset($metadata['featured']) ? (bool)$metadata['featured'] : false,
                    'event_id' => $eventId,
                    'meta_title' => $metadata['meta_title'] ?? null,
                    'meta_keywords' => $metadata['meta_keywords'] ?? null,
                    'meta_description' => $metadata['meta_description'] ?? null,
                ]);
                
                $uploadedCount++;
            } catch (\Exception $e) {
                $errors[] = "Failed to upload image " . ($index + 1) . ": " . $e->getMessage();
            }
        }

        if ($request->ajax()) {
            if ($uploadedCount > 0) {
                $message = "Successfully uploaded {$uploadedCount} image(s) to gallery.";
                if (!empty($errors)) {
                    $message .= " However, " . count($errors) . " image(s) failed to upload.";
                }
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'uploaded_count' => $uploadedCount,
                    'errors' => $errors,
                    'redirect' => route('admin.galleries.index')
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No images were uploaded successfully.',
                    'errors' => $errors
                ], 422);
            }
        }

        if ($uploadedCount > 0) {
            $message = "Successfully uploaded {$uploadedCount} image(s) to gallery.";
            if (!empty($errors)) {
                $message .= " However, " . count($errors) . " image(s) failed to upload.";
            }
            return redirect()->route('admin.galleries.index')->with('success', $message);
        } else {
            return redirect()->back()->withErrors($errors)->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery)
    {
        return view('admin.galleries.show', compact('gallery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $gallery)
    {
        $categories = Gallery::distinct()->pluck('category')->filter();
        $events = Event::active()->orderBy('event_date', 'desc')->get();
        return view('admin.galleries.edit', compact('gallery', 'categories', 'events'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'nullable|string|max:255',
            'tags' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
            'featured' => 'boolean',
            'alt_text' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:500',
            'event_id' => 'nullable|exists:events,id',
        ]);

        // Handle main image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($gallery->image) {
                Storage::disk('public')->delete($gallery->image);
            }
            $validated['image'] = $request->file('image')->store('gallery', 'public');
        }

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($gallery->thumbnail) {
                Storage::disk('public')->delete($gallery->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('gallery/thumbnails', 'public');
        }

        // Convert status string to boolean
        if (isset($validated['status'])) {
            $validated['status'] = $validated['status'] === 'active';
        }

        $gallery->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Gallery item updated successfully!',
                'redirect' => route('admin.galleries.index')
            ]);
        }

        return redirect()->route('admin.galleries.index')
                        ->with('success', 'Gallery item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $gallery)
    {
        // Delete associated images
        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }
        if ($gallery->thumbnail) {
            Storage::disk('public')->delete($gallery->thumbnail);
        }

        $gallery->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Gallery item deleted successfully!'
            ]);
        }

        return redirect()->route('admin.galleries.index')
                        ->with('success', 'Gallery item deleted successfully!');
    }
}
