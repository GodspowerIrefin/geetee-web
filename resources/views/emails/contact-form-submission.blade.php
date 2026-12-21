<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Contact Form Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        .field {
            margin-bottom: 15px;
        }
        .field-label {
            font-weight: bold;
            color: #495057;
            margin-bottom: 5px;
        }
        .field-value {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 3px;
            border-left: 3px solid #007bff;
        }
        .message-content {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #28a745;
            white-space: pre-wrap;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>New Contact Form Submission</h2>
        <p>You have received a new message through the CKLS website contact form.</p>
    </div>

    <div class="content">
        <div class="field">
            <div class="field-label">Name:</div>
            <div class="field-value">{{ $contact->name }}</div>
        </div>

        <div class="field">
            <div class="field-label">Email:</div>
            <div class="field-value">{{ $contact->email }}</div>
        </div>

        @if($contact->phone)
        <div class="field">
            <div class="field-label">Phone:</div>
            <div class="field-value">{{ $contact->phone }}</div>
        </div>
        @endif

        @if($contact->service_required)
        <div class="field">
            <div class="field-label">Service Required:</div>
            <div class="field-value">{{ $contact->service_required }}</div>
        </div>
        @endif

        @if($contact->preferred_datetime)
        <div class="field">
            <div class="field-label">Preferred Date/Time:</div>
            <div class="field-value">{{ optional($contact->preferred_datetime)->format('F j, Y \a\t g:i A') }}</div>
        </div>
        @endif

        @if($contact->agency_name_ori)
        <div class="field">
            <div class="field-label">Agency Name & ORI:</div>
            <div class="field-value">{{ $contact->agency_name_ori }}</div>
        </div>
        @endif

        @if($contact->location)
        <div class="field">
            <div class="field-label">Location (for mobile):</div>
            <div class="field-value">{{ $contact->location }}</div>
        </div>
        @endif

        <div class="field">
            <div class="field-label">Subject:</div>
            <div class="field-value">{{ $contact->subject }}</div>
        </div>

        <div class="field">
            <div class="field-label">Message:</div>
            <div class="message-content">{{ $contact->message }}</div>
        </div>

        @if($contact->notes)
        <div class="field">
            <div class="field-label">Notes:</div>
            <div class="message-content">{{ $contact->notes }}</div>
        </div>
        @endif

        <div class="field">
            <div class="field-label">Submitted:</div>
            <div class="field-value">{{ $contact->created_at->format('F j, Y \\a\\t g:i A') }}</div>
        </div>

        @if($contact->ip_address)
        <div class="field">
            <div class="field-label">IP Address:</div>
            <div class="field-value">{{ $contact->ip_address }}</div>
        </div>
        @endif
    </div>

    <div class="footer">
        <p>This email was automatically generated from the CKLS website contact form.</p>
        <p>You can manage contact submissions in the admin panel: <a href="{{ url('/admin/contacts') }}">Admin Contacts</a></p>
    </div>
</body>
</html>
