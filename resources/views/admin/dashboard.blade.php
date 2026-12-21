@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Dashboard</h1>
    <div class="text-muted">
        <i class="fas fa-calendar me-1"></i>
        {{ now()->format('l, F j, Y') }}
    </div>
</div>

<!-- Main Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">Total Contacts</div>
                    <div class="h4 mb-0">{{ $stats['contacts']['total'] }}</div>
                    <small class="text-success">{{ $stats['contacts']['unread'] }} unread</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">Newsletter Subscribers</div>
                    <div class="h4 mb-0">{{ $stats['newsletters']['total'] }}</div>
                    <small class="text-info">{{ $stats['newsletters']['active'] }} active</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <i class="fas fa-blog"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">Blog Posts</div>
                    <div class="h4 mb-0">{{ $stats['posts']['total'] }}</div>
                    <small class="text-primary">{{ $stats['posts']['published'] }} published</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">Events</div>
                    <div class="h4 mb-0">{{ $stats['events']['total'] }}</div>
                    <small class="text-warning">{{ $stats['events']['upcoming'] }} upcoming</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">Programs</div>
                    <div class="h4 mb-0">{{ $stats['programs']['total'] }}</div>
                    <small class="text-success">{{ $stats['programs']['active'] }} active</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
                    <i class="fas fa-users-cog"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">Total Admins</div>
                    <div class="h4 mb-0">{{ $totalAdmins }}</div>
                    <small class="text-info">{{ $activeAdmins }} active</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">This Month</div>
                    <div class="h4 mb-0">{{ $stats['monthly']['contacts'] }}</div>
                    <small class="text-success">New contacts</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon" style="background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);">
                    <i class="fas fa-server"></i>
                </div>
                <div class="ms-3">
                    <div class="text-muted small">System Health</div>
                    <div class="h4 mb-0 text-success">Good</div>
                    <small class="text-muted">{{ $systemInfo['uptime'] }}</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row mb-4">
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-area me-2"></i>
                    Activity Overview (Last 30 Days)
                </h5>
            </div>
            <div class="card-body">
                <canvas id="activityChart" height="100" style="max-width: 100%; max-height: 400px;"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    Contact Status
                </h5>
            </div>
            <div class="card-body">
                <canvas id="contactStatusChart" height="200" style="max-width: 100%; max-height: 300px;"></canvas>
                <div class="mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="d-flex align-items-center">
                            <span class="badge bg-success me-2"></span>Resolved
                        </span>
                        <span>{{ $stats['contacts']['resolved'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="d-flex align-items-center">
                            <span class="badge bg-warning me-2"></span>In Progress
                        </span>
                        <span>{{ $stats['contacts']['in_progress'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="d-flex align-items-center">
                            <span class="badge bg-info me-2"></span>New
                        </span>
                        <span>{{ $stats['contacts']['new'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Activities -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clock me-2"></i>
                    Recent Activities
                </h5>
            </div>
            <div class="card-body">
                @if(count($recentActivities) > 0)
                    <div class="timeline">
                        @foreach($recentActivities as $activity)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $activity['color'] }}"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">{{ $activity['title'] }}</h6>
                                    <p class="timeline-description">{{ $activity['description'] }}</p>
                                    <small class="text-muted">{{ $activity['time'] }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-clock text-muted" style="font-size: 3rem;"></i>
                        <h5 class="mt-3 text-muted">No recent activities</h5>
                        <p class="text-muted">Activities will appear here as they happen.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Recent Admins -->
    <div class="col-lg-8 mb-4" style="display: none;">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>
                    Recent Admin Users
                </h5>
            </div>
            <div class="card-body">
                @if($recentAdmins->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Avatar</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAdmins as $admin)
                                    <tr>
                                        <td>
                                            @if($admin->avatar)
                                                <img src="{{ asset('storage/' . $admin->avatar) }}" alt="Avatar" class="rounded-circle" width="40" height="40">
                                            @else
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $admin->name }}</strong>
                                        </td>
                                        <td>{{ $admin->email }}</td>
                                        <td>
                                            @if($admin->role === 'super_admin')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-crown me-1"></i>Super Admin
                                                </span>
                                            @else
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-user-cog me-1"></i>Admin
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($admin->status === 'active')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i>Active
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-times me-1"></i>Inactive
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $admin->created_at->diffForHumans() }}
                                            </small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.admins.index') }}" class="btn btn-primary">
                            <i class="fas fa-eye me-1"></i>View All Admins
                        </a>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-users text-muted" style="font-size: 3rem;"></i>
                        <h5 class="mt-3 text-muted">No admin users found</h5>
                        <p class="text-muted">Create your first admin user to get started.</p>
                        <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Create Admin
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>
                        Add New Admin
                    </a>
                    <a href="{{ route('admin.settings.general') }}" class="btn btn-primary">
                        <i class="fas fa-cog me-2"></i>
                        General Settings
                    </a>
                    <a href="{{ route('admin.settings.seo') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>
                        SEO Settings
                    </a>
                    <a href="{{ route('admin.settings.contact') }}" class="btn btn-primary">
                        <i class="fas fa-address-book me-2"></i>
                        Contact Settings
                    </a>
                </div>
            </div>
        </div>
        
    </div>
</div>

<!-- Welcome Message for First Time Users -->
@if($totalAdmins <= 1)
<div class="row">
    <div class="col-12">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-rocket me-2"></i>
                    Welcome to Admin Panel!
                </h5>
            </div>
            <div class="card-body">
                <p class="card-text">Welcome to your new admin panel! Here are some quick steps to get you started:</p>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-user-plus text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Add Admin Users</h6>
                                <small class="text-muted">Create additional admin accounts</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-cog text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Configure Settings</h6>
                                <small class="text-muted">Set up your site preferences</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-info rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Security Setup</h6>
                                <small class="text-muted">Configure security settings</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
    .stats-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        border: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }
    
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
    }
    
    .timeline-marker {
        position: absolute;
        left: -22px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 3px #e9ecef;
    }
    
    .timeline-content {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        border-left: 3px solid #007bff;
    }
    
    .timeline-title {
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
        font-weight: 600;
    }
    
    .timeline-description {
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
        color: #6c757d;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set global Chart.js defaults to prevent canvas size errors
        Chart.defaults.devicePixelRatio = Math.min(window.devicePixelRatio || 1, 2);
        
        // Add global error handling for canvas size issues
        const originalGetContext = HTMLCanvasElement.prototype.getContext;
        HTMLCanvasElement.prototype.getContext = function(contextType, contextAttributes) {
            if (contextType === '2d') {
                // Limit canvas dimensions to prevent browser errors
                this.width = Math.min(this.width || 800, 4096);
                this.height = Math.min(this.height || 400, 4096);
            }
            return originalGetContext.call(this, contextType, contextAttributes);
        };
        
        // Activity Chart
        try {
            const activityCtx = document.getElementById('activityChart').getContext('2d');
            new Chart(activityCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData['labels'] ?? []) !!},
                datasets: [
                    {
                        label: 'Contacts',
                        data: {!! json_encode($chartData['contacts'] ?? []) !!},
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Newsletter Signups',
                        data: {!! json_encode($chartData['newsletters'] ?? []) !!},
                        borderColor: '#f093fb',
                        backgroundColor: 'rgba(240, 147, 251, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Posts',
                        data: {!! json_encode($chartData['posts'] ?? []) !!},
                        borderColor: '#4facfe',
                        backgroundColor: 'rgba(79, 172, 254, 0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                devicePixelRatio: Math.min(window.devicePixelRatio || 1, 2),
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                onResize: function(chart, size) {
                    // Limit canvas size to prevent browser errors
                    if (size.width > 4096) size.width = 4096;
                    if (size.height > 4096) size.height = 4096;
                }
            }
        });
         } catch (error) {
             console.warn('Activity chart failed to initialize:', error);
             document.getElementById('activityChart').style.display = 'none';
         }
         
         // Contact Status Pie Chart
         try {
             const contactStatusCtx = document.getElementById('contactStatusChart').getContext('2d');
             new Chart(contactStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Resolved', 'In Progress', 'New'],
                datasets: [{
                    data: [
                        {{ $stats['contacts']['resolved'] ?? 0 }},
                        {{ $stats['contacts']['in_progress'] ?? 0 }},
                        {{ $stats['contacts']['new'] ?? 0 }}
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#ffc107',
                        '#17a2b8'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                devicePixelRatio: Math.min(window.devicePixelRatio || 1, 2),
                plugins: {
                    legend: {
                        display: false
                    }
                },
                cutout: '70%',
                onResize: function(chart, size) {
                    // Limit canvas size to prevent browser errors
                    if (size.width > 4096) size.width = 4096;
                    if (size.height > 4096) size.height = 4096;
                }
            }
         });
         } catch (error) {
             console.warn('Contact status chart failed to initialize:', error);
             document.getElementById('contactStatusChart').style.display = 'none';
         }
     });
    
    // Auto-refresh dashboard every 10 minutes (optional)
    // setTimeout(function() {
    //     location.reload();
    // }, 600000);
</script>
@endpush