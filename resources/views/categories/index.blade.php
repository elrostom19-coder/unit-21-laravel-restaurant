@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<h2 class="mb-4 text-secondary">Categories</h2>
<div class="row">
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm border-0 p-4">
      <h5 class="mb-3 text-success">Add Category</h5>
      <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        <div class="mb-3">
          <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Category name" required>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <button type="submit" class="btn btn-success w-100">Save</button>
      </form>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card shadow-sm border-0 p-4">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
          <thead class="table-dark"><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead>
          <tbody>
            @forelse($categories as $category)
              <tr>
                <td>{{ $category->id }}</td>
                <td class="fw-semibold">{{ $category->name }}</td>
                <td>
                  <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center text-muted py-3">No categories yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
