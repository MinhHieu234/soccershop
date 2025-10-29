@extends('layouts.app')

@section('content')
<h3>Chỉnh sửa người dùng</h3>

<form action="{{ route('admin.users.update', $user) }}" method="POST">
  @csrf
  @method('PUT')
  @include('admin.users._form') {{-- Include form dùng chung --}}
  <button class="btn btn-primary mt-3">Cập nhật</button>
</form>
@endsection
