@extends('layouts.admin')

@section('title', 'Create User')

@section('content')
    <h1>Create User</h1>
    <div class="card">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            @include('users._form')
            <button class="btn btn-success" type="submit">Save User</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
