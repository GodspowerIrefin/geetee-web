<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    private function makeUniqueSlug(string $baseSlug): string
    {
        $slug = $baseSlug;
        $suffix = 2;

        while (Service::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Service::with('categories');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $categoryId = $request->get('category');
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('service_categories.id', $categoryId);
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $statusParam = $request->get('status');
            $statusBool = $statusParam === 'active' ? true : ($statusParam === 'inactive' ? false : null);
            if (!is_null($statusBool)) {
                $query->where('status', $statusBool);
            }
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'sort_order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $services = $query->paginate(15)->withQueryString();
        $categories = ServiceCategory::active()->ordered()->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.services.partials.table', compact('services'))->render(),
                'pagination' => $services->links()->render()
            ]);
        }

        return view('admin.services.index', compact('services', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ServiceCategory::active()->ordered()->get();
        return view('admin.services.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:service_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'icon' => 'nullable|string|max:255',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
        ]);

        $categoryIds = isset($validated['category_ids']) ? array_values(array_filter($validated['category_ids'])) : [];
        unset($validated['category_ids']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('services', 'public');
        }

        // Convert features array to JSON
        if (isset($validated['features'])) {
            $validated['features'] = json_encode(array_filter($validated['features']));
        }

        // Convert status string to boolean
        if (isset($validated['status'])) {
            $validated['status'] = $validated['status'] === 'active';
        }

        $service = Service::create($validated);
        $service->categories()->sync($categoryIds);
        $service->update(['category_id' => $categoryIds[0] ?? null]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Service created successfully!',
                'redirect' => route('admin.services.index')
            ]);
        }

        return redirect()->route('admin.services.index')
                        ->with('success', 'Service created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return view('admin.services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        $service->load('categories');
        $categories = ServiceCategory::active()->ordered()->get();
        return view('admin.services.edit', compact('service', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:service_categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'icon' => 'nullable|string|max:255',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'status' => 'required|in:active,inactive',
            'sort_order' => 'nullable|integer|min:0',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
        ]);

        $categoryIds = isset($validated['category_ids']) ? array_values(array_filter($validated['category_ids'])) : [];
        unset($validated['category_ids']);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $validated['image'] = $request->file('image')->store('services', 'public');
        }

        // Convert features array to JSON
        if (isset($validated['features'])) {
            $validated['features'] = json_encode(array_filter($validated['features']));
        }

        // Convert status string to boolean
        if (isset($validated['status'])) {
            $validated['status'] = $validated['status'] === 'active';
        }

        $service->update($validated);
        $service->categories()->sync($categoryIds);
        $service->update(['category_id' => $categoryIds[0] ?? null]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Service updated successfully!',
                'redirect' => route('admin.services.index')
            ]);
        }

        return redirect()->route('admin.services.index')
                        ->with('success', 'Service updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        // Delete associated image
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Service deleted successfully!'
            ]);
        }

        return redirect()->route('admin.services.index')
                        ->with('success', 'Service deleted successfully!');
    }

    public function duplicate(Service $service)
    {
        $newService = $service->replicate();
        $newService->title = $service->title . ' (Copy)';
        $newService->slug = $this->makeUniqueSlug(Str::slug($newService->title));
        $newService->status = false;
        $newService->is_featured = false;
        $newService->save();
        $newService->categories()->sync($service->categories()->pluck('service_categories.id')->all());
        $newService->update(['category_id' => $newService->categories()->pluck('service_categories.id')->first()]);

        return redirect()->route('admin.services.edit', $newService)
            ->with('success', 'Service duplicated successfully. Please review and update the details.');
    }
}
