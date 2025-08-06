@extends('layouts.admin.main')

@section('title', 'Artworks')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-6">
                    <h1 class="h3 mb-3">Artworks</h1>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Artist</th>
                                        <th>Category</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($artworks as $artwork)
                                        <tr>
                                            <td>
                                                <img src="{{ asset('storage/' . $artwork->image_path) }}" width="60"
                                                    height="60" class="rounded-circle" />
                                            </td>
                                            <td>{{ $artwork->title }}</td>
                                            <td>{{ $artwork->artist->name ?? 'N/A' }}</td>
                                            <td>{{ $artwork->category->name ?? 'N/A' }}</td>
                                            <td>{{ $artwork->created_at->format('d M Y') }}</td>

                                            {{-- <td>
                                                @if ($artwork->status === 'pending')
                                                    <form action="{{ route('admin.artworks.approve', $artwork->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <button class="btn btn-sm btn-success">Approve</button>
                                                    </form>

                                                    <form action="{{ route('admin.artworks.reject', $artwork->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <button class="btn btn-sm btn-danger">Reject</button>
                                                    </form>
                                                @else
                                                    <span
                                                        class="badge bg-{{ $artwork->status === 'approved' ? 'success' : 'danger' }}">
                                                        {{ ucfirst($artwork->status) }}
                                                    </span>
                                                @endif
                                            </td> --}}

                                            <td>
                                                {{-- ✅ Only View Allowed for Admin --}}
                                                <a href="{{ route('admin.artworks.show', $artwork->id) }}"
                                                    class="btn btn-info">
                                                    <i class="align-middle" data-feather="eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
