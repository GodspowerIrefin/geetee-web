<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Tag::withCount('posts');

        // Search functionality
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tags = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.tags.index', compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tags.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
            'slug' => 'nullable|string|max:255|unique:tags,slug',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'status' => 'required|boolean'
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        Tag::create($validated);

        return redirect()->route('admin.tags.index')
                        ->with('success', 'Tag created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag)
    {
        $tag->load('posts.category');
        return view('admin.tags.show', compact('tag'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $tag->id,
            'slug' => 'nullable|string|max:255|unique:tags,slug,' . $tag->id,
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'status' => 'required|boolean'
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $tag->update($validated);

        return redirect()->route('admin.tags.index')
                        ->with('success', 'Tag updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        // Detach from all posts
        $tag->posts()->detach();
        
        $tag->delete();

        return redirect()->route('admin.tags.index')
                        ->with('success', 'Tag deleted successfully.');
    }

    /**
     * Toggle tag status
     */
    public function toggleStatus(Tag $tag)
    {
        $tag->update(['status' => !$tag->status]);
        
        $status = $tag->status ? 'activated' : 'deactivated';
        return response()->json([
            'success' => true,
            'message' => "Tag {$status} successfully.",
            'status' => $tag->status
        ]);
    }

    /**
     * Handle bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'tags' => 'required|array',
            'tags.*' => 'exists:tags,id'
        ]);

        $tags = Tag::whereIn('id', $request->tags);
        $count = $tags->count();

        switch ($request->action) {
            case 'activate':
                $tags->update(['status' => true]);
                $message = "{$count} tags activated successfully.";
                break;

            case 'deactivate':
                $tags->update(['status' => false]);
                $message = "{$count} tags deactivated successfully.";
                break;

            case 'delete':
                // Detach from all posts before deleting
                $tagsToDelete = $tags->get();
                foreach ($tagsToDelete as $tag) {
                    $tag->posts()->detach();
                }

                $tags->delete();
                $message = "{$count} tags deleted successfully.";
                break;
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }
}
