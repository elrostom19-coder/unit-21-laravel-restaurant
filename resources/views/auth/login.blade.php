<x-guest-layout>
  <h5 class="mb-4 text-center">Sign In</h5>

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
      <label for="email" class="form-label fw-semibold">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="username">
    </div>
    <div class="mb-3">
      <label for="password" class="form-label fw-semibold">Password</label>
      <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
    </div>
    <div class="form-check mb-3">
      <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
      <label for="remember_me" class="form-check-label">Remember me</label>
    </div>
    <button type="submit" class="btn btn-primary w-100">Log in</button>
  </form>

  <div class="d-flex justify-content-between mt-3">
    @if (Route::has('password.request'))
      <a class="small" href="{{ route('password.request') }}">Forgot your password?</a>
    @endif
    <a class="small" href="{{ route('register') }}">Create an account</a>
  </div>
</x-guest-layout>
