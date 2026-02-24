@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard Overview</h1>

    <div class="grid grid-3">
        <div class="card">
            <h3>Total Users</h3>
            <p>{{ $totalUsers }}</p>
        </div>
        <div class="card">
            <h3>Active Users</h3>
            <p>{{ $activeUsers }}</p>
        </div>
        <div class="card">
            <h3>Admin Users</h3>
            <p>{{ $adminUsers }}</p>
        </div>
    </div>

    <div class="card" style="margin-top: 16px;">
        <h3>Recent Logins</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Last Login</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLogins as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->last_login_at?->format('d M Y h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">No recent logins found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
