@extends('layouts.app')

@section('title', 'Our Portfolio - ' . setting('site_name', 'Geetee Management Services'))
@section('meta_description', setting('portfolio_meta_description', 'Explore our portfolio of successful projects and client achievements in tax preparation, business management, and more.'))

@section('content')

         <div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position pt-100" data-background="assets/img/breadcrumb/bg-6.jpg">
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 col-lg-7 col-md-10">
                     <div class="tp-breadcrumb-content mr-80">
                        <h2 class="tp-breadcrumb-title fw-600 fs-60 fs-xs-40 ls-m-3 tp-text-common-white lh-1">Our Portfolio</h2>
                        <div class="tp-breadcrumb-dvdr">
                           <ul>
                              <li><a href="{{ route('home') }}">Home</a></li>
                              <li class="dvdr">/</li>
                              <li>Portfolio</li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-breadcrumb-area-end -->

         <!-- tp-portfolio-area-start -->
         <div class="tp-portfolio-area fix pt-130 pb-110">
            <div class="container">
               <div class="row">
                  <div class="col-12">
                     <div class="tp-portfolio-title-wrap text-center mb-65">
                        <span class="tp-section-5-subtitle p-relative pl-10 fw-500 fs-16 tp-text-grey-1 mb-10 d-inline-block">Our Success Stories</span>
                        <h2 class="mb-20 fs-xl-40 fs-sm-36 wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.2s">Client <span class="text-italic fw-400 tp-ff-heading">achievements</span> & success</h2>
                        <p class="tp-text-grey-2 mb-0">Discover how we've helped our clients achieve their goals through our comprehensive business and personal services.</p>
                     </div>
                  </div>
               </div>
               
               <!-- Portfolio Filter -->
               <div class="row">
                  <div class="col-12">
                     <div class="tp-portfolio-filter-wrap mb-50">
                        <form method="GET" action="{{ route('portfolio.index') }}" class="tp-portfolio-filter-form">
                           <div class="row align-items-center">
                              <div class="col-lg-3 col-md-6 mb-3">
                                 <select name="service" class="form-select tp-portfolio-filter-select">
                                    <option value="">All Services</option>
                                    @foreach($services as $service)
                                       <option value="{{ $service->slug }}" {{ $selectedService === $service->slug ? 'selected' : '' }}>
                                          {{ $service->title }}
                                       </option>
                                    @endforeach
                                 </select>
                              </div>
                              
                              <div class="col-lg-3 col-md-6 mb-3">
                                 <select name="status" class="form-select tp-portfolio-filter-select">
                                    <option value="">All Status</option>
                                    @foreach($projectStatuses as $status)
                                       <option value="{{ $status }}" {{ $selectedStatus === $status ? 'selected' : '' }}>
                                          {{ ucfirst($status) }}
                                       </option>
                                    @endforeach
                                 </select>
                              </div>
                              <div class="col-lg-3 col-md-6 mb-3">
                                 <div class="tp-portfolio-filter-buttons">
                                    <button type="submit" class="tp-btn tp-btn-primary">Filter</button>
                                    <a href="{{ route('portfolio.index') }}" class="tp-btn tp-btn-outline ms-2">Clear</a>
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
               
               @if($services->count() > 0)
                  @foreach($services as $service)
                     <!-- Service Section -->
                     <div class="row mb-5">
                        <div class="col-12">
                           <div class="tp-portfolio-service-header mb-4">
                              <h3 class="tp-portfolio-service-title fs-28 fw-600 mb-2">{{ $service->title }}</h3>
                              <p class="tp-portfolio-service-description tp-text-grey-2 mb-0">{{ $service->short_description }}</p>
                           </div>
                        </div>
                     </div>
                     
                     <!-- Projects for this Service -->
                     <div class="row portfolio-grid mb-5">
                        @foreach($service->projects as $project)
                           <div class="col-xl-4 col-lg-6 col-md-6 portfolio-item">
                              <div class="tp-portfolio-wrap mb-40">
                                 <div class="tp-portfolio-thumb p-relative">
                                    @if($project->image_url)
                                       <img class="w-100" src="{{ $project->image_url }}" alt="{{ $project->title }}">
                                    @else
                                       <div class="tp-portfolio-placeholder d-flex align-items-center justify-content-center bg-light" style="height: 250px;">
                                          <i class="fa-solid fa-image fs-48 tp-text-grey-3"></i>
                                       </div>
                                    @endif
                                    <div class="tp-portfolio-overlay">
                                       <div class="tp-portfolio-content">
                                          <h4 class="tp-portfolio-title">{{ $project->title }}</h4>
                                          <p class="tp-portfolio-category">{{ $service->title }}</p>
                                          <div class="tp-portfolio-meta mb-3">
                                             <span class="tp-portfolio-type badge bg-primary me-2">{{ ucfirst($project->project_type) }}</span>
                                             <span class="tp-portfolio-status badge bg-{{ $project->status === 'completed' ? 'success' : ($project->status === 'active' ? 'info' : 'warning') }}">{{ ucfirst($project->status) }}</span>
                                          </div>
                                          @if($project->client_name)
                                             <p class="tp-portfolio-client mb-2"><strong>Client:</strong> {{ $project->client_name }}</p>
                                          @endif
                                          @if($project->budget)
                                             <p class="tp-portfolio-budget mb-2"><strong>Budget:</strong> ${{ number_format($project->budget, 2) }}</p>
                                          @endif
                                          @if($project->technologies && is_array($project->technologies))
                                             <div class="tp-portfolio-technologies mb-3">
                                                @foreach(array_slice($project->technologies, 0, 3) as $tech)
                                                   <span class="badge bg-secondary me-1 mb-1">{{ $tech }}</span>
                                                @endforeach
                                                @if(count($project->technologies) > 3)
                                                   <span class="badge bg-light text-dark">+{{ count($project->technologies) - 3 }} more</span>
                                                @endif
                                             </div>
                                          @endif
                                          <a href="{{ route('portfolio.show', $project->slug) }}" class="tp-portfolio-link">
                                             <i class="fa-regular fa-arrow-right"></i>
                                          </a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        @endforeach
                     </div>
                     
                     @if(!$loop->last)
                        <hr class="tp-portfolio-divider mb-5">
                     @endif
                  @endforeach
               @else
                  <div class="row">
                     <div class="col-12">
                        <div class="tp-portfolio-empty text-center py-5">
                           <i class="fa-solid fa-folder-open fs-64 tp-text-grey-3 mb-3"></i>
                           <h4 class="tp-text-grey-2 mb-3">No Projects Found</h4>
                           <p class="tp-text-grey-3 mb-4">
                              @if($selectedService || $selectedStatus)
                                 No projects match your current filter criteria. Try adjusting your filters or clearing them to see all projects.
                              @else
                                 We're currently working on adding our portfolio projects. Please check back soon!
                              @endif
                           </p>
                           @if($selectedService || $selectedStatus)
                              <a href="{{ route('portfolio') }}" class="tp-btn tp-btn-primary">View All Projects</a>
                           @endif
                        </div>
                     </div>
                  </div>
               @endif
               
              
            </div>
         </div>
         <!-- tp-portfolio-area-end -->
@include('partials.cta')


@endsection

@push('styles')
<style>
.tp-portfolio-filter-wrap {
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 30px;
    border-radius: 10px;
    margin-bottom: 50px;
}

.tp-portfolio-filter-select {
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 10px 15px;
    font-size: 14px;
    background: white;
}

.tp-portfolio-filter-select:focus {
    border-color: var(--tp-theme-primary);
    box-shadow: 0 0 0 0.2rem rgba(var(--tp-theme-primary-rgb), 0.25);
}

.tp-portfolio-service-header {
    border-bottom: 2px solid var(--tp-theme-primary);
    padding-bottom: 15px;
}

.tp-portfolio-service-title {
    color: var(--tp-theme-primary);
}

.tp-portfolio-divider {
    border: none;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--tp-theme-primary), transparent);
    margin: 50px 0;
}

.tp-portfolio-placeholder {
    background: #f8f9fa !important;
    border: 2px dashed #dee2e6;
}

.tp-portfolio-meta .badge {
    font-size: 11px;
    padding: 4px 8px;
}

.tp-portfolio-technologies .badge {
    font-size: 10px;
    padding: 3px 6px;
}

.tp-portfolio-empty {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 60px 20px;
}

.tp-btn-outline {
    background: transparent;
    border: 1px solid var(--tp-theme-primary);
    color: var(--tp-theme-primary);
    padding: 8px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
}

.tp-btn-outline:hover {
    background: var(--tp-theme-primary);
    color: white;
}

.tp-btn-primary {
    background: var(--tp-theme-primary);
    border: 1px solid var(--tp-theme-primary);
    color: white;
    padding: 8px 20px;
    border-radius: 5px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.tp-btn-primary:hover {
    background: var(--tp-theme-secondary);
    border-color: var(--tp-theme-secondary);
}

.filter-btn {
    background: transparent;
    border: 1px solid #e5e5e5;
    padding: 10px 20px;
    margin: 0 5px;
    border-radius: 25px;
    color: #666;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--tp-theme-primary);
    border-color: var(--tp-theme-primary);
    color: white;
}

.tp-portfolio-wrap {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
}

.tp-portfolio-thumb {
    position: relative;
    overflow: hidden;
}

.tp-portfolio-thumb img {
    transition: transform 0.3s ease;
}

.tp-portfolio-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(31, 49, 48, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.tp-portfolio-wrap:hover .tp-portfolio-overlay {
    opacity: 1;
}

.tp-portfolio-wrap:hover .tp-portfolio-thumb img {
    transform: scale(1.1);
}

.tp-portfolio-content {
    text-align: center;
    color: white;
}

.tp-portfolio-title {
    color: white;
    margin-bottom: 10px;
    font-size: 20px;
    font-weight: 600;
}

.tp-portfolio-category {
    color: var(--tp-theme-primary);
    margin-bottom: 20px;
    font-size: 14px;
}

.tp-portfolio-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 50px;
    height: 50px;
    background: var(--tp-theme-primary);
    color: white;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.tp-portfolio-link:hover {
    background: white;
    color: var(--tp-theme-primary);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            portfolioItems.forEach(item => {
                if (filter === '*' || item.classList.contains(filter.substring(1))) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endpush
