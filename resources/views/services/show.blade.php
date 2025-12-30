@extends('layouts.app')

@section('title', $service->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h1>{{ $service->name }}</h1>
                </div>
                <div class="card-body">
                    <p class="lead">{{ $service->description }}</p>
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Price: ${{ $service->price }}</h4>
                        </div>
                        <div class="col-md-6">
                            <h4>Duration: {{ $service->duration }} minutes</h4>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('services.edit', $service->id) }}" class="btn btn-primary">Edit</a>
                    <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this service?')">Delete</button>
                    </form>
                    <a href="{{ route('services.index') }}" class="btn btn-secondary">Back to Services</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection