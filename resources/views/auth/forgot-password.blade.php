<x-guest-layout>
  <h5 class="mb-3 text-center">Forgot your password?</h5>
  <p class="text-muted small">Enter your email address and we will send you a link to choose a new password.</p>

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

  <form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
      <label for="email" class="form-label fw-semibold">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
    </div>
    <button type="submit" class="btn btn-primary w-100">Email password reset link</button>
  </form>
</x-guest-layout>
