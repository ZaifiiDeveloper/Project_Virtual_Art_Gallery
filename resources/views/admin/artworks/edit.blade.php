@extends('layouts.admin.main')

@section('content')
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3">Edit Artwork</h1>

        <form action="{{ route('admin.artworks.update', $artwork->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ $artwork->title }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-control" required>{{ $artwork->description }}</textarea>
            </div>

            <div class="mb-3">
                <label for="artist_id" class="form-label">Artist</label>
                <select name="artist_id" class="form-control">
                    @foreach (App\Models\Artist::all() as $artist)
                        <option value="{{ $artist->id }}" {{ $artwork->artist_id == $artist->id ? 'selected' : '' }}>
                            {{ $artist->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Change Image (optional)</label>
                <input type="file" name="image" class="form-control">
                <img src="{{ asset('storage/' . $artwork->image_path) }}" class="mt-2" width="100">
            </div>

            <button class="btn btn-primary">Update Artwork</button>
        </form>
    </div>
@endsection
