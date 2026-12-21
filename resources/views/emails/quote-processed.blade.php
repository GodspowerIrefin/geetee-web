@php($name = $quoteRequest->full_name)
<div style="font-family: Arial, sans-serif; color:#111;">
    <h2 style="margin:0 0 12px;">Your Quote is Ready</h2>
    <p style="margin:0 0 8px;">Hi {{ $name }},</p>
    <p style="margin:0 0 12px;">
        Thank you for your request. We have processed your quote based on the selected projects.
        The detailed quote is attached as a PDF to this email.
    </p>

    <h3 style="margin:16px 0 8px;">Summary</h3>
    <ul style="margin:0 0 12px; padding-left:18px;">
        <li><strong>Quote ID:</strong> {{ $quoteRequest->id }}</li>
        <li><strong>Requester:</strong> {{ $quoteRequest->full_name }} ({{ $quoteRequest->email }})</li>
        <li><strong>Projects Selected:</strong> {{ $projects->count() }}</li>
    </ul>

    <table width="100%" cellspacing="0" cellpadding="8" style="border-collapse:collapse; border:1px solid #ddd;">
        <thead>
        <tr style="background:#f5f5f5; text-align:left;">
            <th style="border:1px solid #ddd;">Title</th>
            <th style="border:1px solid #ddd;">Type</th>
            <th style="border:1px solid #ddd;">Service</th>
            <th style="border:1px solid #ddd;">Budget</th>
        </tr>
        </thead>
        <tbody>
        @foreach($projects as $project)
            <tr>
                <td style="border:1px solid #ddd;">{{ $project->title }}</td>
                <td style="border:1px solid #ddd;">{{ $project->project_type_display }}</td>
                <td style="border:1px solid #ddd;">{{ optional($project->service)->title }}</td>
                <td style="border:1px solid #ddd;">{{ $project->budget ? number_format($project->budget, 2) : '—' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p style="margin:12px 0 0;">Best regards,<br>Geetee Team</p>
</div>

