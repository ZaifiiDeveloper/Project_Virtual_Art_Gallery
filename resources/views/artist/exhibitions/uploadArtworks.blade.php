@extends('layouts.artist.main')

@section('content')
    <h3>Upload Artworks for: {{ $participation->exhibition->title }}</h3>

    <form action="{{ route('artist.exhibition.upload.store', $participation->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <input type="file" name="artworks[]" multiple required class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
@endsection
