<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $replySubject }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 640px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f8f9fa; padding: 20px; border-radius: 6px; margin-bottom: 20px; }
        .content { background-color: #ffffff; padding: 20px; border: 1px solid #dee2e6; border-radius: 6px; }
        .message { background: #f8f9fa; border-left: 4px solid #007bff; padding: 15px; border-radius: 6px; white-space: pre-wrap; }
        .footer { margin-top: 24px; font-size: 12px; color: #6c757d; border-top: 1px solid #eee; padding-top: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ setting('site_name', 'CKLS') }} – Response to Your Inquiry</h2>
        <p>Dear {{ $contact->name }},</p>
    </div>

    <div class="content">
        @if(!empty($contact->subject))
            <p><strong>Regarding:</strong> {{ $contact->subject }}</p>
        @endif

        <div class="message">{!! nl2br(e($replyMessage)) !!}</div>

        <p style="margin-top: 16px;">If you have any follow-up questions, just reply to this email.</p>
        <p>Best regards,<br>{{ setting('site_name', 'CKLS') }} Team</p>
    </div>

    <div class="footer">
        <p>Sent on {{ now()->format('F j, Y \a\t g:i A') }}</p>
    </div>
</body>
</html>

