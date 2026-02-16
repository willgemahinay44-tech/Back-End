@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Categories</h2>
                <a href="{{ route('categories.create') }}" class="btn btn-primary">Add Category</a>
            </div>
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <ul class="list-group">
                @forelse($categories as $category)
                    <li class="list-group-item">{{ $category->name }}</li>
                @empty
                    <li class="list-group-item text-muted">No categories found.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
