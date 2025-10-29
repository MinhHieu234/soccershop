@extends('layouts.app')

@section('content')
<h2>Thêm Danh mục</h2>
<a class="btn btn-secondary mb-3" href="{{ route('admin.categories.index') }}">← Quay lại</a>

@if ($errors->any())
  <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form action="{{ route('admin.categories.store') }}" method="POST">
  @csrf
  <div class="form-group">
    <label>Tên</label>
    <input name="name" class="form-control" value="{{ old('name') }}">
  </div>
  <button class="btn btn-success mt-2">Lưu</button>
</form>
@endsection
