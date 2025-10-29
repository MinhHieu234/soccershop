{{-- admin/users/_form.blade.php --}}

<div class="form-group">
  <label for="name">Tên người dùng</label>
  <input type="text" name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
</div>

<div class="form-group">
  <label for="email">Email</label>
  <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
</div>

@if(!isset($user))
<div class="form-group">
  <label for="password">Mật khẩu</label>
  <input type="password" name="password" class="form-control" required>
</div>
@endif

<div class="form-group">
  <label for="role">Vai trò</label>
  <select name="role" class="form-control" required>
    <option value="customer" {{ old('role', $user->role ?? '') == 'customer' ? 'selected' : '' }}>Customer</option>
    <option value="admin" {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
  </select>
</div>
