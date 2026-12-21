<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Service;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio index page with projects grouped by services
     */
    public function index(Request $request)
    {
        // Get all active services with their published projects
        $services = Service::active()
            ->with(['projects' => function ($query) {
                $query->where('is_published', true)
                      ->where('status', '!=', 'cancelled')
                      ->where('quotable', false)
                      ->orderBy('sort_order', 'asc')
                      ->orderBy('created_at', 'desc');
            }])
            ->ordered()
            ->get();

        // Filter out services that have no published projects
        $services = $services->filter(function ($service) {
            return $service->projects->count() > 0;
        });

        // Get all published projects for filtering
        $allProjects = Project::where('is_published', true)
            ->where('status', '!=', 'cancelled')
            ->where('quotable', false)
            ->with('service')
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get filter parameters
        $selectedService = $request->get('service');
        $selectedType = $request->get('type');
        $selectedStatus = $request->get('status');

        // Apply filters if provided
        if ($selectedService || $selectedType || $selectedStatus) {
            $filteredProjects = $allProjects->filter(function ($project) use ($selectedService, $selectedType, $selectedStatus) {
                $matchesService = !$selectedService || ($project->service && $project->service->slug === $selectedService);
                $matchesType = !$selectedType || $project->project_type === $selectedType;
                $matchesStatus = !$selectedStatus || $project->status === $selectedStatus;
                
                return $matchesService && $matchesType && $matchesStatus;
            });
            
            // Group filtered projects by service
            $filteredServices = $filteredProjects->groupBy('service.slug')->map(function ($projects, $serviceSlug) use ($services) {
                $service = $services->firstWhere('slug', $serviceSlug);
                if ($service) {
                    $service->projects = $projects;
                    return $service;
                }
                return null;
            })->filter();
            
            $services = $filteredServices;
        }

        // Get unique project types and statuses for filter options
        $projectTypes = $allProjects->pluck('project_type')->unique()->filter()->sort();
        $projectStatuses = $allProjects->pluck('status')->unique()->filter()->sort();

        return view('portfolio.index', compact(
            'services', 
            'allProjects', 
            'projectTypes', 
            'projectStatuses',
            'selectedService',
            'selectedType',
            'selectedStatus'
        ));
    }

    /**
     * Display a specific project
     */
    public function show($slug)
    {
        $project = Project::where('slug', $slug)
            ->where('is_published', true)
            ->with('service')
            ->firstOrFail();

        // Get related projects from the same service
        $relatedProjects = Project::where('service_id', $project->service_id)
            ->where('id', '!=', $project->id)
            ->where('is_published', true)
            ->where('status', '!=', 'cancelled')
            ->orderBy('sort_order', 'asc')
            ->take(3)
            ->get();

        return view('portfolio.show', compact('project', 'relatedProjects'));
    }
}
