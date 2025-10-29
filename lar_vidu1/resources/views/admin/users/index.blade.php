@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>Danh sách người dùng</h3>
  <a href="{{ route('admin.users.create') }}" class="btn btn-success">+ Thêm mới</a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-hover">
  <thead class="thead-light">
    <tr>
      <th>ID</th>
      <th>Tên</th>
      <th>Email</th>
      <th>Vai trò</th>
      <th>Thao tác</th>
    </tr>
  </thead>
  <tbody>
    @foreach($users as $user)
      <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ ucfirst($user->role) }}</td>
        <td>
          <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary">Sửa</a>
          <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline" onsubmit="return confirm('Xác nhận xóa?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Xóa</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
