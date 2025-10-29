@extends('layouts.app')

@section('content')
<h3>Thêm người dùng</h3>

<form action="{{ route('admin.users.store') }}" method="POST">
  @csrf
  @include('admin.users._form') {{-- Include form dùng chung --}}
  <button class="btn btn-success mt-3">Lưu</button>
</form>
@endsection
