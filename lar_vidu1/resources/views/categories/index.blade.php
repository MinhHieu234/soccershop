@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Categories</h2>
  <a class="btn btn-success" href="{{ route('categories.create') }}">Create New Category</a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    @forelse($categories as $category)
      <tr>
        <td>{{ $category->id }}</td>
        <td>{{ $category->name }}</td>
        <td>
          <a class="btn btn-info btn-sm" href="{{ route('categories.show', $category->id) }}">Show</a>
          <a class="btn btn-primary btn-sm" href="{{ route('categories.edit', $category->id) }}">Edit</a>
          <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"
              onclick="return confirm('Delete this category?')">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="3" class="text-center">No data</td></tr>
    @endforelse
  </tbody>
</table>
@endsection
