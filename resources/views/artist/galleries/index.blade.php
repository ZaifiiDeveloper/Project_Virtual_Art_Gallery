<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>My Galleries</title>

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

                    <div class="row">
                        <div class="col-6">
                            <h1 class="h3 mb-3">My Galleries</h1>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('artist.galleries.create') }}" class="btn btn-outline-primary">New
                                Gallery</a>
                        </div>
                    </div>

                    @include('partials.alerts')

                    <div class="card">
                        <div class="card-body">
                            <style>
                                .gallery-card {
                                    position: relative;
                                    overflow: hidden;
                                    cursor: pointer;
                                    transition: transform 0.2s ease;
                                }

                                .gallery-card:hover {
                                    transform: scale(1.02);
                                }

                                .gallery-card img {
                                    width: 100%;
                                    height: 200px;
                                    object-fit: cover;
                                }

                                .gallery-overlay {
                                    position: absolute;
                                    top: 0;
                                    left: 0;
                                    right: 0;
                                    bottom: 0;
                                    background-color: rgba(0, 0, 0, 0.4);
                                    opacity: 0;
                                    display: flex;
                                    justify-content: center;
                                    align-items: center;
                                    transition: opacity 0.3s ease;
                                }

                                .gallery-card:hover .gallery-overlay {
                                    opacity: 1;
                                    backdrop-filter: blur(3px);
                                }

                                .gallery-overlay i {
                                    color: white;
                                    font-size: 2rem;
                                }

                                .gallery-name {
                                    padding: 10px;
                                    font-weight: bold;
                                    text-align: center;
                                    background-color: #f8f9fa;
                                }
                            </style>

                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                                @forelse($galleries as $gallery)
                                    <div class="col">
                                        <div class="card h-100 shadow-sm border-0">
                                            <div class="gallery-card"
                                                onclick="window.location='{{ route('artist.galleries.show', $gallery->id) }}'">
                                                <img src="{{ $gallery->cover_image ? asset('storage/' . $gallery->cover_image) : asset('template/img/gallery-placeholder.jpg') }}"
                                                    alt="Gallery Cover">

                                                <div class="gallery-overlay">
                                                    <i data-feather="eye"></i>
                                                </div>
                                            </div>

                                            <div class="p-3 pt-2">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <h5 class="card-title mb-0 text-dark">{{ $gallery->title }}</h5>

                                                    <div class="d-flex gap-1">
                                                        <a href="{{ route('artist.galleries.edit', $gallery->id) }}"
                                                            class="btn btn-sm btn-outline-primary py-0 px-2">
                                                            <i data-feather="edit" class="me-1"></i>
                                                        </a>

                                                        <a href="#"
                                                            class="btn btn-sm btn-outline-danger py-0 px-2"
                                                            onclick="event.stopPropagation(); event.preventDefault(); confirmDelete('delete-form-{{ $gallery->id }}')">
                                                            <i data-feather="trash" class="me-1"></i>
                                                        </a>

                                                        <form id="delete-form-{{ $gallery->id }}"
                                                            action="{{ route('artist.galleries.destroy', $gallery->id) }}"
                                                            method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                    </div>
                                                </div>

                                                <p class="card-subtitle small text-muted mb-0">
                                                    {{ $gallery->created_at->format('d M Y') }} |
                                                    {{ $gallery->artworks->count() }} artworks
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center">
                                        <p class="lead">No galleries found.</p>
                                    </div>
                                @endforelse
                            </div>

                        </div>
                    </div>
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
                    Are you sure you want to delete this gallery?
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

    <!-- ✅ Bootstrap Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ Feather Icons (if not included in app.js already) -->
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
