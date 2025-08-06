@extends('layouts.admin.main')

@section('title', 'Total Galleries')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-6">
                    <h1 class="h3 mb-3">All Galleries</h1>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Gallery Title</th>
                                        <th>Artist</th>
                                        <th>Total Artworks</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($galleries as $index => $gallery)
                                        <tr>
                                            <td>{{ $galleries->firstItem() + $index }}</td>
                                            <td>{{ $gallery->title }}</td>
                                            <td>{{ $gallery->artist->name ?? 'N/A' }}</td>
                                            <td>{{ $gallery->artworks->count() }}</td>
                                            <td>{{ $gallery->created_at->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.galleries.show', $gallery->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="align-middle me-1" data-feather="eye"></i>View
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No galleries found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
