<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Faq;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $selectedCategorySlug = $request->get('category');

        $servicesQuery = Service::active()
            ->ordered()
            ->with('categories');

        if ($selectedCategorySlug) {
            $servicesQuery->whereHas('categories', function ($query) use ($selectedCategorySlug) {
                $query->where('slug', $selectedCategorySlug);
            });
        }

        $services = $servicesQuery->get();

        $categories = ServiceCategory::active()
            ->ordered()
            ->get();

        return view('services.index', [
            'services' => $services,
            'categories' => $categories,
            'selectedCategorySlug' => $selectedCategorySlug,
        ]);
    }

    /**
     * Display the specified service.
     */
    public function show($slug)
    {
        $service = Service::where('slug', $slug)->where('status', true)->firstOrFail();
        $faqs = Faq::active()->where('service_id', $service->id)->ordered()->get();

        // Load related published, quotable projects for this service
        $relatedProjects = \App\Models\Project::where('service_id', $service->id)
            ->published()
            ->where('status', '!=', 'cancelled')
            ->where('quotable', true)
            ->ordered()
            ->get();

        return view('services.show', compact('service', 'faqs', 'relatedProjects'));
    }

    /**
     * Display pricing/quotation view for a specific service.
     */
    public function quote(Service $service)
    {
        // Normalize features regardless of storage format
        $features = is_array($service->features)
            ? $service->features
            : (json_decode($service->features, true) ?? []);

        // Simple plan tiers; adjust pricing if base price exists
        $plans = [
            [
                'name' => 'Basic',
                'price' => $service->price ? number_format($service->price, 2) : null,
                'duration' => $service->duration ?? null,
                'features' => array_slice($features, 0, 5),
            ],
            [
                'name' => 'Standard',
                'price' => $service->price ? number_format($service->price * 1.5, 2) : null,
                'duration' => $service->duration ?? null,
                'features' => array_slice($features, 0, 7),
            ],
            [
                'name' => 'Premium',
                'price' => $service->price ? number_format($service->price * 2.5, 2) : null,
                'duration' => $service->duration ?? null,
                'features' => array_slice($features, 0, 9),
            ],
        ];

        return view('services.quote', compact('service', 'plans'));
    }
}
