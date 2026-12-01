<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied | HALCÓN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-dark px-4 py-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
            <a class="navbar-brand fw-bold mb-0" href="{{ url('/') }}">HALCÓN</a>
            <span class="badge bg-primary">Staff Portal</span>
        </div>
        @auth
            <div class="d-flex align-items-center gap-3 text-white">
                <div class="text-end lh-sm">
                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                    <span class="badge bg-info text-dark" style="font-size: 0.7rem;">
                        {{ auth()->user()->role->name ?? 'User' }}
                    </span>
                </div>
                <a href="{{ url('/dashboard') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
            </div>
        @endauth
    </nav>

    <main class="container flex-grow-1 d-flex align-items-center justify-content-center py-5">
        <div class="card shadow-sm border-0" style="max-width: 520px; width: 100%;">
            <div class="card-header bg-dark text-white text-center py-3">
                <span class="fw-bold tracking-wide">HALCÓN</span>
                <div class="small text-secondary">Security & Role Access Control</div>
            </div>
            <div class="card-body p-4 p-md-5 text-center">
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 mb-3">
                    ACCESS RESTRICTED
                </span>
                <h1 class="display-3 fw-bold text-dark mb-1">403</h1>
                <h2 class="h5 fw-semibold text-dark mb-3">You do not have permission to access this module</h2>
                <p class="text-muted small mb-4">
                    Your current operational role is not authorized to view or perform actions in this section of the system.
                </p>

                <div class="alert alert-light border small text-secondary mb-4">
                    <strong>System detail:</strong>
                    {{ $exception->getMessage() ?: 'You do not have permission to access this module.' }}
                </div>

                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary px-4">Back to Dashboard</a>
                    @else
                        <a href="{{ url('/login') }}" class="btn btn-primary px-4">Staff Login</a>
                    @endauth
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary px-4">Order Tracking</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>