@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Create Category</h2>
  <a class="btn btn-secondary" href="{{ route('admin.categories.index') }}">Back</a>
</div>

<form method="POST" action="{{ route('admin.categories.store') }}">
  @csrf
  <div class="form-group">
    <label>Name</label>
    <input name="name" class="form-control" value="{{ old('name') }}" required>
    @error('name')<small class="text-danger">{{ $message }}</small>@enderror
  </div>
  <button class="btn btn-primary">Save</button>
</form>
@endsection
