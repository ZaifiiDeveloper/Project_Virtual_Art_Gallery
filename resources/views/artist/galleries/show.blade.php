<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>{{ $gallery->title }} - Gallery Details</title>

    <link rel="shortcut icon" href="{{ asset('template/img/icons/icon-48x48.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet" />
</head>

<body>
    <div class="wrapper">
        {{-- Sidebar --}}
        @include('partials.artist.sidebar')

        <div class="main">
            {{-- Topbar --}}
            @include('partials.artist.topbar')

            <main class="content">
                <div class="container-fluid p-0">
                    <div class="row mb-3">
                        <div class="card shadow-sm mb-4">
                            <div
                                class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                                <h3 class="h3 mb-3 mb-md-0">{{ $gallery->title }}</h3>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('artist.galleries.index') }}"
                                        class="btn btn-outline-secondary">Back</a>

                                    <!-- Add Artwork Dropdown -->
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-primary dropdown-toggle"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            Add Artwork
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item"
                                                    href="{{ route('artist.gallery.artworks.create', $gallery->id) }}">
                                                    Add Existing Artwork
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="{{ route('artist.gallery.artworks.upload', $gallery->id) }}">
                                                    Upload New Artwork
                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>

                        @include('partials.alerts')

                        @if ($gallery->artworks->count())
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                                @foreach ($gallery->artworks as $artwork)
                                    <div class="col">
                                        <div class="card h-100 shadow-sm">
                                            <img src="{{ asset('storage/' . $artwork->image_path) }}"
                                                class="card-img-top" style="height: 200px; object-fit: cover;"
                                                alt="Artwork">

                                            <div class="card-body p-3">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <h5 class="card-title mb-0 text-dark">{{ $artwork->title }}</h5>

                                                    <!-- Delete Button -->
                                                    <a href="#" class="btn btn-sm btn-outline-danger"
                                                        onclick="event.preventDefault(); confirmDelete('delete-form-{{ $artwork->id }}')"
                                                        title="Remove Artwork">
                                                        <i data-feather="trash" class="me-1"></i> Remove
                                                    </a>
                                                </div>

                                                <p class="card-text small text-muted mb-0">
                                                    {{ $artwork->created_at->format('d M Y') }}
                                                </p>
                                            </div>

                                            <form id="delete-form-{{ $artwork->id }}"
                                                action="{{ route('artist.gallery.artworks.detach', [$gallery->id, $artwork->id]) }}"
                                                method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        @else
                            <div class="alert alert-info mt-3">
                                No artworks found in this gallery yet.
                            </div>
                        @endif
                    </div>
            </main>

            {{-- Footer --}}
            @include('partials.artist.footer')
        </div>
    </div>


    {{-- ⭐️ START DELETE CONFIRMATION MODAL --}}
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this artwork?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button id="confirmDeleteBtn" type="button" class="btn btn-danger">Delete</button>
                </div>
            </div>
        </div>
    </div>
    {{-- ⭐️ END DELETE CONFIRMATION MODAL --}}

    <!-- ✅ Core App JS (includes Bootstrap, feather icons, etc.) -->
    <script src="{{ asset('template/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>

    <!-- ✅ Delete Confirmation Script -->
    <script>
        let deleteFormId = null;

        function confirmDelete(formId) {
            deleteFormId = formId;
            const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
            modal.show();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            if (confirmDeleteBtn) {
                confirmDeleteBtn.addEventListener('click', function() {
                    if (deleteFormId) {
                        document.getElementById(deleteFormId).submit();
                    }
                });
            }
        });
    </script>

    {{-- ⭐️ END DELETE SCRIPT --}}

</body>

</html>
