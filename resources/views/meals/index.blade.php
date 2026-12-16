@extends('layouts.admin')

@section('title', 'Meals')

@section('content')
<h2 class="mb-4 text-secondary">Meals</h2>
<div class="row">
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm border-0 p-4">
      <h5 class="mb-3 text-success">Add Meal</h5>
      <form method="POST" action="{{ route('meals.store') }}">
        @csrf
        <div class="mb-3">
          <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Meal name" required>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
          </select>
          @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" class="form-control @error('price') is-invalid @enderror" placeholder="Price" required>
          @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <button type="submit" class="btn btn-success w-100">Save Meal</button>
      </form>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card shadow-sm border-0 p-4">
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Action</th></tr>
          </thead>
          <tbody>
            @forelse($meals as $meal)
              <tr>
                <td>{{ $meal->id }}</td>
                <td class="fw-semibold">{{ $meal->name }}</td>
                <td><span class="badge bg-info text-dark">{{ $meal->category->name }}</span></td>
                <td>${{ number_format($meal->price, 2) }}</td>
                <td>
                  <form action="{{ route('meals.destroy', $meal) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this meal?')">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-3">No meals yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
