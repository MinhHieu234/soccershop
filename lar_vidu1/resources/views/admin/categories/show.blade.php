@extends('layouts.app')
@section('content')
<h2>Chi tiết Danh mục</h2>
<a class="btn btn-secondary mb-3" href="{{ route('admin.categories.index') }}">← Quay lại</a>

<p><strong>ID:</strong> {{ $category->id }}</p>
<p><strong>Tên:</strong> {{ $category->name }}</p>
@endsection
