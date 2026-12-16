<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Restaurant Menu</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home') }}">Restaurant Menu</a>
      <div class="navbar-nav ms-auto">
        @auth
          <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
          <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button class="btn btn-link nav-link" type="submit">Logout</button>
          </form>
        @else
          <a class="nav-link" href="{{ route('login') }}">Log in</a>
          <a class="nav-link" href="{{ route('register') }}">Register</a>
        @endauth
      </div>
    </div>
  </nav>

  <div class="container pb-5">
    <h2 class="mb-4 text-secondary">Our Menu</h2>
    <div class="row">
      @forelse($meals as $meal)
        <div class="col-md-4 mb-4">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
              <span class="badge bg-secondary mb-2">{{ $meal->category->name }}</span>
              <h4 class="card-title text-primary">{{ $meal->name }}</h4>
              <h5 class="fw-bold text-success mt-3">${{ number_format($meal->price, 2) }}</h5>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center"><p class="text-muted fs-5">No meals added yet.</p></div>
      @endforelse
    </div>
  </div>
</body>
</html>
