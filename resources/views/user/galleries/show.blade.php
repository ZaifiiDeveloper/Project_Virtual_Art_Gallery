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

    <style>
        .artwork-image-wrapper {
            overflow: hidden;
            border-top-left-radius: 0.375rem;
            border-top-right-radius: 0.375rem;
        }

        .artwork-img {
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .artwork-img:hover {
            transform: scale(1.05);
        }
    </style>

</head>

<body>
    <div class="wrapper">
        {{-- Sidebar --}}
        @include('partials.user.sidebar')

        <div class="main">
            {{-- Topbar --}}
            @include('partials.user.topbar')

            <main class="content">
                <div class="container-fluid p-0">
                    <div class="row mb-3">
                        <div class="card shadow-sm mb-4">
                            <div
                                class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                                <h3 class="h3 mb-3 mb-md-0">{{ $gallery->title }}</h3>
                                <a href="{{ route('user.galleries.index') }}" class="btn btn-outline-secondary">Back</a>
                            </div>
                        </div>

                        @include('partials.alerts')

                        @if ($gallery->artworks->count())
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                                @foreach ($gallery->artworks as $artwork)
                                    <div class="col">
                                        <div class="card h-100 shadow-sm">
                                            <div class="artwork-image-wrapper">
                                                <img src="{{ asset('storage/' . $artwork->image_path) }}"
                                                    class="card-img-top artwork-img"
                                                    style="height: 200px; object-fit: cover;" alt="Artwork">
                                            </div>

                                            <div class="card-body p-3">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h5 class="card-title mb-0 text-dark">
                                                        {{ ucfirst(strtolower(Str::words($artwork->title, 1, ''))) . ' ' . Str::after($artwork->title, ' ') }}
                                                    </h5>
                                                    <a href="{{ route('user.galleries.showDetail', $artwork->id) }}"
                                                        class="btn btn-sm btn-outline-primary d-flex align-items-center">
                                                        <i data-feather="eye" class="me-1"></i> View
                                                    </a>
                                                </div>
                                                <p class="card-text small text-muted mt-2 mb-0">
                                                    {{ $artwork->created_at->format('d M Y') }}
                                                </p>
                                                <h5 class="card-title mb-1 text-dark">Rs. {{ $artwork->price }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        @else
                            <div class="alert alert-info mt-3">
                                No artworks found in this gallery.
                            </div>
                        @endif
                    </div>
            </main>

            {{-- Footer --}}
            @include('partials.user.footer')
        </div>
    </div>

    <!-- ✅ Bootstrap Bundle -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ Feather Icons -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script> --}}

    <script src="{{ asset('template/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>

</body>

</html>
