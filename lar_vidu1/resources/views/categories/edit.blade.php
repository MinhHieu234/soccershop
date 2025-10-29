@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Edit Category</h2>
  <a class="btn btn-primary" href="{{ route('categories.index') }}">Back</a>
</div>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
    </ul>
  </div>
@endif

<form action="{{ route('categories.update', $category->id) }}" method="POST">
  @csrf
  @method('PUT')
  <div class="form-group">
    <strong>Name:</strong>
    <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" placeholder="Name">
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
@endsection
