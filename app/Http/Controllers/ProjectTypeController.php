<?php

namespace App\Http\Controllers;

use App\Models\ProjectType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectTypeController extends Controller
{
    /**
     * Display a listing of the project types.
     */
    public function index()
    {
        $projectTypes = ProjectType::ordered()->paginate(15);
        return view('project-types.index', compact('projectTypes'));
    }

    /**
     * Show the form for creating a new project type.
     */
    public function create()
    {
        return view('project-types.create');
    }

    /**
     * Store a newly created project type in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'icon' => 'nullable|string|max:255',
            'status' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['status'] = $request->has('status');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        ProjectType::create($validated);

        return redirect()->route('project-types.index')
            ->with('success', 'Project type created successfully.');
    }

    /**
     * Display the specified project type.
     */
    public function show(ProjectType $projectType)
    {
        $projectType->load('projects');
        return view('project-types.show', compact('projectType'));
    }

    /**
     * Show the form for editing the specified project type.
     */
    public function edit(ProjectType $projectType)
    {
        return view('project-types.edit', compact('projectType'));
    }

    /**
     * Update the specified project type in storage.
     */
    public function update(Request $request, ProjectType $projectType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'icon' => 'nullable|string|max:255',
            'status' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['status'] = $request->has('status');
        $validated['sort_order'] = $validated['sort_order'] ?? $projectType->sort_order;

        $projectType->update($validated);

        return redirect()->route('project-types.index')
            ->with('success', 'Project type updated successfully.');
    }

    /**
     * Remove the specified project type from storage.
     */
    public function destroy(ProjectType $projectType)
    {
        $projectType->delete();

        return redirect()->route('project-types.index')
            ->with('success', 'Project type deleted successfully.');
    }
}