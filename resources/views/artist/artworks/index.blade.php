<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>My Artworks</title>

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
                            <h1 class="h3 mb-3">My Artworks</h1>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('artist.artworks.create') }}" class="btn btn-outline-primary">Add
                                Artwork</a>
                        </div>
                    </div>

                    @include('partials.alerts')

                    <div class="card">
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($artworks as $artwork)
                                        <tr>
                                            <td><img src="{{ asset('storage/' . $artwork->image_path) }}" width="60"
                                                    class="rounded" /></td>
                                            <td>{{ $artwork->title }}</td>
                                            <td>{{ $artwork->category->name ?? 'N/A' }}</td>
                                            <td>{{ $artwork->created_at->format('d M Y') }}</td>
                                            <td>
                                                <a href="{{ route('artist.artworks.show', $artwork->id) }}"
                                                    class="btn btn-info">
                                                    <i class="align-middle" data-feather="eye"></i>
                                                </a>

                                                <a href="{{ route('artist.artworks.edit', $artwork->id) }}"
                                                    class="btn btn-primary">
                                                    <i class="align-middle" data-feather="edit"></i>
                                                </a>

                                                {{-- ⭐️ START CUSTOM DELETE BUTTON + FORM --}}
                                                <a href="#" class="btn btn-danger"
                                                    onclick="event.preventDefault(); confirmDelete('delete-form-{{ $artwork->id }}')">
                                                    <i class="align-middle" data-feather="trash"></i>
                                                </a>

                                                <form id="delete-form-{{ $artwork->id }}"
                                                    action="{{ route('artist.artworks.destroy', $artwork->id) }}"
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                {{-- ⭐️ END CUSTOM DELETE BUTTON + FORM --}}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No artworks found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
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
