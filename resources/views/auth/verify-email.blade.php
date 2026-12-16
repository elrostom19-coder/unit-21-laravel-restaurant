<x-guest-layout>
  <h5 class="mb-3 text-center">Verify Your Email</h5>
  <p class="text-muted small">Thanks for registering. Confirm your address using the link we emailed you.</p>

  @if (session('status') == 'verification-link-sent')
    <div class="alert alert-success">A new verification link has been sent to your email address.</div>
  @endif

  <div class="d-flex justify-content-between align-items-center">
    <form method="POST" action="{{ route('verification.send') }}">
      @csrf
      <button type="submit" class="btn btn-outline-primary btn-sm">Resend verification email</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn btn-link btn-sm">Log out</button>
    </form>
  </div>
</x-guest-layout>
