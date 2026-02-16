@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h2 class="card-title">{{ $post->title }}</h2>
                            <p class="text-muted mb-2">
                                <span class="badge bg-secondary">{{ $post->category->name }}</span>
                            </p>
                            <small class="text-muted">Created on {{ $post->created_at->format('F j, Y \a\t g:i A') }}</small>
                        </div>
                    </div>

                    <hr>

                    <div class="post-content mb-4">
                        {!! nl2br(e($post->text)) !!}
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to Posts</a>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this post?')">Delete Post</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
