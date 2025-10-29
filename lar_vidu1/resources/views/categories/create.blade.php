@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Create New Category</h2>
  <a class="btn btn-primary" href="{{ route('categories.index') }}">Back</a>
</div>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
    </ul>
  </div>
@endif

<form action="{{ route('categories.store') }}" method="POST">
  @csrf
  <div class="form-group">
    <strong>Name:</strong>
    <input type="text" name="name" class="form-control" placeholder="Name" value="{{ old('name') }}">
  </div>
  <button type="submit" class="btn btn-success">Submit</button>
</form>
@endsection
