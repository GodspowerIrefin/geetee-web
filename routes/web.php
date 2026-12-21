<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectTypeController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\Admin\QuoteRequestController as AdminQuoteRequestController;

// Login redirect to admin panel
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// Test route
Route::get('/test', function () {
    return view('test');
})->name('test');

// Home page with posts and hero slides
Route::get('/', function () {
    // Get published posts with their relationships
    $posts = App\Models\Post::with(['category', 'admin', 'tags'])
        ->where('status', 'published')
        ->latest()
        ->take(3)
        ->get();
    
    // Get active hero slides ordered by sort_order
    $heroSlides = App\Models\HeroSlide::active()->ordered()->get();
    
    // Get random active gallery images for hero section (fallback)
    $heroImages = App\Models\Gallery::where('status', true)
        ->inRandomOrder()
        ->take(12)
        ->get();
    
    // Get active FAQs for homepage display
    $faqs = App\Models\Faq::active()->take(5)->get();
    
    return view('home', compact('posts', 'heroSlides', 'heroImages', 'faqs'));
})->name('home');



// Portfolio routes
Route::get('/portfolio', [App\Http\Controllers\PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{slug}', [App\Http\Controllers\PortfolioController::class, 'show'])->name('portfolio.show');

// Newsletter routes
Route::post('/newsletter/subscribe', [App\Http\Controllers\NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Resources routes
Route::get('/resources', function () {
    return view('resources.index');
})->name('resources');

Route::get('/resources/blog', function () {
    return redirect()->route('blog.index');
})->name('resources.blog');

Route::get('/resources/knowledgebase', function () {
    return view('resources.knowledgebase');
})->name('resources.knowledgebase');

// About Us routes with child menu items
Route::get('/about/brief', function () {
    return view('about.brief');
})->name('about.brief');

Route::get('/about/team', function () {
    return view('about.team');
})->name('about.team');

Route::get('/about/reviews', function () {
    return redirect()->route('testimonials.index');
})->name('about.reviews');

Route::get('/about/certifications', function () {
    $certifications = App\Models\Certification::where('status', true)
        ->orderBy('sort_order', 'asc')
        ->get();
    return view('about.certifications', compact('certifications'));
})->name('about.certifications');

// About routes
Route::get('/about', [App\Http\Controllers\AboutController::class, 'index'])->name('about');

Route::get('/philosophy', function () {
    return view('about.philosophy');
})->name('philosophy');

Route::get('/team', function () {
    return view('about.team');
})->name('team');

// Programs routes - Dynamic controller-based routes
Route::get('/programs', [App\Http\Controllers\ProgramController::class, 'index'])->name('programs.index');
Route::get('/programs/{slug}', [App\Http\Controllers\ProgramController::class, 'show'])->name('programs.show');

// Alias route for backward compatibility
Route::get('/programs-alt', [App\Http\Controllers\ProgramController::class, 'index'])->name('programs');

// Legacy individual program routes (kept for backward compatibility)
Route::get('/programs/leadership', function () {
    return view('programs.leadership');
})->name('programs.leadership');

Route::get('/programs/relationship', function () {
    return view('programs.relationship');
})->name('programs.relationship');

Route::get('/programs/family', function () {
    return view('programs.family');
})->name('programs.family');

Route::get('/programs/fatherhood', function () {
    return view('programs.fatherhood');
})->name('programs.fatherhood');

Route::get('/programs/education', function () {
    return view('programs.education');
})->name('programs.education');

Route::get('/programs/outreach', function () {
    return view('programs.outreach');
})->name('programs.outreach');

// Resources routes
// Blog Routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/blog/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/tag/{slug}', [BlogController::class, 'tag'])->name('blog.tag');
Route::get('/blog/search', [BlogController::class, 'search'])->name('blog.search');

// Typeahead suggestions across the site
Route::get('/search/suggest', [SearchController::class, 'suggest'])->name('search.suggest');

// Legacy routes for backward compatibility
Route::get('/blog/details', function () {
    return redirect()->route('blog.index');
});

Route::get('/blog-details', function () {
    return redirect()->route('blog.index');
});

// FAQ and Testimonial CRUD routes
Route::resource('faqs', App\Http\Controllers\FaqController::class);
Route::get('/faqs/category/{category}', [App\Http\Controllers\FaqController::class, 'getByCategory'])->name('faqs.category');

Route::resource('testimonials', App\Http\Controllers\TestimonialController::class);
Route::get('/testimonials/featured', [App\Http\Controllers\TestimonialController::class, 'getFeatured'])->name('testimonials.featured');

Route::get('/events', function () {
    return view('events');
})->name('events');

// Events submenu routes
Route::get('/events/upcoming', function () {
    return view('events.upcoming');
})->name('events.upcoming');

Route::get('/events/past', function () {
    return view('events.past');
})->name('events.past');

Route::get('/gallery', [App\Http\Controllers\GalleryController::class, 'index'])->name('gallery');
Route::get('/gallery/load-more', [App\Http\Controllers\GalleryController::class, 'loadMore'])->name('gallery.load-more');

// Enrollment and Partnership
Route::get('/enrollment', function () {
    return view('enrollment');
})->name('enrollment');





Route::get('/partnership', function () {
    return view('partnership');
})->name('partnership');
Route::post('/partnership', [App\Http\Controllers\PartnerInterestController::class, 'store'])->name('partnership.store');

// Contact
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

// Impact Areas
Route::get('/impact/leadership', function () {
    return view('impact.leadership');
})->name('impact.leadership');

Route::get('/impact/family', function () {
    return view('impact.family');
})->name('impact.family');

Route::get('/impact/community', function () {
    return view('impact.community');
})->name('impact.community');

Route::get('/impact/education', function () {
    return view('impact.education');
})->name('impact.education');

Route::get('/impact/youth', function () {
    return view('impact.youth');
})->name('impact.youth');

Route::get('/impact/women', function () {
    return view('impact.women');
})->name('impact.women');

// Additional Program Routes - Dynamic Program Display
Route::get('/leadership-development', function () {
    $program = \App\Models\Program::where('title', 'LIKE', '%Leadership Development%')->active()->first();
    return view('programs.leadership-development', compact('program'));
})->name('leadership-development');

Route::get('/relationship-education', function () {
    $program = \App\Models\Program::where('title', 'LIKE', '%Relationship Education%')->active()->first();
    return view('programs.relationship-education', compact('program'));
})->name('relationship-education');

Route::get('/manhood-fatherhood', function () {
    $program = \App\Models\Program::where('title', 'LIKE', '%Manhood%')->orWhere('title', 'LIKE', '%Fatherhood%')->active()->first();
    return view('programs.manhood-fatherhood', compact('program'));
})->name('manhood-fatherhood');

Route::get('/values-education', function () {
    $program = \App\Models\Program::where('title', 'LIKE', '%Values Education%')->active()->first();
    return view('programs.values-education', compact('program'));
})->name('values-education');

Route::get('/character-development', function () {
    $program = \App\Models\Program::where('title', 'LIKE', '%Character Development%')->active()->first();
    return view('programs.character-development', compact('program'));
})->name('character-development');

Route::get('/community-outreach', function () {
    $program = \App\Models\Program::where('title', 'LIKE', '%Community Outreach%')->active()->first();
    return view('programs.community-outreach', compact('program'));
})->name('community-outreach');

Route::get('/youth-programs', function () {
    $program = \App\Models\Program::where('title', 'LIKE', '%Youth%')->active()->first();
    return view('programs.youth-programs', compact('program'));
})->name('youth-programs');

Route::get('/family-life', function () {
    return view('programs.family-life');
})->name('family-life');

Route::get('/mentorship', function () {
    return view('programs.mentorship');
})->name('mentorship');

Route::get('/workshops', function () {
    return view('programs.workshops');
})->name('workshops');

Route::get('/certification', function () {
    return view('programs.certification');
})->name('certification');

Route::get('/apply', function () {
    return view('programs.apply');
})->name('apply');

Route::get('/scholarships', function () {
    return view('programs.scholarships');
})->name('scholarships');

Route::get('/success-stories', function () {
    return view('programs.success-stories');
})->name('success-stories');

// Legacy FAQ route - redirect to new FAQ index
Route::get('/faq', function () {
    return redirect()->route('faqs.index');
})->name('faq');

Route::get('/program-calendar', function () {
    return view('programs.program-calendar');
})->name('program-calendar');

Route::get('/impact-areas', function () {
    return view('programs.impact-areas');
})->name('impact-areas');

Route::get('/community-partnerships', function () {
    return view('programs.community-partnerships');
})->name('community-partnerships');

Route::get('/consultation', function () {
    return view('programs.consultation');
})->name('consultation');

// Missing routes from header and footer - Dynamic Program Display
Route::get('/mentorship-programs', function () {
    $program = \App\Models\Program::where('title', 'LIKE', '%Mentorship%')->active()->first();
    return view('programs.mentorship-programs', compact('program'));
})->name('mentorship-programs');

Route::get('/workshops-seminars', function () {
    $program = \App\Models\Program::where('title', 'LIKE', '%Workshops%')->orWhere('title', 'LIKE', '%Seminars%')->active()->first();
    return view('programs.workshops-seminars', compact('program'));
})->name('workshops-seminars');

Route::get('/education-impact', function () {
    return view('impact.education-impact');
})->name('education-impact');

// Settings Demo (for development/testing)
Route::get('/settings-demo', function () {
    return view('settings-demo');
})->name('settings-demo');

Route::get('/community-development', function () {
    return view('impact.community-development');
})->name('community-development');

Route::get('/family-strengthening', function () {
    return view('impact.family-strengthening');
})->name('family-strengthening');

Route::get('/youth-empowerment', function () {
    return view('impact.youth-empowerment');
})->name('youth-empowerment');

Route::get('/leadership-training', function () {
    return view('impact.leadership-training');
})->name('leadership-training');

Route::get('/character-building', function () {
    return view('impact.character-building');
})->name('character-building');

Route::get('/careers', function () {
    return view('careers');
})->name('careers');

Route::get('/partners', function () {
    $featuredPartners = \App\Models\Partner::active()->featured()->orderBy('sort_order')->get();
    $allPartners = \App\Models\Partner::active()->orderBy('sort_order')->get();
    $partners = \App\Models\Partner::active()->get();
    
    return view('partners', compact('partners', 'featuredPartners', 'allPartners'));
})->name('partners');

Route::post('/partner-interest', [\App\Http\Controllers\PartnerInterestController::class, 'store'])->name('partner.interest.store');

Route::get('/terms', [App\Http\Controllers\LegalController::class, 'terms'])->name('terms');

Route::get('/privacy', [App\Http\Controllers\LegalController::class, 'privacy'])->name('privacy');

Route::get('/cookies', [App\Http\Controllers\LegalController::class, 'cookies'])->name('cookies');

// Add missing disclaimer route
Route::get('/disclaimer', function () {
    return view('legal.disclaimer');
})->name('disclaimer');

Route::get('/mission-vision', function () {
    return view('about.mission-vision');
})->name('mission-vision');

Route::get('/leadership-team', function () {
    return view('about.leadership-team');
})->name('leadership-team');

Route::get('/core-values', function () {
    return view('about.core-values');
})->name('core-values');

Route::get('/impact-stories', function () {
    return view('impact-stories');
})->name('impact-stories');

Route::get('/why-choose-us', function () {
    return view('about.why-choose-us');
})->name('why-choose-us');

Route::get('/awards', function () {
    return view('awards');
})->name('awards');

Route::get('/blog-list', function () {
    return view('blog.list');
})->name('blog-list');

Route::get('/blog-grid', function () {
    return view('blog.grid');
})->name('blog-grid');

Route::get('/blog-grid-two', function () {
    return view('blog.grid-two');
})->name('blog-grid-two');

Route::get('/blog-grid-four', function () {
    return view('blog.grid-four');
})->name('blog-grid-four');

Route::get('/blog-masonry', function () {
    return view('blog.masonry');
})->name('blog-masonry');

// Registration routes
Route::get('/registration', [\App\Http\Controllers\RegistrationController::class, 'index'])->name('registration.index');
Route::post('/registration', [\App\Http\Controllers\RegistrationController::class, 'store'])->name('registration.store');
Route::get('/registration/success', [\App\Http\Controllers\RegistrationController::class, 'success'])->name('registration.success');
Route::get('/registration/bank-transfer', [\App\Http\Controllers\RegistrationController::class, 'bankTransfer'])->name('registration.bank-transfer');

// Authentication routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Newsletter routes
Route::post('/newsletter/subscribe', [\App\Http\Controllers\NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::post('/newsletter/unsubscribe', [\App\Http\Controllers\NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');
Route::get('/newsletter/status', [\App\Http\Controllers\NewsletterController::class, 'status'])->name('newsletter.status');

// Services routes
Route::get('/services', [App\Http\Controllers\ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [App\Http\Controllers\ServiceController::class, 'show'])->name('services.show');

// Service quotation/pricing route
Route::get('/services/{service}/quote', [App\Http\Controllers\ServiceController::class, 'quote'])->name('services.quote');

// Projects quotation page
Route::get('/projects/quote', [QuoteController::class, 'projectQuote'])->name('project.quote');
Route::post('/projects/quote', [QuoteController::class, 'submitProjectQuote'])->name('project.quote.submit');




// Team page route
Route::get('/team', function () {
    return view('team.index');
})->name('team');

// Service Routes - Missing routes from footer navigation
Route::get('/tax-preparation', function () {
    return view('services.tax-preparation');
})->name('tax-preparation');



Route::get('/notary-services', function () {
    return view('services.notary-services');
})->name('notary-services');


Route::get('/photography', function () {
    return view('services.photography');
})->name('photography');

Route::get('/copy-print-scan', function () {
    return view('services.copy-print-scan');
})->name('copy-print-scan');

Route::get('/fbi-fingerprinting', function () {
    return view('services.fbi-fingerprinting');
})->name('fbi-fingerprinting');

Route::get('/life-insurance', function () {
    return view('services.life-insurance');
})->name('life-insurance');

Route::get('/tag-title-services', function () {
    return view('services.tag-title-services');
})->name('tag-title-services');

// Support Area Routes - Missing routes from footer navigation
Route::get('/individual-tax-help', function () {
    return view('services.individual-tax-help');
})->name('individual-tax-help');

Route::get('/business-tax-services', function () {
    return view('services.business-tax-services');
})->name('business-tax-services');

Route::get('/visa-applications', function () {
    return view('services.visa-applications');
})->name('visa-applications');

Route::get('/citizenship-assistance', function () {
    return view('services.citizenship-assistance');
})->name('citizenship-assistance');

Route::get('/document-translation', function () {
    return view('services.document-translation');
})->name('document-translation');

Route::get('/legal-document-prep', function () {
    return view('services.legal-document-prep');
})->name('legal-document-prep');

// Note: Admin routes are now handled in routes/admin.php
// This prevents conflicts with the proper admin authentication system

// Project Type Management Routes
Route::resource('project-types', ProjectTypeController::class);

// XML Sitemap
Route::get('/sitemap.xml', function () {
    $sitemap = new \DOMDocument('1.0', 'UTF-8');
    $urlset = $sitemap->createElement('urlset');
    $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
    $sitemap->appendChild($urlset);

    $baseUrls = [
        route('home'),
        route('about'),
        route('programs.index'),
        route('portfolio'),
        route('blog.index'),
        route('contact'),
        route('gallery'),
    ];

    foreach ($baseUrls as $u) {
        $url = $sitemap->createElement('url');
        $url->appendChild($sitemap->createElement('loc', $u));
        $url->appendChild($sitemap->createElement('priority', '0.8'));
        $url->appendChild($sitemap->createElement('changefreq', 'weekly'));
        $url->appendChild($sitemap->createElement('lastmod', now()->toISOString()));
        $urlset->appendChild($url);
    }

    // Dynamic blog posts
    foreach (\App\Models\Post::where('status', 'published')->get() as $post) {
        $url = $sitemap->createElement('url');
        $url->appendChild($sitemap->createElement('loc', route('blog.show', $post->slug)));
        $url->appendChild($sitemap->createElement('priority', '0.6'));
        $url->appendChild($sitemap->createElement('changefreq', 'monthly'));
        $url->appendChild($sitemap->createElement('lastmod', optional($post->updated_at)->toISOString() ?? now()->toISOString()));
        $urlset->appendChild($url);
    }

    return response($sitemap->saveXML(), 200)->header('Content-Type', 'application/xml');
})->name('sitemap');
