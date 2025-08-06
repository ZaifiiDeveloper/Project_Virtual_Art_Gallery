@extends('layouts.admin.main')

@section('title', 'Gallery Details')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">

            <div class="row mb-3">
                <div class="col-6">
                    <h1 class="h3">Gallery: {{ $gallery->title }}</h1>
                    <p class="text-muted mb-0">Created on {{ $gallery->created_at->format('d M Y') }}
                        {{-- <strong>{{ $gallery->artist->name ?? 'N/A' }}</strong> --}}
                    </p>
                </div>

                <div class="col-6 text-end">
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-primary">Back</a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title mb-2 text-dark">Gallery Title</h5>
                            <p class="card-text">{{ $gallery->title }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title mb-2 text-dark">Artist</h5>
                            <p class="card-text">{{ $gallery->artist->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title mb-2 text-dark">Total Artworks</h5>
                            <p class="card-text">{{ $gallery->artworks->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <h4 class="mb-3">Artworks in this Gallery</h4>
                    <div class="card">
                        <div class="card-body">
                            @if ($gallery->artworks->isEmpty())
                                <p class="text-muted text-center">No artworks in this gallery.</p>
                            @else
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Image</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($gallery->artworks as $index => $artwork)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $artwork->title }}</td>
                                                <td>
                                                    @if ($artwork->image_path)
                                                        <img src="{{ asset('storage/' . $artwork->image_path) }}"
                                                            alt="Artwork" width="60">
                                                    @else
                                                        <span class="text-muted">No image</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($artwork->status == 'approved')
                                                        <span class="badge bg-success">Approved</span>
                                                    @elseif($artwork->status == 'rejected')
                                                        <span class="badge bg-danger">Rejected</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">Pending</span>
                                                    @endif
                                                </td>
                                                <td>{{ $artwork->created_at->format('d M Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection
