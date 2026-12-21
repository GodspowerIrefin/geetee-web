@extends('layouts.app')

@section('title', 'Our Philosophy - CKLS')

@section('content')
<!-- Breadcrumb Area -->
<div class="breadcrumb-area bg-gradient-to-r from-blue-600 to-purple-600 py-16">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-content text-center">
                    <h1 class="text-white text-4xl font-bold mb-4">Our Philosophy</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-center">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white hover:text-gray-200">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('about') }}" class="text-white hover:text-gray-200">About</a></li>
                            <li class="breadcrumb-item active text-gray-200" aria-current="page">Philosophy</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Philosophy Introduction -->
<div class="philosophy-intro py-16">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="philosophy-content text-center">
                    <h2 class="text-3xl font-bold mb-6">Our Educational Philosophy</h2>
                    <p class="text-lg text-gray-600 mb-8">
                        At Christian Kingdom Leadership School, our educational philosophy is built on the foundation that true leadership emerges from the integration of biblical wisdom, character development, and practical skills. We believe that effective leaders are not just born, but are carefully cultivated through intentional discipleship and comprehensive training.
                    </p>
                    <div class="philosophy-quote bg-blue-50 p-8 rounded-lg">
                        <blockquote class="text-xl italic text-blue-800 mb-4">
                            "Leadership is not about being in charge. It is about taking care of those in your charge."
                        </blockquote>
                        <cite class="text-blue-600 font-semibold">- Simon Sinek</cite>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Core Principles -->
<div class="core-principles py-16 bg-gray-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title text-center mb-12">
                    <h2 class="text-3xl font-bold mb-4">Core Educational Principles</h2>
                    <p class="text-lg text-gray-600 max-w-3xl mx-auto">Our approach to leadership development is guided by these fundamental principles that shape every aspect of our curriculum and methodology.</p>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="principle-card bg-white p-8 rounded-lg shadow-md h-100">
                    <div class="principle-icon bg-blue-100 text-blue-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-book-open text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Biblical Foundation</h3>
                    <p class="text-gray-600 mb-4">
                        Every aspect of our curriculum is rooted in biblical principles and Christian worldview. We believe that Scripture provides the ultimate framework for understanding leadership, relationships, and purpose.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li>• Scripture-based leadership models</li>
                        <li>• Character development through biblical study</li>
                        <li>• Integration of faith and practice</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="principle-card bg-white p-8 rounded-lg shadow-md h-100">
                    <div class="principle-icon bg-green-100 text-green-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Experiential Learning</h3>
                    <p class="text-gray-600 mb-4">
                        We believe that leadership is best learned through experience. Our programs combine theoretical knowledge with practical application, mentorship, and real-world leadership opportunities.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li>• Hands-on leadership projects</li>
                        <li>• Mentorship and coaching</li>
                        <li>• Community service initiatives</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="principle-card bg-white p-8 rounded-lg shadow-md h-100">
                    <div class="principle-icon bg-purple-100 text-purple-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-heart text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Character First</h3>
                    <p class="text-gray-600 mb-4">
                        We prioritize character development over skill acquisition, believing that integrity, humility, and moral courage are the foundation of effective leadership.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li>• Personal integrity development</li>
                        <li>• Emotional intelligence training</li>
                        <li>• Servant leadership principles</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="principle-card bg-white p-8 rounded-lg shadow-md h-100">
                    <div class="principle-icon bg-orange-100 text-orange-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-globe text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Global Perspective</h3>
                    <p class="text-gray-600 mb-4">
                        We prepare leaders for a global context, understanding cultural diversity, international challenges, and the interconnected nature of modern leadership.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li>• Cross-cultural competency</li>
                        <li>• Global leadership challenges</li>
                        <li>• International partnerships</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Learning Methodology -->
<div class="methodology py-16">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title text-center mb-12">
                    <h2 class="text-3xl font-bold mb-4">Our Learning Methodology</h2>
                    <p class="text-lg text-gray-600 max-w-3xl mx-auto">We employ a comprehensive approach that addresses the whole person - mind, heart, and spirit.</p>
                </div>
            </div>
        </div>
        
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="methodology-content">
                    <h3 class="text-2xl font-bold mb-6">Holistic Development Approach</h3>
                    
                    <div class="methodology-item mb-6">
                        <div class="methodology-step bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center mb-3">
                            <span class="font-bold">1</span>
                        </div>
                        <h4 class="text-lg font-bold mb-2">Spiritual Formation</h4>
                        <p class="text-gray-600">Developing a deep relationship with God through prayer, worship, and biblical study as the foundation of leadership.</p>
                    </div>
                    
                    <div class="methodology-item mb-6">
                        <div class="methodology-step bg-green-600 text-white w-12 h-12 rounded-full flex items-center justify-center mb-3">
                            <span class="font-bold">2</span>
                        </div>
                        <h4 class="text-lg font-bold mb-2">Character Building</h4>
                        <p class="text-gray-600">Cultivating integrity, humility, courage, and other essential character traits through intentional practices and accountability.</p>
                    </div>
                    
                    <div class="methodology-item mb-6">
                        <div class="methodology-step bg-purple-600 text-white w-12 h-12 rounded-full flex items-center justify-center mb-3">
                            <span class="font-bold">3</span>
                        </div>
                        <h4 class="text-lg font-bold mb-2">Skill Development</h4>
                        <p class="text-gray-600">Acquiring practical leadership skills including communication, decision-making, team building, and strategic thinking.</p>
                    </div>
                    
                    <div class="methodology-item">
                        <div class="methodology-step bg-orange-600 text-white w-12 h-12 rounded-full flex items-center justify-center mb-3">
                            <span class="font-bold">4</span>
                        </div>
                        <h4 class="text-lg font-bold mb-2">Practical Application</h4>
                        <p class="text-gray-600">Applying learned principles in real-world contexts through internships, projects, and community engagement.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="methodology-image">
                    <div class="bg-gray-200 rounded-lg p-8" style="height: 400px; display: flex; align-items: center; justify-content: center;">
                        <div class="text-center">
                            <i class="fas fa-graduation-cap text-gray-400 text-6xl mb-4"></i>
                            <p class="text-gray-500">Holistic Leadership Development</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Educational Outcomes -->
<div class="outcomes py-16 bg-gray-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title text-center mb-12">
                    <h2 class="text-3xl font-bold mb-4">Expected Outcomes</h2>
                    <p class="text-lg text-gray-600 max-w-3xl mx-auto">Our graduates emerge as transformational leaders equipped to make a lasting impact.</p>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="outcome-card text-center p-6">
                    <div class="outcome-icon bg-blue-100 text-blue-600 w-16 h-16 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-compass text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-3">Clear Vision</h4>
                    <p class="text-gray-600">Ability to articulate and pursue God-given vision with clarity and purpose.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="outcome-card text-center p-6">
                    <div class="outcome-icon bg-green-100 text-green-600 w-16 h-16 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-handshake text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-3">Relational Skills</h4>
                    <p class="text-gray-600">Excellence in building relationships, communication, and team collaboration.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="outcome-card text-center p-6">
                    <div class="outcome-icon bg-purple-100 text-purple-600 w-16 h-16 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-shield-alt text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-3">Moral Courage</h4>
                    <p class="text-gray-600">Strength to make difficult decisions based on biblical principles and values.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="outcome-card text-center p-6">
                    <div class="outcome-icon bg-orange-100 text-orange-600 w-16 h-16 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-rocket text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-3">Impact Mindset</h4>
                    <p class="text-gray-600">Commitment to creating positive change in communities and organizations.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action -->
<div class="cta-area py-16 bg-gradient-to-r from-blue-600 to-purple-600">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="cta-content text-center">
                    <h2 class="text-white text-3xl font-bold mb-4">Experience Our Philosophy in Action</h2>
                    <p class="text-white text-lg mb-8 max-w-3xl mx-auto">
                        Discover how our educational philosophy can transform your leadership journey and prepare you for meaningful impact.
                    </p>
                    <div class="cta-buttons">
                        <a href="{{ route('contact') }}" class="btn btn-light btn-lg me-3">Learn More</a>
                        <a href="{{ route('programs.index') }}" class="btn btn-outline-light btn-lg">View Programs</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection