@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <div class="row" style="justify-content: space-between; margin-bottom: 12px;">
        <h1 style="margin: 0;">User Management</h1>
        <a href="{{ route('users.create') }}" class="btn btn-primary">Add User</a>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('users.index') }}" class="row">
            <input type="text" name="search" placeholder="Search name/email/role" value="{{ request('search') }}">
            <select name="status">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>

        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $user->role)) }}</td>
                        <td>
                            @if($user->status)
                                <span class="badge badge-ok">Active</span>
                            @else
                                <span class="badge badge-off">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="row">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Edit</a>
                                <form method="POST" action="{{ route('users.toggle-status', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary">{{ $user->status ? 'Deactivate' : 'Activate' }}</button>
                                </form>
                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $users->links() }}
    </div>
@endsection
