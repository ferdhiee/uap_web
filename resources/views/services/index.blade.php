@extends('layouts.app')

@section('title', 'Wellness Services')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Wellness Services</h1>
        <a href="{{ route('services.create') }}" class="btn btn-primary">Create New Service</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse($services as $service)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $service->name }}</h5>
                        <p class="card-text">{{ Str::limit($service->description, 100) }}</p>
                        <p class="card-text"><strong>Price: ${{ $service->price }}</strong></p>
                        <p class="card-text"><small class="text-muted">Duration: {{ $service->duration }} minutes</small></p>
                        <a href="{{ route('services.show', $service->id) }}" class="btn btn-outline-primary">View Details</a>
                        <a href="{{ route('services.edit', $service->id) }}" class="btn btn-outline-secondary">Edit</a>
                        <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No services found.</div>
            </div>
        @endforelse
    </div>

    {{ $services->links() }}
</div>
@endsection