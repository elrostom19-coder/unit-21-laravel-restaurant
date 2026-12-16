@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-1 text-secondary">Dashboard</h2>
<p class="text-secondary mb-4">Signed in as {{ auth()->user()->name }} ({{ auth()->user()->role }}).</p>

<div class="row g-4">
  <div class="col-md-6">
    <div class="card shadow-sm border-0 p-4">
      <h5 class="mb-3">Manage the menu</h5>
      <a href="{{ route('categories.index') }}" class="btn btn-outline-primary w-100 mb-2">Categories</a>
      <a href="{{ route('meals.index') }}" class="btn btn-outline-success w-100 mb-2">Meals</a>
      <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100">Public menu</a>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card shadow-sm border-0 p-4">
      <h5 class="mb-3">Your account</h5>
      <p class="mb-1"><span class="text-secondary">Name:</span> {{ auth()->user()->name }}</p>
      <p class="mb-1"><span class="text-secondary">Email:</span> {{ auth()->user()->email }}</p>
      <p class="mb-0"><span class="text-secondary">Role:</span> {{ auth()->user()->role }}</p>
    </div>
  </div>
</div>
@endsection
