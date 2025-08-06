<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Artists</title>

    <link rel="shortcut icon" href="{{ asset('template/img/icons/icon-48x48.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet" />
</head>

<body>
    <div class="wrapper">
        {{-- Sidebar --}}
        @include('partials.admin.sidebar')

        <div class="main">
            {{-- Topbar --}}
            @include('partials.admin.topbar')

            <main class="content">
                <div class="container-fluid p-0">

                    <div class="row mb-3">
                        <div class="col">
                            <h1 class="h3">All Registered Artists</h1>
                        </div>
                    </div>

                    {{-- Alerts --}}
                    @include('partials.alerts')

                    <div class="card">
                        <div class="card-body">
                            <table class="table table-hover table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        {{-- <th>Name</th> --}}
                                        <th>Email</th>
                                        <th>Username</th>
                                        <th>Status</th>
                                        <th>Registered At</th>
                                        <th>Manage</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($artists as $index => $artist)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            {{-- <td>{{ $artist->name }}</td> --}}
                                            <td>{{ $artist->email }}</td>
                                            <td>{{ $artist->artist->username ?? '-' }}</td>

                                            {{-- Status --}}
                                            <td>
                                                @if ($artist->artist && $artist->artist->status === 'approved')
                                                    <span class="badge bg-success">Approved</span>
                                                @elseif($artist->artist && $artist->artist->status === 'rejected')
                                                    <span class="badge bg-danger">Rejected</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @endif
                                            </td>

                                            <td>{{ $artist->created_at->format('d M Y') }}</td>

                                            {{-- View/Delete Column --}}
                                            <td>
                                                <a href="{{ route('admin.artists.show', $artist->id) }}"
                                                    class="btn btn-info btn-sm">
                                                    <i class="align-middle" data-feather="eye"></i>
                                                </a>

                                                <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal" data-id="{{ $artist->id }}">
                                                    <i class="align-middle" data-feather="trash"></i>
                                                </button>
                                            </td>

                                            {{-- Approval Actions Column --}}
                                            <td>
                                                @if ($artist->artist && $artist->artist->status === 'pending')
                                                    <form action="{{ route('admin.artists.approve', $artist->id) }}"
                                                        method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit"
                                                            class="btn btn-success btn-sm">Approve</button>
                                                    </form>

                                                    <form action="{{ route('admin.artists.reject', $artist->id) }}"
                                                        method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit"
                                                            class="btn btn-danger btn-sm">Reject</button>
                                                    </form>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">No artists found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>

                            {{-- Pagination --}}
                            <div class="mt-3">
                                {{ $artists->links() }}
                            </div>
                        </div>
                    </div>

                </div>
            </main>

            {{-- Footer --}}
            @include('partials.admin.footer')

        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="deleteArtistForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete this artist?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <!-- Scripts -->
    <script src="{{ asset('template/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.getElementById('deleteArtistForm');
            const deleteModal = document.getElementById('confirmDeleteModal');

            deleteModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const artistId = button.getAttribute('data-id');
                const action = `{{ url('admin/artists') }}/${artistId}`;
                deleteForm.setAttribute('action', action);
            });

            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>

</body>

</html>
