@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Show Category</h2>
  <a class="btn btn-primary" href="{{ route('categories.index') }}">Back</a>
</div>

<div class="form-group">
  <strong>Name:</strong>
  <div>{{ $category->name }}</div>
</div>
@endsection
