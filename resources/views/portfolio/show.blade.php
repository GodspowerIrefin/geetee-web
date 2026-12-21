@extends('layouts.app')

@section('title', $project->title . ' - Portfolio')
@section('meta_description', $project->short_description)

@section('content')
         <!-- tp-breadcrumb-area-start -->
         <div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position" data-background="assets/img/breadcrumb/breadcrumb-bg-1.jpg">
            <div class="container">
               <div class="row">
                  <div class="col-12">
                     <div class="tp-breadcrumb-content z-index">
                        <div class="tp-breadcrumb-list">
                           <span><a href="{{ route('home') }}">Home</a></span>
                           <span><a href="{{ route('portfolio.index') }}">Portfolio</a></span>
                           <span>{{ $project->title }}</span>
                        </div>
                        <h3 class="tp-breadcrumb-title">{{ $project->title }}</h3>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-breadcrumb-area-end -->

         <!-- tp-portfolio-details-area-start -->
         <div class="tp-portfolio-details-area pt-120 pb-90">
            <div class="container">
               <div class="row">
                  <div class="col-xl-8 col-lg-8">
                     <div class="tp-portfolio-details-wrapper">
                        <div class="tp-portfolio-details-thumb mb-40">
                           @if($project->image_url)
                              <img class="w-100" src="{{ $project->image_url }}" alt="{{ $project->title }}">
                           @else
                              <div class="tp-portfolio-placeholder d-flex align-items-center justify-content-center" style="height: 400px;">
                                 <div class="text-center">
                                    <i class="fa-regular fa-image fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Project Image</p>
                                 </div>
                              </div>
                           @endif
                        </div>
                        
                        <div class="tp-portfolio-details-content">
                           <h3 class="tp-portfolio-details-title mb-20">{{ $project->title }}</h3>
                           
                           <div class="tp-portfolio-details-text mb-40">
                              {!! $project->description !!}
                           </div>

                           @if($project->technologies)
                              <div class="tp-portfolio-details-technologies mb-40">
                                 <h4 class="mb-20">Technologies Used</h4>
                                 <div class="tp-portfolio-technologies">
                                    @foreach($project->technologies as $technology)
                                       <span class="badge bg-primary me-2 mb-2">{{ $technology }}</span>
                                    @endforeach
                                 </div>
                              </div>
                           @endif

                           @if($project->features)
                              <div class="tp-portfolio-details-features mb-40">
                                 <h4 class="mb-20">Key Features</h4>
                                 <ul class="tp-portfolio-features-list">
                                    @foreach($project->features as $feature)
                                       <li><i class="fa-regular fa-check text-success me-2"></i>{{ $feature }}</li>
                                    @endforeach
                                 </ul>
                              </div>
                           @endif

                           @if($project->challenges)
                              <div class="tp-portfolio-details-challenges mb-40">
                                 <h4 class="mb-20">Challenges & Solutions</h4>
                                 <div class="tp-portfolio-details-text">
                                    {!! $project->challenges !!}
                                 </div>
                              </div>
                           @endif

                           @if($project->results)
                              <div class="tp-portfolio-details-results mb-40">
                                 <h4 class="mb-20">Results & Outcomes</h4>
                                 <div class="tp-portfolio-details-text">
                                    {!! $project->results !!}
                                 </div>
                              </div>
                           @endif
                        </div>
                     </div>
                  </div>
                  
                  <div class="col-xl-4 col-lg-4">
                     <div class="tp-portfolio-details-sidebar">
                        <div class="tp-portfolio-details-info mb-40">
                           <h4 class="tp-portfolio-details-info-title mb-25">Project Information</h4>
                           <ul class="tp-portfolio-details-info-list">
                              @if($project->service)
                                 <li>
                                    <span class="tp-portfolio-details-info-label">Service:</span>
                                    <span class="tp-portfolio-details-info-value">{{ $project->service->name }}</span>
                                 </li>
                              @endif
                              
                              @if($project->client_name)
                                 <li>
                                    <span class="tp-portfolio-details-info-label">Client:</span>
                                    <span class="tp-portfolio-details-info-value">{{ $project->client_name }}</span>
                                 </li>
                              @endif
                              
                              @if($project->type)
                                 <li>
                                    <span class="tp-portfolio-details-info-label">Type:</span>
                                    <span class="tp-portfolio-details-info-value">{{ ucfirst($project->type) }}</span>
                                 </li>
                              @endif
                              
                              @if($project->status)
                                 <li>
                                    <span class="tp-portfolio-details-info-label">Status:</span>
                                    <span class="tp-portfolio-details-info-value">
                                       <span class="badge bg-{{ $project->status === 'completed' ? 'success' : ($project->status === 'in_progress' ? 'warning' : 'secondary') }}">
                                          {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                       </span>
                                    </span>
                                 </li>
                              @endif
                              
                              @if($project->budget)
                                 <li>
                                    <span class="tp-portfolio-details-info-label">Budget:</span>
                                    <span class="tp-portfolio-details-info-value">${{ number_format($project->budget) }}</span>
                                 </li>
                              @endif
                              
                              @if($project->start_date)
                                 <li>
                                    <span class="tp-portfolio-details-info-label">Start Date:</span>
                                    <span class="tp-portfolio-details-info-value">{{ $project->start_date->format('M d, Y') }}</span>
                                 </li>
                              @endif
                              
                              @if($project->end_date)
                                 <li>
                                    <span class="tp-portfolio-details-info-label">End Date:</span>
                                    <span class="tp-portfolio-details-info-value">{{ $project->end_date->format('M d, Y') }}</span>
                                 </li>
                              @endif
                           </ul>
                        </div>

                        @if($project->project_url)
                           <div class="tp-portfolio-details-link mb-40">
                              <a href="{{ $project->project_url }}" target="_blank" class="tp-btn-primary d-block text-center">
                                 <i class="fa-regular fa-external-link me-2"></i>
                                 View Live Project
                              </a>
                           </div>
                        @endif

                        <div class="tp-portfolio-details-cta">
                           <h4 class="mb-20">Interested in Similar Work?</h4>
                           <p class="mb-25">Let us help you achieve similar results for your business.</p>
                           <a href="{{ route('contact') }}" class="tp-btn-outline d-block text-center">
                              Get Started Today
                           </a>
                        </div>
                     </div>
                  </div>
               </div>

               @if($relatedProjects->count() > 0)
                  <div class="row mt-80">
                     <div class="col-12">
                        <div class="tp-portfolio-related">
                           <h3 class="tp-portfolio-related-title mb-40">Related Projects</h3>
                           <div class="row">
                              @foreach($relatedProjects as $relatedProject)
                                 <div class="col-xl-4 col-lg-6 col-md-6">
                                    <div class="tp-portfolio-wrap mb-40">
                                       <div class="tp-portfolio-thumb p-relative">
                                          @if($relatedProject->image_url)
                                             <img class="w-100" src="{{ $relatedProject->image_url }}" alt="{{ $relatedProject->title }}">
                                          @else
                                             <div class="tp-portfolio-placeholder d-flex align-items-center justify-content-center" style="height: 250px;">
                                                <div class="text-center">
                                                   <i class="fa-regular fa-image fa-2x text-muted mb-2"></i>
                                                   <p class="text-muted small">Project Image</p>
                                                </div>
                                             </div>
                                          @endif
                                          <div class="tp-portfolio-overlay">
                                             <div class="tp-portfolio-content">
                                                <h4 class="tp-portfolio-title">{{ $relatedProject->title }}</h4>
                                                <p class="tp-portfolio-category">{{ $relatedProject->service->name ?? 'General Services' }}</p>
                                                <a href="{{ route('portfolio.show', $relatedProject->slug) }}" class="tp-portfolio-link">
                                                   <i class="fa-regular fa-arrow-right"></i>
                                                </a>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              @endforeach
                           </div>
                        </div>
                     </div>
                  </div>
               @endif
            </div>
         </div>
         <!-- tp-portfolio-details-area-end -->

@endsection

@push('styles')
<style>
.tp-portfolio-details-info-list {
    list-style: none;
    padding: 0;
}

.tp-portfolio-details-info-list li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.tp-portfolio-details-info-list li:last-child {
    border-bottom: none;
}

.tp-portfolio-details-info-label {
    font-weight: 600;
    color: #333;
}

.tp-portfolio-details-info-value {
    color: #666;
}

.tp-portfolio-features-list {
    list-style: none;
    padding: 0;
}

.tp-portfolio-features-list li {
    padding: 5px 0;
}

.tp-portfolio-placeholder {
    background: #f8f9fa !important;
    border: 2px dashed #dee2e6;
    border-radius: 10px;
}

.tp-btn-primary {
    background: var(--tp-theme-primary);
    border: 1px solid var(--tp-theme-primary);
    color: white;
    padding: 12px 24px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.tp-btn-primary:hover {
    background: var(--tp-theme-secondary);
    border-color: var(--tp-theme-secondary);
    color: white;
}

.tp-btn-outline {
    background: transparent;
    border: 1px solid var(--tp-theme-primary);
    color: var(--tp-theme-primary);
    padding: 12px 24px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.tp-btn-outline:hover {
    background: var(--tp-theme-primary);
    color: white;
}

.tp-portfolio-technologies .badge {
    font-size: 12px;
    padding: 6px 12px;
}

.tp-portfolio-related-title {
    position: relative;
    padding-bottom: 15px;
}

.tp-portfolio-related-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: var(--tp-theme-primary);
}
</style>
@endpush