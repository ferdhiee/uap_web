@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">Dashboard</h1>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Articles</h5>
                    <p class="card-text">{{ $articlesCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Services</h5>
                    <p class="card-text">{{ $servicesCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Bookings</h5>
                    <p class="card-text">{{ $bookingsCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Active Users</h5>
                    <p class="card-text">{{ $usersCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    Recent Articles
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse($recentArticles as $article)
                            <li class="list-group-item">
                                <a href="{{ route('articles.show', $article->id) }}">{{ $article->title }}</a>
                                <small class="text-muted">{{ $article->created_at->diffForHumans() }}</small>
                            </li>
                        @empty
                            <li class="list-group-item">No articles yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    Recent Services
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse($recentServices as $service)
                            <li class="list-group-item">
                                <a href="{{ route('services.show', $service->id) }}">{{ $service->name }}</a>
                                <small class="text-muted">{{ $service->created_at->diffForHumans() }}</small>
                            </li>
                        @empty
                            <li class="list-group-item">No services yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection