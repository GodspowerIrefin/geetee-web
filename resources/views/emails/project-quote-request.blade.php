<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Project Quote Request</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { max-width: 640px; margin: 0 auto; padding: 20px; }
        h1 { font-size: 20px; }
        h2 { font-size: 16px; margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f7f7f7; }
        .small { color: #666; }
    </style>
    </head>
<body>
    <div class="container">
        <h1>{{ $isAdminCopy ? 'New Project Quote Request' : 'Your Project Quote Request' }}</h1>
        <p class="small">{{ now()->toDayDateTimeString() }}</p>

        <h2>Requester Details</h2>
        <table>
            <tr><th>Full Name</th><td>{{ $data['full_name'] ?? '' }}</td></tr>
            <tr><th>Organization</th><td>{{ $data['organization'] ?? '—' }}</td></tr>
            <tr><th>Address</th><td>{{ $data['address'] ?? '' }}</td></tr>
            <tr><th>Phone</th><td>{{ $data['phone'] ?? '' }}</td></tr>
            <tr><th>Email</th><td>{{ $data['email'] ?? '' }}</td></tr>
        </table>

        @if (!empty($data['notes']))
            <h2>Notes</h2>
            <p>{{ $data['notes'] }}</p>
        @endif

        <h2>Selected Projects</h2>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Service</th>
                    <th>Budget</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $project)
                    <tr>
                        <td>{{ $project->title }}</td>
                        <td>{{ $project->project_type_display }}</td>
                        <td>{{ optional($project->service)->title ?? '—' }}</td>
                        <td>{{ $project->budget ? '$' . number_format($project->budget, 2) : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if(!$isAdminCopy)
            <p class="small">We’ll review your request and follow up shortly.</p>
        @else
            <p class="small">Admin copy — consider assigning follow-up.</p>
        @endif
    </div>
</body>
</html>

