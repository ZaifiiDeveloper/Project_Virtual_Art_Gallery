@extends('layouts.admin.main')

@section('content')
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3">Add New Artwork</h1>

        <form action="{{ route('artworks.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-control" required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="artist_id" class="form-label">Artist</label>
                <select name="artist_id" class="form-control" required>
                    @foreach (App\Models\Artist::all() as $artist)
                        <option value="{{ $artist->id }}">{{ $artist->user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>
                <select name="category_id" class="form-control" required>
                    @foreach (App\Models\Category::all() as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price (optional)</label>
                <input type="number" name="price" class="form-control" min="0" step="0.01">
            </div>

            <div class="mb-3">
                <label for="image_path" class="form-label">Artwork Image</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            <button class="btn btn-success">Create Artwork</button>
        </form>
    </div>
@endsection
