<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - EliteTix</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        footer {
            margin-top: auto;
            background: white;
            border-top: 1px solid #dee2e6;
        }

        .card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    @include('partials.navigation')

    <div class="container main-content">
        @include('partials.flash-messages')

        @yield('content')
    </div>

    <footer class="py-3">
        <div class="container text-center">
            <span class="text-muted small">&copy; {{ date('Y') }} EliteTix Management System.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>