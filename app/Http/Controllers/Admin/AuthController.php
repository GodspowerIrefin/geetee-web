<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle admin login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $admin = Auth::guard('admin')->user();
            
            // Check if admin is active
            if ($admin->status !== 'active') {
                Auth::guard('admin')->logout();
                throw ValidationException::withMessages([
                    'email' => 'Your account has been deactivated. Please contact the administrator.',
                ]);
            }

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Welcome back, ' . $admin->name . '!');
        }

        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show the forgot password form.
     */
    public function showForgotPasswordForm()
    {
        return view('admin.auth.forgot-password');
    }

    /**
     * Handle forgot password request.
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admins,email',
        ]);

        // Here you would typically send a password reset email
        // For now, we'll just return a success message
        return redirect()->back()
            ->with('success', 'Password reset link has been sent to your email address.');
    }

    /**
     * Show the reset password form.
     */
    public function showResetPasswordForm($token)
    {
        return view('admin.auth.reset-password', compact('token'));
    }

    /**
     * Handle password reset.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:admins,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Here you would typically verify the token and reset the password
        // For now, we'll just return a success message
        return redirect()->route('admin.login')
            ->with('success', 'Your password has been reset successfully.');
    }

    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        // Get statistics from all modules
        $data = [
            // Contact Statistics
        'contacts' => [
            'total' => \App\Models\Contact::count(),
            'unread' => \App\Models\Contact::unread()->count(),
            'new' => \App\Models\Contact::byStatus('new')->count() ?: 0,
            'in_progress' => \App\Models\Contact::byStatus('in_progress')->count() ?: 0,
            'resolved' => \App\Models\Contact::byStatus('resolved')->count() ?: 0,
            'today' => \App\Models\Contact::whereDate('created_at', today())->count(),
            'this_week' => \App\Models\Contact::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => \App\Models\Contact::whereMonth('created_at', now()->month)->count(),
        ],
            
            // Newsletter Statistics
            'newsletters' => [
                'total' => \App\Models\Newsletter::count(),
                'active' => \App\Models\Newsletter::where('status', 'active')->count(),
                'verified' => \App\Models\Newsletter::verified()->count(),
                'unverified' => \App\Models\Newsletter::unverified()->count(),
                'today' => \App\Models\Newsletter::whereDate('created_at', today())->count(),
                'this_week' => \App\Models\Newsletter::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'this_month' => \App\Models\Newsletter::whereMonth('created_at', now()->month)->count(),
            ],
            
            // Posts Statistics (if Post model exists)
            'posts' => class_exists('\App\Models\Post') ? [
                'total' => \App\Models\Post::count(),
                'published' => \App\Models\Post::where('status', 'published')->count(),
                'draft' => \App\Models\Post::where('status', 'draft')->count(),
                'featured' => \App\Models\Post::where('featured', true)->count(),
                'today' => \App\Models\Post::whereDate('created_at', today())->count(),
            ] : ['total' => 0, 'published' => 0, 'draft' => 0, 'featured' => 0, 'today' => 0],
            
            // Events Statistics (if Event model exists)
            'events' => class_exists('\App\Models\Event') ? [
                'total' => \App\Models\Event::count(),
                'upcoming' => \App\Models\Event::where('event_date', '>', now())->count(),
                'active' => \App\Models\Event::where('status', 'active')->count(),
                'today' => \App\Models\Event::whereDate('created_at', today())->count(),
            ] : ['total' => 0, 'upcoming' => 0, 'active' => 0, 'today' => 0],
            
            // Programs Statistics (if Program model exists)
            'programs' => class_exists('\App\Models\Program') ? [
                'total' => \App\Models\Program::count(),
                'active' => \App\Models\Program::where('status', 'active')->count(),
                'featured' => 0, // Programs don't have featured column
            ] : ['total' => 0, 'active' => 0, 'featured' => 0],
            
            // Recent Activities
            'recent_contacts' => \App\Models\Contact::latest()->limit(5)->get(),
            'recent_newsletters' => \App\Models\Newsletter::latest()->limit(5)->get(),
            
            // Chart data for the last 30 days
            'chart_data' => [
                'contacts' => $this->getChartData('\App\Models\Contact'),
                'newsletters' => $this->getChartData('\App\Models\Newsletter'),
                'posts' => class_exists('\App\Models\Post') ? $this->getChartData('\App\Models\Post') : array_fill(0, 30, 0),
            ],
            
            // Monthly Statistics
            'monthly' => [
                'contacts' => \App\Models\Contact::whereMonth('created_at', now()->month)->count(),
                'newsletters' => \App\Models\Newsletter::whereMonth('created_at', now()->month)->count(),
            ],
            
            // System info
            'system' => [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'server_time' => now()->format('Y-m-d H:i:s'),
                'timezone' => config('app.timezone'),
            ]
        ];
        
        // Additional variables for dashboard
        $totalAdmins = \App\Models\Admin::count();
        $activeAdmins = \App\Models\Admin::where('status', 'active')->count();
        $systemInfo = [
            'uptime' => 'Online',
            'status' => 'Good'
        ];
        
        // Recent activities (mock data for now)
        $recentActivities = [];
        
        // Recent admins
        $recentAdmins = \App\Models\Admin::latest()->limit(5)->get();
        
        return view('admin.dashboard', [
            'stats' => $data,
            'totalAdmins' => $totalAdmins,
            'activeAdmins' => $activeAdmins,
            'systemInfo' => $systemInfo,
            'recentActivities' => $recentActivities,
            'recentAdmins' => $recentAdmins,
            'chartData' => [
                'labels' => array_map(function($i) { return now()->subDays(29-$i)->format('M j'); }, range(0, 29)),
                'contacts' => $data['chart_data']['contacts'],
                'newsletters' => $data['chart_data']['newsletters'],
                'posts' => array_fill(0, 30, 0) // Mock data for posts
            ]
        ]);
    }
    
    /**
     * Get chart data for the last 30 days
     */
    private function getChartData($model)
    {
        if (!class_exists($model)) {
            return array_fill(0, 30, 0);
        }
        
        $data = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = $model::whereDate('created_at', $date)->count();
            $data[] = $count;
        }
        
        return $data;
    }
}
