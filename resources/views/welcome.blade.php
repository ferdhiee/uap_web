@extends('layouts.app')

@section('content')
<div class="text-center">
    <h1 class="text-4xl font-bold mb-4">Welcome to Bloom Wellness</h1>
    <p class="text-lg mb-6">Your wellness journey starts here.</p>

    @guest
        <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
        <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
    @else
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Go to Dashboard</a>
    @endguest
</div>
@endsection
