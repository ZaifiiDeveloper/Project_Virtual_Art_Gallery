<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>All Art Galleries</title>

    <link rel="shortcut icon" href="{{ asset('template/img/icons/icon-48x48.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet" />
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
                        <div class="col-12">
                            <h1 class="h3">Explore Galleries</h1>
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
                            </style>

                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                                @forelse($galleries as $gallery)
                                    <div class="col">
                                        <div class="card h-100 shadow-sm border-0">
                                            <div class="gallery-card"
                                                onclick="window.location='{{ route('user.galleries.show', $gallery->id) }}'">
                                                <img src="{{ $gallery->cover_image ? asset('storage/' . $gallery->cover_image) : asset('template/img/gallery-placeholder.jpg') }}"
                                                    alt="Gallery Cover">

                                                <div class="gallery-overlay">
                                                    <i data-feather="eye"></i>
                                                </div>
                                            </div>

                                            <div class="p-3 pt-2">
                                                <div class="d-flex justify-content-between align-items-start mb-1">
                                                    <div>
                                                        <h5 class="card-title mb-0 text-dark">{{ $gallery->title }}</h5>
                                                        <p class="fw-bold text-dark small mt-1 mb-0">By
                                                            {{ $gallery->artist->name ?? 'Unknown Artist' }}</p>
                                                    </div>

                                                    <a href="{{ route('user.galleries.show', $gallery->id) }}"
                                                        class="btn btn-sm btn-outline-primary py-0 px-2">
                                                        <i data-feather="arrow-right" class="me-1"></i>
                                                        View Gallery
                                                    </a>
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
                                        <p class="lead">No galleries available.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            {{-- Footer --}}
            @include('partials.user.footer')
        </div>
    </div>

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
