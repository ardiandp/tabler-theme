@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">User Profile</h3>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <strong>Name:</strong> {{ $user->name }}
        </div>
        <div class="mb-3">
            <strong>Email:</strong> {{ $user->email }}
        </div>
        @if(isset($user->role))
        <div class="mb-3">
            <strong>Role:</strong> {{ $user->role->name }}
        </div>
        @endif
        <div class="mb-3">
            <a href="{{ route('home') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
