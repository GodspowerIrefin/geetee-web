@extends('layouts.app')

@section('title', 'Gallery - CKLS')

@section('content')

<div class="rts-service-banner-area gradient-bg-pricing position-relative">
    <div class="container">
        <div class="row d-flex align-items-center">
            <div class="col-lg-7 mb_md--30 mb_sm--30">
                <div class="service-banner-content-wrapper">
                    <div class="bread-plug wow fadeInUp" data-wow-offset="120" data-wow-delay=".2s">
                        <a href="{{ route('home') }}">Home</a>
                        <i class="fa-regular fa-chevron-right"></i>
                        <a href="{{ route('events') }}">Events & Summits</a>
                        <i class="fa-regular fa-chevron-right"></i>
                        <a class="current" href="#">Gallery</a>
                    </div>
                    <h1 class="title wow fadeInUp" data-wow-offset="120" data-wow-delay=".4s">Photo Gallery</h1>
                    <p class="disc wow fadeInUp" data-wow-offset="120" data-wow-delay=".6s">
                        Explore moments from our events, workshops, conferences, and community activities that showcase the impact of our programs.
                    </p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="thumbnail-bannr-service-right jarallax">
                    <img class="jarallax-img" src="{{ asset('assets/images/service/01.webp') }}" alt="gallery">
                </div>
            </div>
        </div>
    </div>
    <div class="shape-area-start">
        
        <img src="{{ asset('assets/images/banner/07.png') }}" alt="service-banner-shape" class="two wow move-left">
    </div>
</div>

<!-- Gallery Filter Section -->
<div class="rts-section-gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="text-center mb-5">
                    <div class="gallery-filter-buttons">
                        <button class="filter-btn active" data-filter="all">All Photos</button>
                        <button class="filter-btn" data-filter="summits">Leadership Summits</button>
                        <button class="filter-btn" data-filter="workshops">Workshops</button>
                        <button class="filter-btn" data-filter="community">Community Events</button>
                        <button class="filter-btn" data-filter="graduation">Graduations</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gallery Grid -->
        <div class="gallery-masonry-grid">
            @forelse($galleries as $gallery)
            <div class="gallery-item {{ strtolower($gallery->category ?? 'general') }}">
                <div class="gallery-image-wrapper">
                    <img src="{{ Storage::url($gallery->image) }}" alt="{{ $gallery->alt_text ?? $gallery->title }}" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-content">
                            <h4>{{ $gallery->title }}</h4>
                            <p>{{ $gallery->description ?? $gallery->caption }}</p>
                            <a href="{{ Storage::url($gallery->image) }}" class="gallery-zoom" data-lightbox="gallery">
                                <i class="fa-solid fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-images fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No Images Found</h4>
                    <p class="text-muted">There are no gallery images to display at the moment.</p>
                </div>
            </div>
            @endforelse
        </div>
        
        <!-- Load More Button -->
        <div class="row mt-5">
            <div class="col-lg-12 text-center">
                <button class="rts-btn btn-primary" id="loadMoreBtn">
                    <i class="fa-solid fa-plus me-2"></i>
                    <span class="btn-text">Load More Photos</span>
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.gallery-filter-buttons {
    margin-bottom: 2rem;
}

.filter-btn {
    background: transparent;
    border: 2px solid #0077AD;
    color: #0077AD;
    padding: 10px 20px;
    margin: 0 5px 10px 5px;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    width:auto;
}

.filter-btn:hover,
.filter-btn.active {
    background: #28a745;
    color: white;
}

.gallery-image-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.gallery-image-wrapper:hover {
    transform: translateY(-5px);
}

.gallery-image {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 123, 255, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-image-wrapper:hover .gallery-overlay {
    opacity: 1;
}

.gallery-image-wrapper:hover .gallery-image {
    transform: scale(1.1);
}

.gallery-content {
    text-align: center;
    color: white;
}

.gallery-content h4 {
    margin-bottom: 10px;
    font-size: 1.2rem;
}

.gallery-content p {
    margin-bottom: 15px;
    opacity: 0.9;
}

.gallery-zoom {
    display: inline-block;
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: background 0.3s ease;
}

.gallery-zoom:hover {
    background: rgba(255,255,255,0.3);
    color: white;
}

/* Masonry Grid Layout */
.gallery-masonry-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    grid-gap: 20px;
    grid-auto-rows: 10px;
}

.gallery-item {
    transition: all 0.3s ease;
    grid-row-end: span var(--row-span);
}

.gallery-item.hidden {
    display: none;
}

@media (max-width: 768px) {
    .gallery-masonry-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        grid-gap: 15px;
    }
}

@media (max-width: 480px) {
    .gallery-masonry-grid {
        grid-template-columns: 1fr;
        grid-gap: 15px;
    }
}

/* Lightbox Styles */
.lightbox-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9);
    justify-content: center;
    align-items: center;
}

.lightbox-content {
    position: relative;
    max-width: 90%;
    max-height: 90%;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.lightbox-close {
    position: absolute;
    top: -40px;
    right: 0;
    color: white;
    font-size: 35px;
    font-weight: bold;
    cursor: pointer;
    z-index: 10001;
    transition: color 0.3s ease;
}

.lightbox-close:hover {
    color: #0077AD;
}

.lightbox-prev,
.lightbox-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0, 0, 0, 0.7);
    color: white;
    border: none;
    font-size: 24px;
    padding: 15px 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 10001;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.lightbox-prev {
    left: 20px;
}

.lightbox-next {
    right: 20px;
}

.lightbox-prev:hover,
.lightbox-next:hover {
    background: rgba(0, 123, 255, 0.8);
}

#lightboxImage {
    max-width: 100%;
    max-height: 70vh;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
}

.lightbox-caption {
    text-align: center;
    color: white;
    margin-top: 20px;
    max-width: 600px;
}

.lightbox-caption h4 {
    margin: 0 0 10px 0;
    font-size: 24px;
    font-weight: 600;
    color: #FFFFFF;
}

.lightbox-caption p {
    margin: 0;
    font-size: 16px;
    color: #FFFFFF;
    line-height: 1.5;
}

.lightbox-counter {
    position: absolute;
    top: -40px;
    left: 0;
    color: white;
    font-size: 16px;
    font-weight: 500;
}

/* Responsive Design */
@media (max-width: 768px) {
    .lightbox-prev,
    .lightbox-next {
        position: fixed;
        top: 50%;
        font-size: 20px;
        padding: 10px 15px;
    }
    
    .lightbox-prev {
        left: 10px;
    }
    
    .lightbox-next {
        right: 10px;
    }
    
    .lightbox-close {
        top: 10px;
        right: 10px;
        font-size: 30px;
    }
    
    .lightbox-counter {
        top: 10px;
        left: 10px;
    }
    
    #lightboxImage {
        max-height: 60vh;
    }
    
    .lightbox-caption h4 {
        font-size: 20px;
    }
    
    .lightbox-caption p {
        font-size: 14px;
    }
}
</style>

<!-- Lightbox Modal -->
<div id="lightboxModal" class="lightbox-modal">
    <div class="lightbox-content">
        <span class="lightbox-close">&times;</span>
        <button class="lightbox-prev">&#10094;</button>
        <button class="lightbox-next">&#10095;</button>
        <img id="lightboxImage" src="" alt="">
        <div class="lightbox-caption">
            <h4 id="lightboxTitle"></h4>
            <p id="lightboxDescription"></p>
        </div>
        <div class="lightbox-counter">
            <span id="lightboxCounter"></span>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Masonry grid layout function
    function setMasonryLayout() {
        const galleryItems = document.querySelectorAll('.gallery-item:not(.hidden)');
        galleryItems.forEach(item => {
            const imageWrapper = item.querySelector('.gallery-image-wrapper');
            const image = item.querySelector('.gallery-image');
            
            // Wait for image to load
            if (image.complete) {
                calculateRowSpan(item, imageWrapper);
            } else {
                image.addEventListener('load', () => {
                    calculateRowSpan(item, imageWrapper);
                });
            }
        });
    }
    
    function calculateRowSpan(item, imageWrapper) {
        const rowHeight = 10; // Same as grid-auto-rows
        const rowGap = 20; // Same as grid-gap
        const itemHeight = imageWrapper.getBoundingClientRect().height;
        const rowSpan = Math.ceil((itemHeight + rowGap) / (rowHeight + rowGap));
        item.style.setProperty('--row-span', rowSpan);
    }
    
    // Initialize masonry layout
    setMasonryLayout();
    
    // Recalculate on window resize
    window.addEventListener('resize', setMasonryLayout);
    
    // Gallery filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            galleryItems.forEach(item => {
                if (filter === 'all' || item.classList.contains(filter)) {
                    item.style.display = 'block';
                    item.classList.remove('hidden');
                } else {
                    item.style.display = 'none';
                    item.classList.add('hidden');
                }
            });
            
            // Recalculate masonry layout after filtering
            setTimeout(() => {
                setMasonryLayout();
            }, 100);
        });
    });
    
    // Lightbox functionality
    const lightboxModal = document.getElementById('lightboxModal');
    const lightboxImage = document.getElementById('lightboxImage');
    const lightboxTitle = document.getElementById('lightboxTitle');
    const lightboxDescription = document.getElementById('lightboxDescription');
    const lightboxCounter = document.getElementById('lightboxCounter');
    const lightboxClose = document.querySelector('.lightbox-close');
    const lightboxPrev = document.querySelector('.lightbox-prev');
    const lightboxNext = document.querySelector('.lightbox-next');
    
    let currentImageIndex = 0;
    let galleryImages = [];
    
    // Collect all visible gallery images
    function updateGalleryImages() {
        galleryImages = [];
        const visibleItems = document.querySelectorAll('.gallery-item:not(.hidden)');
        visibleItems.forEach((item, index) => {
            const img = item.querySelector('.gallery-image');
            const title = item.querySelector('.gallery-content h4').textContent;
            const description = item.querySelector('.gallery-content p').textContent;
            galleryImages.push({
                src: img.src,
                title: title,
                description: description,
                index: index
            });
        });
    }
    
    // Open lightbox
    function openLightbox(index) {
        updateGalleryImages();
        currentImageIndex = index;
        showImage(currentImageIndex);
        lightboxModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    // Show image in lightbox
    function showImage(index) {
        if (galleryImages[index]) {
            lightboxImage.src = galleryImages[index].src;
            lightboxImage.alt = galleryImages[index].title;
            lightboxTitle.textContent = galleryImages[index].title;
            lightboxDescription.textContent = galleryImages[index].description;
            lightboxCounter.textContent = `${index + 1} / ${galleryImages.length}`;
        }
    }
    
    // Close lightbox
    function closeLightbox() {
        lightboxModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    // Navigate to previous image
    function prevImage() {
        currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
        showImage(currentImageIndex);
    }
    
    // Navigate to next image
    function nextImage() {
        currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
        showImage(currentImageIndex);
    }
    
    // Add click event to gallery zoom buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.gallery-zoom')) {
            e.preventDefault();
            const galleryItem = e.target.closest('.gallery-item');
            const visibleItems = Array.from(document.querySelectorAll('.gallery-item:not(.hidden)'));
            const index = visibleItems.indexOf(galleryItem);
            openLightbox(index);
        }
    });
    
    // Lightbox event listeners
    lightboxClose.addEventListener('click', closeLightbox);
    lightboxPrev.addEventListener('click', prevImage);
    lightboxNext.addEventListener('click', nextImage);
    
    // Close lightbox when clicking outside image
    lightboxModal.addEventListener('click', function(e) {
        if (e.target === lightboxModal) {
            closeLightbox();
        }
    });
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (lightboxModal.style.display === 'flex') {
            switch(e.key) {
                case 'Escape':
                    closeLightbox();
                    break;
                case 'ArrowLeft':
                    prevImage();
                    break;
                case 'ArrowRight':
                    nextImage();
                    break;
            }
        }
    });
    
    // Load more functionality (placeholder)
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            // This would typically load more images via AJAX
            alert('Load more functionality would be implemented here');
        });
    }
});
</script>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let currentPage = 1;
    let currentCategory = 'all';
    let currentSearch = '';
    let loading = false;
    let hasMorePages = {{ $galleries->hasMorePages() ? 'true' : 'false' }};
    
    // Category filter functionality
    $('.filter-btn').on('click', function() {
        const category = $(this).data('filter');
        currentCategory = category;
        currentPage = 1;
        
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        
        loadGalleryItems(true);
    });
    
    // Load more functionality
    $('#loadMoreBtn').on('click', function() {
        if (!loading && hasMorePages) {
            currentPage++;
            loadGalleryItems(false);
        }
    });
    
    function loadGalleryItems(replace = false) {
        if (loading) return;
        
        loading = true;
        const $btn = $('#loadMoreBtn');
        const $btnText = $btn.find('.btn-text');
        const $spinner = $btn.find('.spinner-border');
        
        $btnText.addClass('d-none');
        $spinner.removeClass('d-none');
        $btn.prop('disabled', true);
        
        $.ajax({
            url: '{{ route("gallery.load-more") }}',
            method: 'GET',
            data: {
                page: currentPage,
                category: currentCategory,
                search: currentSearch
            },
            success: function(response) {
                if (response.success) {
                    const $galleryGrid = $('.gallery-grid');
                    
                    if (replace) {
                        $galleryGrid.empty();
                    }
                    
                    if (response.data.length > 0) {
                        response.data.forEach(function(gallery) {
                            const galleryItem = `
                                <div class="gallery-item ${gallery.category}">
                                    <div class="gallery-image-wrapper">
                                        <img src="${gallery.image_url}" alt="${gallery.title}" class="gallery-image">
                                        <div class="gallery-overlay">
                                            <div class="gallery-content">
                                                <h4>${gallery.title}</h4>
                                                <p>${gallery.description || ''}</p>
                                                <a href="${gallery.image_url}" class="gallery-zoom" data-lightbox="gallery">
                                                    <i class="fa-solid fa-expand"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                            $galleryGrid.append(galleryItem);
                        });
                        
                        // Reinitialize lightbox for new items
                        if (typeof lightbox !== 'undefined') {
                            lightbox.option({
                                'resizeDuration': 200,
                                'wrapAround': true
                            });
                        }
                    } else if (replace) {
                        $galleryGrid.html(`
                            <div class="col-12 text-center py-5">
                                <div class="no-galleries">
                                    <i class="fa-solid fa-images fa-3x text-muted mb-3"></i>
                                    <h4 class="text-muted">No images found</h4>
                                    <p class="text-muted">No gallery images match your current filter.</p>
                                </div>
                            </div>
                        `);
                    }
                    
                    hasMorePages = response.has_more_pages;
                    
                    if (!hasMorePages) {
                        $btn.hide();
                    } else {
                        $btn.show();
                    }
                } else {
                    console.error('Failed to load gallery items');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading gallery items:', error);
            },
            complete: function() {
                loading = false;
                $btnText.removeClass('d-none');
                $spinner.addClass('d-none');
                $btn.prop('disabled', false);
            }
        });
    }
    
    // Hide load more button if no more pages initially
    if (!hasMorePages) {
        $('#loadMoreBtn').hide();
    }
});
</script>
@endpush