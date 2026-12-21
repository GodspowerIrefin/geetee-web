<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Subscription Confirmation</title>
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
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .welcome-title {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .content {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 30px;
        }
        .highlight {
            background-color: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
            margin: 20px 0;
        }
        .subscription-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 14px;
            color: #666;
        }
        .button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .social-links {
            margin-top: 20px;
        }
        .social-links a {
            color: #007bff;
            text-decoration: none;
            margin: 0 10px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">{{ setting('site_name', 'CKLS') }}</div>
            <h1 class="welcome-title">Welcome to Our Newsletter! 🎉</h1>
        </div>

        <div class="content">
            <p>Dear Valued Subscriber,</p>
            
            <p>Thank you for subscribing to our newsletter! We're thrilled to have you join our community of engaged readers who stay informed about the latest updates, insights, and exclusive content.</p>

            <div class="highlight">
                <strong>Your subscription is now active!</strong> You'll receive our carefully curated content directly in your inbox.
            </div>

            <div class="subscription-details">
                <h3>Subscription Details:</h3>
                <ul>
                    <li><strong>Email:</strong> {{ $newsletter->email }}</li>
                    <li><strong>Subscribed on:</strong> {{ $newsletter->created_at->format('F j, Y \\a\\t g:i A') }}</li>
                    <li><strong>Status:</strong> Active</li>
                </ul>
            </div>

            <p>Here's what you can expect from our newsletter:</p>
            <ul>
                <li>📧 Regular updates about our latest content and features</li>
                <li>🎯 Exclusive insights and tips</li>
                <li>🔔 Important announcements and news</li>
                <li>💡 Special offers and promotions (when available)</li>
            </ul>

            <p>We respect your privacy and will never share your email address with third parties. You can unsubscribe at any time by clicking the unsubscribe link in any of our emails.</p>

            <div style="text-align: center;">
                <a href="{{ url('/') }}" class="button">Visit Our Website</a>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for joining us!</p>
            <p><strong>{{ setting('site_name', 'CKLS') }} Team</strong></p>
            
            @if(setting('contact_email'))
            <p>Questions? Contact us at <a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></p>
            @endif
            
            <div class="social-links">
                @if(setting('social_facebook_url'))
                    <a href="{{ setting('social_facebook_url') }}">Facebook</a>
                @endif
                @if(setting('social_twitter_url'))
                    <a href="{{ setting('social_twitter_url') }}">Twitter</a>
                @endif
                @if(setting('social_instagram_url'))
                    <a href="{{ setting('social_instagram_url') }}">Instagram</a>
                @endif
                @if(setting('social_linkedin_url'))
                    <a href="{{ setting('social_linkedin_url') }}">LinkedIn</a>
                @endif
            </div>
            
            <p style="margin-top: 20px; font-size: 12px; color: #999;">
                This email was sent to {{ $newsletter->email }} because you subscribed to our newsletter.
                <br>© {{ date('Y') }} {{ setting('site_name', 'CKLS') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>