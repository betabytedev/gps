<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>404 - Page Not Found</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #ffff;
            color: #000;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .error-container {
            text-align: center;
            max-width: 600px;
        }
        .error-code {
            font-size: 120px;
            font-weight: bold;
            color: #112240;
        }
        .error-text {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .error-subtext {
            font-size: 16px;
            color: #000;
        }
        .btn-danger {
            background-color: #112240;
            border-color: #112240;
        }
        .btn-danger:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

    <div class="error-container px-3">
        <div class="error-code">404</div>
        <div class="error-text">Page Not Found</div>
        <div class="error-subtext">Sorry, the page you are looking for might have been removed or is temporarily unavailable.</div>
        <a href="{{ url('/') }}" class="btn btn-danger mt-4">← Back to Home</a>
    </div>

</body>
</html>
