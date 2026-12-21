@extends('layouts.app')

@section('title', $program->title . ' - CKLS')

@section('content')

<div class="rts-service-banner-area gradient-bg-pricing position-relative">
    <div class="container">
        <div class="row d-flex align-items-center">
            <div class="col-lg-7 mb_md--30 mb_sm--30">
                <div class="service-banner-content-wrapper">
                    <div class="bread-plug wow fadeInUp" data-wow-offset="120" data-wow-delay=".2s">
                        <a href="{{ route('home') }}">Home</a>
                        <i class="fa-regular fa-chevron-right"></i>
                        <a href="{{ route('programs.index') }}">Programs</a>
                        <i class="fa-regular fa-chevron-right"></i>
                        <a class="current" href="#">{{ $program->title }}</a>
                    </div>
                    <h1 class="title wow fadeInUp" data-wow-offset="120" data-wow-delay=".4s">{{ $program->title }}</h1>
                    @if($program->short_description)
                        <p class="disc wow fadeInUp" data-wow-offset="120" data-wow-delay=".6s">
                            {{ $program->short_description }}
                        </p>
                    @endif
                </div>
            </div>
            <div class="col-lg-5">
                <div class="thumbnail-bannr-service-right jarallax">
                    @if($program->image)
                        <img class="jarallax-img" src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->title }}">
                    @else
                        <img class="jarallax-img" src="{{ asset('assets/images/service/01.webp') }}" alt="{{ $program->title }}">
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="shape-area-start">
        
        <img src="{{ asset('assets/images/banner/07.png') }}" alt="service-banner-shape" class="two wow move-left">
    </div>
</div>

<div class="rts-section-gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="program-main-content">
                    <div class="program-meta-info mb--40">
                        <div class="program-badges">
                            @if($program->duration)
                                <span class="rts-badge primary">
                                    <i class="fa-regular fa-clock"></i> {{ $program->duration }}
                                </span>
                            @endif
                            
                            @if($program->max_participants)
                                <span class="rts-badge secondary">
                                    <i class="fa-regular fa-users"></i> Max {{ $program->max_participants }} participants
                                </span>
                            @endif
                            
                            @if($program->level)
                                <span class="rts-badge info">
                                    <i class="fa-regular fa-level-up-alt"></i> {{ ucfirst($program->level) }} Level
                                </span>
                            @endif
                            
                            @if($program->price)
                                <span class="rts-badge warning">
                                    <i class="fa-regular fa-dollar-sign"></i> ${{ number_format($program->price, 2) }}
                                </span>
                            @else
                                <span class="rts-badge success">
                                    <i class="fa-regular fa-gift"></i> Free
                                </span>
                            @endif
                            
                            <span class="rts-badge {{ $program->status === 'upcoming' ? 'warning' : ($program->status === 'ongoing' ? 'success' : 'secondary') }}">
                                <i class="fa-regular fa-{{ $program->status === 'upcoming' ? 'calendar' : ($program->status === 'ongoing' ? 'play-circle' : 'check-circle') }}"></i>
                                {{ ucfirst($program->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="program-description-area mb--40">
                        <h3 class="rts-section-title">Program Description</h3>
                        <div class="program-description-content">
                            <p>{!! nl2br(e($program->description)) !!}</p>
                        </div>
                    </div>

                    @if($program->objectives)
                    <div class="program-objectives-area mb--40">
                        <h3 class="rts-section-title">Learning Objectives</h3>
                        <div class="program-objectives-content">
                            <p>{!! nl2br(e($program->objectives)) !!}</p>
                        </div>
                    </div>
                    @endif

                    @if($program->requirements)
                    <div class="program-requirements-area mb--40">
                        <h3 class="rts-section-title">Requirements</h3>
                        <div class="program-requirements-content">
                            <p>{!! nl2br(e($program->requirements)) !!}</p>
                        </div>
                    </div>
                    @endif

                    @if($program->schedule && is_array($program->schedule))
                    <div class="program-schedule mb-6">
                        <h3 class="text-xl font-semibold mb-3">Schedule</h3>
                        <div class="schedule-info bg-gray-50 p-4 rounded-lg">
                            @if(isset($program->schedule['days']))
                                <p class="mb-2"><strong>Days:</strong> 
                                    @if(is_array($program->schedule['days']))
                                        {{ implode(', ', $program->schedule['days']) }}
                                    @else
                                        {{ $program->schedule['days'] }}
                                    @endif
                                </p>
                            @endif
                            @if(isset($program->schedule['time']))
                                <p class="mb-2"><strong>Time:</strong> {{ $program->schedule['time'] }}</p>
                            @endif
                            @if(isset($program->schedule['duration']))
                                <p class="mb-0"><strong>Duration:</strong> {{ $program->schedule['duration'] }}</p>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if($program->curriculum)
                    <div class="program-curriculum mb-6">
                        <h3 class="text-xl font-semibold mb-3">Curriculum</h3>
                        <div class="text-gray-700 leading-relaxed">
                            {!! nl2br(e($program->curriculum)) !!}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                <div class="program-sidebar-area">
                    <!-- Program Info Card -->
                    <div class="rts-single-wized program-info-widget">
                        <div class="wized-header">
                            <h5 class="title">Program Information</h5>
                        </div>
                        <div class="wized-body">
                            @if($program->instructor)
                            <div class="program-info-item">
                                <span class="info-label">Instructor:</span>
                                <span class="info-value">{{ $program->instructor }}</span>
                            </div>
                            @endif

                            @if($program->location)
                            <div class="program-info-item">
                                <span class="info-label">Location:</span>
                                <span class="info-value">{{ $program->location }}</span>
                            </div>
                            @endif

                            <div class="program-info-item">
                                <span class="info-label">Format:</span>
                                <span class="info-value">
                                    <i class="fa-regular fa-{{ $program->is_online ? 'laptop' : 'map-marker-alt' }}"></i>
                                    {{ $program->is_online ? 'Online' : 'In-Person' }}
                                </span>
                            </div>

                            @if($program->start_date)
                            <div class="program-info-item">
                                <span class="info-label">Start Date:</span>
                                <span class="info-value">{{ $program->start_date->format('M d, Y') }}</span>
                            </div>
                            @endif

                            @if($program->end_date)
                            <div class="program-info-item">
                                <span class="info-label">End Date:</span>
                                <span class="info-value">{{ $program->end_date->format('M d, Y') }}</span>
                            </div>
                            @endif

                            @if($program->registration_deadline)
                            <div class="program-info-item">
                                <span class="info-label">Registration Deadline:</span>
                                <span class="info-value">{{ $program->registration_deadline->format('M d, Y') }}</span>
                            </div>
                            @endif

                            <div class="program-info-item">
                                <span class="info-label">Status:</span>
                                <span class="rts-badge {{ $program->status === 'upcoming' ? 'warning' : ($program->status === 'ongoing' ? 'success' : 'secondary') }}">
                                    {{ ucfirst($program->status) }}
                                </span>
                            </div>

                            <!-- Enrollment Button -->
                            <div class="enrollment-action-area mt--30">
                                @if($program->status === 'upcoming' || $program->status === 'ongoing')
                                    <a href="{{ route('contact') }}?program={{ $program->slug }}" class="rts-btn btn-primary">
                                        Enroll Now
                                    </a>
                                @endif
                                <a href="{{ route('contact') }}?program={{ $program->slug }}" class="rts-btn btn-secondary mt--10">
                                   Get More Info
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Related Programs -->
                    @if($relatedPrograms->count() > 0)
                    <div class="rts-single-wized related-programs-widget mt--30">
                        <div class="wized-header">
                            <h5 class="title">Related Programs</h5>
                        </div>
                        <div class="wized-body">
                            <div class="related-programs-list">
                                @foreach($relatedPrograms as $relatedProgram)
                                    <div class="single-related-program">
                                        <a href="{{ route('programs.show', $relatedProgram->slug) }}" class="program-link">
                                            <h6 class="program-title">{{ $relatedProgram->title }}</h6>
                                            <p class="program-excerpt">{{ Str::limit($relatedProgram->short_description ?? $relatedProgram->description, 80) }}</p>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="view-all-programs mt--20">
                                <a href="{{ route('programs.index') }}" class="rts-btn btn-secondary">
                                   View All Programs
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="rts-cta-area-start gradient-bg-pricing ptb--80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="cta-content-wrapper text-center">
                    <h2 class="title wow fadeInUp" data-wow-offset="120" data-wow-delay=".2s">Ready to Join {{ $program->title }}?</h2>
                    <p class="disc wow fadeInUp" data-wow-offset="120" data-wow-delay=".4s">Take the next step in your personal development journey.</p>
                    <div class="button-group d-flex justify-content-center gap-3 flex-wrap wow fadeInUp" data-wow-offset="120" data-wow-delay=".6s">
                        <a href="{{ route('contact') }}?program={{ $program->slug }}" class="rts-btn btn-primary">Enroll Now</a>
                        <a href="{{ route('programs.index') }}" class="rts-btn btn-secondary">Browse More Programs</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.program-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.rts-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
}

.rts-badge.primary {
    background: #007bff;
    color: white;
}

.rts-badge.secondary {
    background: #6c757d;
    color: white;
}

.rts-badge.success {
    background: #28a745;
    color: white;
}

.rts-badge.warning {
    background: #ffc107;
    color: #212529;
}

.rts-badge.info {
    background: #17a2b8;
    color: white;
}

.program-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.program-info-item:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 600;
    color: #333;
}

.info-value {
    color: #666;
    display: flex;
    align-items: center;
    gap: 5px;
}

.enrollment-action-area {
    text-align: center;
}

.enrollment-action-area .rts-btn {
    width: 100%;
    margin-bottom: 10px;
}

.single-related-program {
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.single-related-program:last-child {
    border-bottom: none;
}

.program-link {
    text-decoration: none;
    color: inherit;
}

.program-link:hover {
    color: #007bff;
}

.program-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 5px;
    color: #333;
}

.program-excerpt {
    font-size: 14px;
    color: #666;
    margin: 0;
    line-height: 1.4;
}

.view-all-programs {
    text-align: center;
}

.view-all-programs .rts-btn {
    width: 100%;
}

@media (max-width: 768px) {
    .program-badges {
        justify-content: center;
    }
    
    .program-info-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
}
</style>

@endsection