@extends('layouts.app')
@section('content')
<h2>Sửa Danh mục</h2>
<a class="btn btn-secondary mb-3" href="{{ route('admin.categories.index') }}">← Quay lại</a>

@if ($errors->any())
  <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
  @csrf @method('PUT')
  <div class="form-group">
    <label>Tên</label>
    <input name="name" class="form-control" value="{{ old('name', $category->name) }}">
  </div>
  <button class="btn btn-primary mt-2">Cập nhật</button>
</form>
@endsection
