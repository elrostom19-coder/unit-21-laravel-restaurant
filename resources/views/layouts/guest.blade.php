<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'Restaurant Portal') }}</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <div class="container py-5" style="max-width: 460px;">
    <div class="text-center mb-4">
      <a href="{{ route('home') }}" class="h4 text-decoration-none fw-bold text-dark">Restaurant Portal</a>
    </div>
    <div class="card shadow-sm border-0 p-4">
      {{ $slot }}
    </div>
  </div>
</body>
</html>
