<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Newsletter Subscription</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #007bff;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .notification-title {
            font-size: 22px;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .alert-badge {
            background-color: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
        }
        .content {
            font-size: 16px;
            line-height: 1.8;
        }
        .subscriber-info {
            background-color: #e3f2fd;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
            margin: 25px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .info-label {
            font-weight: bold;
            color: #495057;
            min-width: 120px;
        }
        .info-value {
            color: #2c3e50;
            flex: 1;
            text-align: right;
        }
        .stats-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            text-align: center;
        }
        .stats-title {
            font-size: 18px;
            color: #495057;
            margin-bottom: 15px;
        }
        .stats-number {
            font-size: 32px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 5px;
        }
        .stats-label {
            font-size: 14px;
            color: #6c757d;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 10px;
            font-weight: bold;
            font-size: 14px;
        }
        .button-secondary {
            background-color: #6c757d;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 14px;
            color: #666;
        }
        .timestamp {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            color: #856404;
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">{{ setting('site_name', 'CKLS') }} Admin Panel</div>
            <h1 class="notification-title">📧 New Newsletter Subscription</h1>
            <span class="alert-badge">NEW SUBSCRIBER</span>
        </div>

        <div class="content">
            <p>Hello Admin,</p>
            
            <p>Great news! A new user has just subscribed to the {{ setting('site_name', 'CKLS') }} newsletter. Here are the details:</p>

            <div class="subscriber-info">
                <h3 style="margin-top: 0; color: #007bff;">📋 Subscriber Information</h3>
                
                <div class="info-row">
                    <span class="info-label">Email Address:</span>
                    <span class="info-value"><strong>{{ $newsletter->email }}</strong></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Subscription Date:</span>
                    <span class="info-value">{{ $newsletter->created_at->format('F j, Y') }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Subscription Time:</span>
                    <span class="info-value">{{ $newsletter->created_at->format('g:i A T') }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="info-value" style="color: #28a745;"><strong>✅ Active</strong></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Subscriber ID:</span>
                    <span class="info-value">#{{ $newsletter->id }}</span>
                </div>
            </div>

            <div class="timestamp">
                ⏰ <strong>Notification sent:</strong> {{ now()->format('F j, Y \\a\\t g:i A T') }}
            </div>

            <div class="stats-section">
                <div class="stats-title">📊 Newsletter Statistics</div>
                <div class="stats-number">{{ \App\Models\Newsletter::count() }}</div>
                <div class="stats-label">Total Subscribers</div>
            </div>

            <p><strong>Next Steps:</strong></p>
            <ul>
                <li>✅ Confirmation email has been automatically sent to the subscriber</li>
                <li>📝 The subscriber has been added to your mailing list</li>
                <li>📊 Newsletter statistics have been updated</li>
                <li>🔔 You can manage subscribers from the admin panel</li>
            </ul>

            <div class="action-buttons">
                <a href="{{ url('/admin/newsletters') }}" class="button">View All Subscribers</a>
                <a href="{{ url('/admin') }}" class="button button-secondary">Admin Dashboard</a>
            </div>
        </div>

        <div class="footer">
            <p><strong>{{ setting('site_name', 'CKLS') }} Admin Notification System</strong></p>
            <p style="font-size: 12px; color: #999; margin-top: 15px;">
                This is an automated notification sent to the admin email address.<br>
                Generated on {{ now()->format('F j, Y \\a\\t g:i A T') }}
            </p>
            <p style="font-size: 12px; color: #999;">
                Admin Email: {{ config('mail.admin_email', env('ADMIN_EMAIL', 'admin@example.com')) }}
            </p>
        </div>
    </div>
</body>
</html>