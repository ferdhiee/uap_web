@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h1>{{ $article->title }}</h1>
                    <small class="text-muted">By {{ $article->author }} on {{ $article->created_at->format('F j, Y') }}</small>
                </div>
                <div class="card-body">
                    <div class="article-content">
                        {!! nl2br(e($article->content)) !!}
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-primary">Edit</a>
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this article?')">Delete</button>
                    </form>
                    <a href="{{ route('articles.index') }}" class="btn btn-secondary">Back to Articles</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection