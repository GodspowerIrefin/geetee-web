<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Post::with(['category', 'admin', 'tags']);

        // Search functionality
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by featured
        if ($request->filled('featured')) {
            $query->where('featured', $request->featured);
        }

        // Filter by author
        if ($request->filled('admin_id')) {
            $query->where('admin_id', $request->admin_id);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $posts = $query->paginate(15);
        $categories = Category::active()->get();
        $admins = Admin::all();

        // AJAX response for table updates
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.posts.partials.table', compact('posts'))->render(),
                'pagination' => $posts->appends($request->all())->links()->render()
            ]);
        }

        return view('admin.posts.index', compact('posts', 'categories', 'admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::active()->get();
        $tags = Tag::active()->get();
        return view('admin.posts.create', compact('categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
            'excerpt' => 'nullable|string|max:500',
            'post_content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published,scheduled',
            'featured' => 'boolean',
            'comments_enabled' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id'
        ]);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            try {
                $file = $request->file('featured_image');
                \Log::info('Featured image upload attempt', [
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'is_valid' => $file->isValid(),
                    'error' => $file->getError()
                ]);
                
                $validated['featured_image'] = $file->store('posts', 'public');
                \Log::info('Featured image uploaded successfully', ['path' => $validated['featured_image']]);
            } catch (\Exception $e) {
                \Log::error('Featured image upload failed', ['error' => $e->getMessage()]);
                return response()->json([
                    'success' => false,
                    'message' => 'The featured image failed to upload.',
                    'errors' => ['featured_image' => ['Upload failed: ' . $e->getMessage()]]
                ], 422);
            }
        }

        // Handle gallery upload
        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $file) {
                $galleryPaths[] = $file->store('posts/gallery', 'public');
            }
            $validated['gallery'] = json_encode($galleryPaths);
        }

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Map post_content to content for database storage
        if (isset($validated['post_content'])) {
            $validated['content'] = $validated['post_content'];
            unset($validated['post_content']);
        }

        // Set admin_id
        $validated['admin_id'] = Auth::guard('admin')->id();

        // Set published_at if status is published and not set
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $post = Post::create($validated);

        // Attach tags
        if (!empty($validated['tags'])) {
            $post->tags()->attach($validated['tags']);
        }

        // AJAX response
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Post created successfully.',
                'redirect' => route('admin.posts.index')
            ]);
        }

        return redirect()->route('admin.posts.index')
                        ->with('success', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $post->load(['category', 'admin', 'tags', 'comments.replies']);
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = Category::active()->get();
        $tags = Tag::active()->get();
        $post->load('tags');
        return view('admin.posts.edit', compact('post', 'categories', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug,' . $post->id,
            'excerpt' => 'nullable|string|max:500',
            'post_content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published,scheduled',
            'featured' => 'boolean',
            'comments_enabled' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id'
        ]);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }

        // Handle gallery upload
        if ($request->hasFile('gallery')) {
            // Delete old gallery images
            if ($post->gallery) {
                $oldGallery = json_decode($post->gallery, true);
                foreach ($oldGallery as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            
            $galleryPaths = [];
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('posts/gallery', 'public');
            }
            $validated['gallery'] = json_encode($galleryPaths);
        }

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Map post_content to content for database storage
        if (isset($validated['post_content'])) {
            $validated['content'] = $validated['post_content'];
            unset($validated['post_content']);
        }

        // Set published_at if status is published and not set
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        // Sync tags
        if (isset($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        } else {
            $post->tags()->detach();
        }

        // AJAX response
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Post updated successfully.',
                'redirect' => route('admin.posts.index')
            ]);
        }

        return redirect()->route('admin.posts.index')
                        ->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Post $post)
    {
        // Delete featured image if exists
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        // Delete gallery images if exist
        if ($post->gallery) {
            $gallery = json_decode($post->gallery, true);
            foreach ($gallery as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        // Detach tags
        $post->tags()->detach();

        // Delete comments
        $post->comments()->delete();

        $post->delete();

        // AJAX response
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Post deleted successfully.',
                'redirect' => route('admin.posts.index')
            ]);
        }

        return redirect()->route('admin.posts.index')
                        ->with('success', 'Post deleted successfully.');
    }

    /**
     * Toggle post status
     */
    public function toggleStatus(Post $post)
    {
        $newStatus = $post->status === 'published' ? 'draft' : 'published';
        $post->update([
            'status' => $newStatus,
            'published_at' => $newStatus === 'published' ? now() : null
        ]);
        
        return response()->json([
            'success' => true,
            'message' => "Post {$newStatus} successfully.",
            'status' => $newStatus
        ]);
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Post $post)
    {
        $post->update(['featured' => !$post->featured]);
        
        $status = $post->featured ? 'featured' : 'unfeatured';
        return response()->json([
            'success' => true,
            'message' => "Post {$status} successfully.",
            'featured' => $post->featured
        ]);
    }

    /**
     * Duplicate a post
     */
    public function duplicate(Post $post)
    {
        $newPost = $post->replicate();
        $newPost->title = $post->title . ' (Copy)';
        $newPost->slug = Str::slug($newPost->title);
        $newPost->status = 'draft';
        $newPost->featured = false;
        $newPost->published_at = null;
        $newPost->save();

        // Duplicate tags relationship
        $newPost->tags()->sync($post->tags->pluck('id'));

        return redirect()->route('admin.posts.edit', $newPost)
                        ->with('success', 'Post duplicated successfully. Please review and update the details.');
    }

    /**
     * Handle bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:publish,draft,scheduled,feature,unfeature,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:posts,id'
        ]);

        $action = $request->action;
        $ids = $request->ids;
        $posts = Post::whereIn('id', $ids);

        switch ($action) {
            case 'publish':
                $posts->update([
                    'status' => 'published',
                    'published_at' => now()
                ]);
                $message = 'Posts published successfully';
                break;

            case 'draft':
                $posts->update([
                    'status' => 'draft',
                    'published_at' => null
                ]);
                $message = 'Posts moved to draft successfully';
                break;

            case 'scheduled':
                $posts->update(['status' => 'scheduled']);
                $message = 'Posts scheduled successfully';
                break;

            case 'feature':
                $posts->update(['featured' => true]);
                $message = 'Posts marked as featured successfully';
                break;

            case 'unfeature':
                $posts->update(['featured' => false]);
                $message = 'Posts removed from featured successfully';
                break;

            case 'delete':
                // Delete associated files and relationships
                foreach ($posts->get() as $post) {
                    // Delete featured image
                    if ($post->featured_image && Storage::disk('public')->exists($post->featured_image)) {
                        Storage::disk('public')->delete($post->featured_image);
                    }

                    // Delete gallery images
                    if ($post->gallery) {
                        foreach ($post->gallery as $image) {
                            if (Storage::disk('public')->exists($image)) {
                                Storage::disk('public')->delete($image);
                            }
                        }
                    }

                    // Delete tags and comments
                    $post->tags()->detach();
                    $post->comments()->delete();
                }
                
                $posts->delete();
                $message = 'Posts deleted successfully';
                break;
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }
}
