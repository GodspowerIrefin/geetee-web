<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to Admin Login...</title>
    <script>
        // Immediately redirect to admin login
        window.location.href = '{{ route("admin.login") }}';
    </script>
</head>
<body>
    <div style="text-align: center; padding: 50px; font-family: Arial, sans-serif;">
        <h2>Redirecting to Admin Login...</h2>
        <p>If you are not redirected automatically, <a href="{{ route('admin.login') }}">click here</a>.</p>
    </div>
</body>
</html>