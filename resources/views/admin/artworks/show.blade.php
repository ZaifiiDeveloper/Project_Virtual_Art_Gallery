@extends('layouts.admin.main')

@section('title', 'Artwork Detail')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">

            <div class="row">
                <div class="col-6">
                    <h1 class="h3 mb-3">Artwork Detail</h1>
                </div>
                <div class="col-6 text-end">
                    <a href="{{ route('admin.artworks.index') }}" class="btn btn-outline-primary">Back</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row g-4">
                        {{-- Artwork Image --}}
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('storage/' . $artwork->image_path) }}" alt="Profile Picture"
                                class="img-fluid rounded" style="max-width: 300px;">
                        </div>

                        {{-- Info Section --}}
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Title</th>
                                    <td>{{ $artwork->title }}</td>
                                </tr>
                                <tr>
                                    <th>Artist</th>
                                    <td>{{ $artwork->artist->user->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Category</th>
                                    <td>{{ $artwork->category->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td>{{ $artwork->description }}</td>
                                </tr>
                                <tr>
                                    <th>Price</th>
                                    <td> Rs {{ number_format($artwork->price, 0) }}</td>
                                </tr>

                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

@endsection
