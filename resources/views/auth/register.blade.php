<x-guest-layout>
  <h5 class="mb-4 text-center">Create an Account</h5>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="mb-3">
      <label for="name" class="form-label fw-semibold">Name</label>
      <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus autocomplete="name">
    </div>
    <div class="mb-3">
      <label for="email" class="form-label fw-semibold">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autocomplete="username">
    </div>
    <div class="mb-3">
      <label for="password" class="form-label fw-semibold">Password</label>
      <input id="password" type="password" name="password" class="form-control" required autocomplete="new-password">
    </div>
    <div class="mb-3">
      <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
      <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
    </div>
    <button type="submit" class="btn btn-success w-100">Register</button>
  </form>

  <p class="text-center mt-3 mb-0"><a class="small" href="{{ route('login') }}">Already registered?</a></p>
</x-guest-layout>
