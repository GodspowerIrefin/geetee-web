@extends('layouts.app')

@section('content')
    <div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position pt-100" data-background="{{ asset('assets/img/breadcrumb/bg-14.jpg') }}">
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 col-lg-7 col-md-10">
                     <div class="tp-breadcrumb-content mr-80">
                        <h2 class="tp-breadcrumb-title fw-600 fs-60 fs-xs-40 ls-m-3 tp-text-common-white lh-1">Get A Quote</h2>
                        <div class="tp-breadcrumb-dvdr">
                           <ul>
                              <li><a href="index.html">Home</a></li>
                              <li class="dvdr">/</li>
                              <li>Get A Quote</li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
    <!-- Projects Selection & Form -->
    <section class="tp-bg-common-white pt-60 pb-100">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <style>
                .project-card {
                    border: 1px solid #e5e7eb;
                    border-radius: 8px;
                    padding: 14px 12px;
                    transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease, background-color 0.15s ease;
                    cursor: pointer;
                }
                .project-card:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
                    border-color: #cfd8dc;
                }
                .project-card.selected {
                    border-color: #1F3130; /* theme dark */
                    background-color: #f7fafc;
                    box-shadow: 0 8px 20px rgba(31,49,48,0.12);
                }
                .project-card .badge { margin-right: 6px; }
                .project-card .form-check { pointer-events: none; }
                /* Ensure form fields have borders for legibility */
                .form-control,
                .tp-input,
                .tp-textarea,
                input[type="text"],
                input[type="email"],
                input[type="tel"],
                textarea,
                select {
                    border: 1px solid #d1d5db !important;
                    border-radius: 6px !important;
                    background-color: #fff;
                }
                .form-control:focus,
                .tp-input:focus,
                .tp-textarea:focus,
                textarea:focus,
                select:focus,
                input[type="text"]:focus,
                input[type="email"]:focus,
                input[type="tel"]:focus {
                    outline: none;
                    border-color: #1F3130 !important;
                    box-shadow: 0 0 0 3px rgba(31,49,48,0.12);
                }
                /* Equal-height columns and scrollable services card */
                .services-card .card-body { overflow-y: auto; }
                .card.h-100 { height: 100%; }
            </style>

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-7">
                    <div class="card h-100 d-flex flex-column services-card">
                        <div class="card-header">
                            <h5 class="mb-0">Select a service below and fill your details to get a quote</h5>
                        </div>
                        <div class="card-body">
                            @forelse($projects as $project)
                                <div class="project-card d-flex align-items-start mb-3" data-project-id="{{ $project->id }}">
                                    <div class="form-check me-3 mt-1">
                                        <input type="checkbox" class="form-check-input project-checkbox" value="{{ $project->id }}" id="project-{{ $project->id }}">
                                    </div>
                                    <div class="flex-grow-1">
                                        <label class="fw-600 d-block mb-1" for="project-{{ $project->id }}">{{ $project->title }}</label>
                                        <div class="small tp-text-grey-2">
                                            <span class="badge bg-info">{{ $project->project_type_display }}</span>
                                            @if($project->service)
                                                <span class="badge bg-primary">{{ $project->service->title }}</span>
                                            @endif
                                            @if($project->budget)
                                                <span class="badge bg-secondary">Budget: ${{ number_format($project->budget, 2) }}</span>
                                            @endif
                                        </div>
                                        @php
                                            $fullDesc = $project->description ?? $project->short_description ?? '';
                                            $plainDesc = strip_tags($fullDesc);
                                            $wordCount = str_word_count($plainDesc);
                                            $truncated = \Illuminate\Support\Str::words($plainDesc, 100, '...');
                                        @endphp
                                        @if($plainDesc)
                                            <p class="mt-2 mb-0">{{ $truncated }}</p>
                                            @if($wordCount > 100)
                                                <a href="#" class="small view-more" data-project-title="{{ e($project->title) }}" data-project-desc="{{ e($fullDesc) }}">View more</a>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                                <hr>
                            @empty
                                <p class="mb-0">No quotable projects are currently available.</p>
                            @endforelse
                            @if($projects->count())
                                <button id="selectAll" class="btn btn-sm btn-outline-secondary me-2">Select all</button>
                                <button id="clearAll" class="btn btn-sm btn-outline-secondary">Clear</button>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card h-100 d-flex flex-column" id="quoteFormCard" style="display:none;">
                        <div class="card-header">
                            <h5 class="mb-0">Request a Quote</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('project.quote.submit') }}" method="POST" id="quoteForm">
                                @csrf
                                <div id="selectedServicesConfirm" class="mb-3 d-none">
                                    <div class="alert alert-info mb-2">
                                        <strong>Selected services:</strong>
                                        <ul id="selectedServicesList" class="mb-0"></ul>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="full_name" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Full Name<span class="text-danger">*</span></label>
                                    <input type="text" name="full_name" id="full_name" class="tp-input" value="{{ old('full_name') }}" required placeholder="Enter your full name">
                                </div>
                                <div class="mb-3">
                                    <label for="organization" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Organization</label>
                                    <input type="text" name="organization" id="organization" class="tp-input" value="{{ old('organization') }}" placeholder="Enter your organization (optional)">
                                </div>
                                <div class="mb-3">
                                    <label for="address" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Address<span class="text-danger">*</span></label>
                                    <textarea name="address" id="address" rows="2" class="tp-textarea tp-input" required placeholder="Enter your address">{{ old('address') }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Phone<span class="text-danger">*</span></label>
                                    <input type="text" name="phone" id="phone" class="tp-input" value="{{ old('phone') }}" required placeholder="Enter your phone number">
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Email<span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="tp-input" value="{{ old('email') }}" required placeholder="Enter your email address">
                                </div>
                                <div class="mb-3">
                                    <label for="notes" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Notes</label>
                                    <textarea name="notes" id="notes" rows="4" class="tp-textarea tp-input" placeholder="Add any extra details about your request">{{ old('notes') }}</textarea>
                                </div>

                                <div id="selectedProjectsContainer"></div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="tp-btn-xl tp-round-4 fs-16 tp-bg-theme-primary w-100 d-block tp-text-common-white hover-text-white fw-500">Submit Quote Request</button>
                                    <small class="text-muted">We’ll email you a copy of your quote request.</small>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Modal for full description -->
    <div class="modal fade" id="projectDescModal" tabindex="-1" aria-labelledby="projectDescModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="projectDescModalLabel">Project Description</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 class="mb-2" id="projectDescTitle"></h6>
                    <div id="projectDescBody" class="tp-text-grey-2"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.project-checkbox');
    const selectedContainer = document.getElementById('selectedProjectsContainer');
    const form = document.getElementById('quoteForm');
    const formCard = document.getElementById('quoteFormCard');
    const selectedServicesConfirm = document.getElementById('selectedServicesConfirm');
    const selectedServicesList = document.getElementById('selectedServicesList');
    const cards = document.querySelectorAll('.project-card');
    let hasScrolledToForm = false;

    function refreshHiddenInputs() {
        selectedContainer.innerHTML = '';
        const selectedCheckboxes = Array.from(checkboxes).filter(cb => cb.checked);
        const selected = selectedCheckboxes.map(cb => cb.value);

        // Update hidden inputs for submission
        selected.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'projects[]';
            input.value = id;
            selectedContainer.appendChild(input);
        });

        // Update visible confirmation list of selected services
        if (selectedServicesList) {
            selectedServicesList.innerHTML = '';
            selectedCheckboxes.forEach(cb => {
                const card = cb.closest('.project-card');
                const serviceBadge = card ? card.querySelector('.badge.bg-primary') : null;
                const labelEl = card ? card.querySelector('label') : null;
                const displayText = (serviceBadge && serviceBadge.textContent.trim()) || (labelEl && labelEl.textContent.trim()) || 'Selected item';
                const li = document.createElement('li');
                li.textContent = displayText;
                selectedServicesList.appendChild(li);
            });
        }

        // Show or hide the form card based on selections
        const anySelected = selected.length > 0;
        if (formCard) {
            formCard.style.display = anySelected ? '' : 'none';
        }
        if (selectedServicesConfirm) {
            selectedServicesConfirm.classList.toggle('d-none', !anySelected);
        }
        // Smooth scroll to form when first showing
        if (anySelected && !hasScrolledToForm && formCard) {
            formCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
            hasScrolledToForm = true;
        }
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            const card = cb.closest('.project-card');
            if (!card) return;
            card.classList.toggle('selected', cb.checked);
            refreshHiddenInputs();
        });
    });

    // Make entire card clickable to toggle checkbox
    cards.forEach(card => {
        card.addEventListener('click', function(e) {
            // Avoid double toggling when clicking directly on the checkbox
            if (e.target && (e.target.tagName === 'INPUT' || e.target.closest('label'))) {
                return; // let default behavior occur
            }
            const cb = card.querySelector('.project-checkbox');
            if (!cb) return;
            cb.checked = !cb.checked;
            card.classList.toggle('selected', cb.checked);
            refreshHiddenInputs();
        });
    });

    document.getElementById('selectAll')?.addEventListener('click', function(e) {
        e.preventDefault();
        checkboxes.forEach(cb => {
            cb.checked = true;
            const card = cb.closest('.project-card');
            if (card) card.classList.add('selected');
        });
        refreshHiddenInputs();
    });

    document.getElementById('clearAll')?.addEventListener('click', function(e) {
        e.preventDefault();
        checkboxes.forEach(cb => {
            cb.checked = false;
            const card = cb.closest('.project-card');
            if (card) card.classList.remove('selected');
        });
        refreshHiddenInputs();
    });

    // Initialize form visibility on load
    refreshHiddenInputs();

    // Preselect via query params (projects[]=ID or preselect=ID or project_id=ID)
    const params = new URLSearchParams(window.location.search);
    const preselectIds = new Set();
    // Collect array param projects[]
    params.getAll('projects[]').forEach(id => preselectIds.add(id));
    // Support repeated key without [] (some generators use projects)
    params.getAll('projects').forEach(id => preselectIds.add(id));
    // Single-value fallbacks
    const single = params.get('preselect') || params.get('project_id');
    if (single) preselectIds.add(single);

    if (preselectIds.size > 0) {
        checkboxes.forEach(cb => {
            if (preselectIds.has(cb.value)) {
                cb.checked = true;
                const card = cb.closest('.project-card');
                if (card) card.classList.add('selected');
            }
        });
        refreshHiddenInputs();
    }

    // View more modal binding
    document.querySelectorAll('.view-more').forEach(vm => {
        vm.addEventListener('click', function(e) {
            e.preventDefault();
            const title = this.getAttribute('data-project-title') || 'Project Details';
            const desc = this.getAttribute('data-project-desc') || '';
            document.getElementById('projectDescTitle').textContent = title;
            document.getElementById('projectDescBody').textContent = desc;
            const modalEl = document.getElementById('projectDescModal');
            if (window.bootstrap && modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            } else {
                alert(desc);
            }
        });
    });

    form.addEventListener('submit', function(e) {
        const anySelected = Array.from(checkboxes).some(cb => cb.checked);
        if (!anySelected) {
            e.preventDefault();
            alert('Please select at least one project to include in your quote request.');
        }
    });
});
</script>
@endpush
