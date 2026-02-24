@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
    <h1>Edit User</h1>
    <div class="card">
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('users._form')
            <button class="btn btn-primary" type="submit">Update User</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
