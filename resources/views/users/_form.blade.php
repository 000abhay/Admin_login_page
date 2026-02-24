@php
    $editing = isset($user);
@endphp

<div class="field">
    <label for="name">Name</label>
    <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
    @error('name')<div class="error">{{ $message }}</div>@enderror
</div>

<div class="field">
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
    @error('email')<div class="error">{{ $message }}</div>@enderror
</div>

<div class="field">
    <label for="password">{{ $editing ? 'New Password (optional)' : 'Password' }}</label>
    <input id="password" type="password" name="password" {{ $editing ? '' : 'required' }}>
    @error('password')<div class="error">{{ $message }}</div>@enderror
</div>

<div class="field">
    <label for="password_confirmation">Confirm Password</label>
    <input id="password_confirmation" type="password" name="password_confirmation" {{ $editing ? '' : 'required' }}>
</div>

<div class="field">
    <label for="role">Role</label>
    <select id="role" name="role" required>
        <option value="super_admin" @selected(old('role', $user->role ?? '') === 'super_admin')>Super Admin</option>
        <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin</option>
        <option value="editor" @selected(old('role', $user->role ?? '') === 'editor')>Editor</option>
    </select>
    @error('role')<div class="error">{{ $message }}</div>@enderror
</div>

<div class="field">
    <label for="status">Status</label>
    <select id="status" name="status" required>
        <option value="1" @selected((string) old('status', isset($user) ? (int) $user->status : 1) === '1')>Active</option>
        <option value="0" @selected((string) old('status', isset($user) ? (int) $user->status : 1) === '0')>Inactive</option>
    </select>
    @error('status')<div class="error">{{ $message }}</div>@enderror
</div>
