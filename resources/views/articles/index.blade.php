@extends('layouts.app')

@section('title', 'Wellness Articles')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Wellness Articles</h1>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">Create New Article</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse($articles as $article)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text">{{ Str::limit($article->content, 100) }}</p>
                        <p class="card-text"><small class="text-muted">By {{ $article->author }} on {{ $article->created_at->format('M d, Y') }}</small></p>
                        <a href="{{ route('articles.show', $article->id) }}" class="btn btn-outline-primary">Read More</a>
                        <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-outline-secondary">Edit</a>
                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No articles found.</div>
            </div>
        @endforelse
    </div>

    {{ $articles->links() }}
</div>
@endsection