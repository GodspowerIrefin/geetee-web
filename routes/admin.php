<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\CertificationController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\QuoteRequestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "admin" middleware group.
|
*/

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes (not authenticated)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });

    // Authenticated admin routes
    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

        // Admin Management
        Route::resource('admins', AdminController::class);

        // Content Management
        Route::patch('posts/{post}/toggle-status', [PostController::class, 'toggleStatus'])->name('posts.toggle-status');
        Route::patch('posts/{post}/toggle-featured', [PostController::class, 'toggleFeatured'])->name('posts.toggle-featured');
        Route::post('posts/{post}/duplicate', [PostController::class, 'duplicate'])->name('posts.duplicate');
        Route::post('posts/bulk-action', [PostController::class, 'bulkAction'])->name('posts.bulk-action');
        Route::resource('posts', PostController::class);
        
        // Comments Management
        Route::resource('comments', CommentController::class);
        Route::patch('comments/{comment}/toggle-status', [CommentController::class, 'toggleStatus'])->name('comments.toggle-status');
        Route::post('comments/bulk-action', [CommentController::class, 'bulkAction'])->name('comments.bulk-action');
        
        // Categories Management
        Route::resource('categories', CategoryController::class);
        Route::patch('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
        Route::post('categories/bulk-action', [CategoryController::class, 'bulkAction'])->name('categories.bulk-action');
        
        // Tags Management
        Route::resource('tags', TagController::class);
        Route::patch('tags/{tag}/toggle-status', [TagController::class, 'toggleStatus'])->name('tags.toggle-status');
        Route::post('tags/bulk-action', [TagController::class, 'bulkAction'])->name('tags.bulk-action');
        Route::resource('events', EventController::class);
        Route::patch('events/{event}/toggle-status', [EventController::class, 'toggleStatus'])->name('events.toggle-status');
        Route::post('events/{event}/duplicate', [EventController::class, 'duplicate'])->name('events.duplicate');
        Route::post('events/bulk-action', [EventController::class, 'bulkAction'])->name('events.bulk-action');
        Route::resource('galleries', GalleryController::class);
        Route::post('galleries/batch-upload', [GalleryController::class, 'storeBatch'])->name('galleries.batch-upload');
        Route::resource('services', ServiceController::class);
        Route::post('services/{service}/duplicate', [ServiceController::class, 'duplicate'])->name('services.duplicate');
        
        // Service Categories Management
        Route::resource('service-categories', \App\Http\Controllers\Admin\ServiceCategoryController::class);
        Route::patch('service-categories/{serviceCategory}/toggle-status', [\App\Http\Controllers\Admin\ServiceCategoryController::class, 'toggleStatus'])->name('service-categories.toggle-status');
        
        Route::resource('newsletters', NewsletterController::class);
        Route::patch('newsletters/{newsletter}/toggle-status', [NewsletterController::class, 'toggleStatus'])->name('newsletters.toggle-status');
        Route::post('newsletters/{newsletter}/verify', [NewsletterController::class, 'verifySubscriber'])->name('newsletters.verify');
        Route::post('newsletters/bulk-action', [NewsletterController::class, 'bulkAction'])->name('newsletters.bulk-action');
        Route::get('newsletters/export', [NewsletterController::class, 'export'])->name('newsletters.export');
        Route::resource('contacts', ContactController::class);
        // Reply to contact
        Route::post('contacts/{contact}/reply', [ContactController::class, 'reply'])->name('contacts.reply');
        Route::post('contacts/{contact}/status', [ContactController::class, 'updateStatus'])->name('contacts.update-status');
        Route::post('contacts/{contact}/mark-read', [ContactController::class, 'markAsRead'])->name('contacts.mark-read');
        Route::post('contacts/{contact}/mark-unread', [ContactController::class, 'markAsUnread'])->name('contacts.mark-unread');
        Route::post('contacts/bulk-action', [ContactController::class, 'bulkAction'])->name('contacts.bulk-action');
        Route::get('contacts/export', [ContactController::class, 'export'])->name('contacts.export');
        
        // Partners Management
        Route::resource('partners', PartnerController::class);
        Route::patch('partners/{partner}/toggle-status', [PartnerController::class, 'toggleStatus'])->name('partners.toggle-status');
        Route::patch('partners/{partner}/toggle-featured', [PartnerController::class, 'toggleFeatured'])->name('partners.toggle-featured');
        Route::patch('partners/{partner}/toggle-approval', [PartnerController::class, 'toggleApproval'])->name('partners.toggle-approval');
        Route::post('partners/bulk-action', [PartnerController::class, 'bulkAction'])->name('partners.bulk-action');
        
        // Projects Management
    Route::resource('projects', ProjectController::class);
    Route::patch('projects/{project}/toggle-featured', [ProjectController::class, 'toggleFeatured'])->name('projects.toggle-featured');
    Route::patch('projects/{project}/toggle-published', [ProjectController::class, 'togglePublished'])->name('projects.toggle-published');
    Route::post('projects/bulk-action', [ProjectController::class, 'bulkAction'])->name('projects.bulk-action');

    // Team Management
    Route::resource('teams', TeamController::class);
    Route::patch('teams/{team}/toggle-featured', [TeamController::class, 'toggleFeatured'])->name('teams.toggle-featured');
    Route::patch('teams/{team}/toggle-active', [TeamController::class, 'toggleActive'])->name('teams.toggle-active');
    Route::post('teams/bulk-action', [TeamController::class, 'bulkAction'])->name('teams.bulk-action');

    // Client Management
    Route::resource('clients', ClientController::class);
    Route::patch('clients/{client}/toggle-featured', [ClientController::class, 'toggleFeatured'])->name('clients.toggle-featured');
    Route::patch('clients/{client}/toggle-status', [ClientController::class, 'toggleStatus'])->name('clients.toggle-status');
    Route::post('clients/bulk-action', [ClientController::class, 'bulkAction'])->name('clients.bulk-action');

    // Certification Management
    Route::resource('certifications', CertificationController::class);
    Route::patch('certifications/{certification}/toggle-status', [CertificationController::class, 'toggleStatus'])->name('certifications.toggle-status');
    Route::post('certifications/bulk-action', [CertificationController::class, 'bulkAction'])->name('certifications.bulk-action');

    // FAQ Management
    Route::resource('faqs', FaqController::class);
    Route::patch('faqs/{faq}/toggle-status', [FaqController::class, 'toggleStatus'])->name('faqs.toggle-status');
    Route::post('faqs/{faq}/duplicate', [FaqController::class, 'duplicate'])->name('faqs.duplicate');
    Route::post('faqs/bulk-action', [FaqController::class, 'bulkAction'])->name('faqs.bulk-action');

    // Testimonial Management
    Route::resource('testimonials', TestimonialController::class);
    Route::patch('testimonials/{testimonial}/toggle-status', [TestimonialController::class, 'toggleStatus'])->name('testimonials.toggle-status');
    Route::patch('testimonials/{testimonial}/toggle-featured', [TestimonialController::class, 'toggleFeatured'])->name('testimonials.toggle-featured');
    Route::post('testimonials/bulk-action', [TestimonialController::class, 'bulkAction'])->name('testimonials.bulk-action');
        
        // Registration Management
        Route::get('registrations/export', [\App\Http\Controllers\Admin\RegistrationController::class, 'export'])->name('registrations.export');
        Route::resource('registrations', \App\Http\Controllers\Admin\RegistrationController::class);
        Route::patch('registrations/{registration}/status', [\App\Http\Controllers\Admin\RegistrationController::class, 'updateStatus'])->name('registrations.update-status');
        Route::patch('registrations/{registration}/attendance', [\App\Http\Controllers\Admin\RegistrationController::class, 'updateAttendance'])->name('registrations.update-attendance');
        
        // Programs Management
        Route::resource('programs', ProgramController::class);
        Route::patch('programs/{program}/toggle-status', [ProgramController::class, 'toggleStatus'])->name('programs.toggle-status');
        Route::post('programs/{program}/duplicate', [ProgramController::class, 'duplicate'])->name('programs.duplicate');
        Route::post('programs/bulk-action', [ProgramController::class, 'bulkAction'])->name('programs.bulk-action');

        // Hero Slides Management
        Route::resource('hero-slides', HeroSlideController::class);
        Route::patch('hero-slides/{heroSlide}/toggle-status', [HeroSlideController::class, 'toggleStatus'])->name('hero-slides.toggle-status');
        Route::post('hero-slides/bulk-action', [HeroSlideController::class, 'bulkAction'])->name('hero-slides.bulk-action');

        // Settings Management
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [SettingsController::class, 'index'])->name('index');
            Route::post('/update', [SettingsController::class, 'update'])->name('update');
            Route::post('/initialize-defaults', [SettingsController::class, 'initializeDefaults'])->name('initialize-defaults');
            Route::post('/clear-cache', [SettingsController::class, 'clearCache'])->name('clear-cache');
            Route::get('/export', [SettingsController::class, 'export'])->name('export');
            Route::post('/import', [SettingsController::class, 'import'])->name('import');
            Route::get('/api', [SettingsController::class, 'getSettings'])->name('api');
            Route::post('/api/update', [SettingsController::class, 'updateSetting'])->name('api.update');
            
            // General Settings
            Route::get('/general', [SettingController::class, 'general'])->name('general');
            Route::put('/general', [SettingController::class, 'updateGeneral'])->name('general.update');
        });

        // Legacy Settings Routes (for backward compatibility)
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/general', [SettingsController::class, 'index'])->name('general');
            Route::get('/seo', [SettingsController::class, 'index'])->name('seo');
            Route::get('/contact', [SettingsController::class, 'index'])->name('contact');
            Route::get('/social', [SettingsController::class, 'index'])->name('social');
            Route::get('/smtp', [SettingsController::class, 'index'])->name('smtp');
            Route::get('/recaptcha', [SettingsController::class, 'index'])->name('recaptcha');
            Route::get('/newsletter', [SettingsController::class, 'index'])->name('newsletter');
        });

        // Quote Requests Management
        Route::get('quotes', [QuoteRequestController::class, 'index'])->name('quotes.index');
        Route::get('quotes/{quoteRequest}', [QuoteRequestController::class, 'show'])->name('quotes.show');
        Route::get('quotes/{quoteRequest}/download', [QuoteRequestController::class, 'download'])->name('quotes.download');
        Route::patch('quotes/{quoteRequest}', [QuoteRequestController::class, 'update'])->name('quotes.update');
        Route::delete('quotes/{quoteRequest}', [QuoteRequestController::class, 'destroy'])->name('quotes.destroy');
    });
});
