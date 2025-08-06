@extends('layouts.user.main')

@section('title', 'Artworks')

@section('content')
    <style>
        .masonry-container {
            column-count: 3;
            column-gap: 1.5rem;
        }

        @media (max-width: 992px) {
            .masonry-container {
                column-count: 2;
            }
        }

        @media (max-width: 576px) {
            .masonry-container {
                column-count: 1;
            }
        }

        .masonry-item {
            break-inside: avoid;
            margin-bottom: 1.5rem;
        }

        .artwork-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            overflow: hidden;
            transition: all 0.3s ease-in-out;
            height: auto;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .artwork-img {
            width: 100%;
            height: auto;
            object-fit: cover;
            transition: transform 0.5s ease;
            display: block;
        }

        .artwork-img-container {
            overflow: hidden;
            position: relative;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .artwork-img-container:hover .artwork-img {
            transform: scale(1.1);
            cursor: pointer;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const containers = document.querySelectorAll('.artwork-img-container');

            containers.forEach(container => {
                const img = container.querySelector('.artwork-img');

                container.addEventListener('mousemove', function(e) {
                    const rect = container.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const xPercent = (x / rect.width - 0.5) * 2;
                    const yPercent = (y / rect.height - 0.5) * 2;

                    img.style.transform =
                        `scale(1.2) translate(${xPercent * 10}px, ${yPercent * 10}px)`;
                });

                container.addEventListener('mouseleave', function() {
                    img.style.transform = 'scale(1)';
                });

                container.addEventListener('mousedown', function() {
                    img.style.cursor = 'grabbing';
                });

                container.addEventListener('mouseup', function() {
                    img.style.cursor = 'pointer';
                });
            });
        });
    </script>

    <main class="content">
        <div class="container-fluid p-0">
            <div class="masonry-container">
                @foreach ($artworks as $artwork)
                    <div class="masonry-item">
                        <div class="artwork-card">
                            <div class="artwork-img-container">
                                <a href="{{ route('user.artworks.show', $artwork->id) }}">
                                    <img src="{{ asset('storage/' . $artwork->image_path) }}" class="artwork-img"
                                        alt="{{ $artwork->title }}">
                                </a>
                            </div>
                            <div class="card-body">
                                <h6 class="fw-bold text-dark mb-1 ms-2 mt-2 text-capitalize">
                                    {{ $artwork->artist->name ?? 'Unknown Artist' }}
                                </h6>
                                <p class="fw-semibold text-secondary mb-1 ms-2 text-capitalize" style="font-size: 0.9rem;">
                                    {{ Str::ucfirst(Str::lower($artwork->title)) }},
                                    <span class="fw-normal">
                                        {{ \Carbon\Carbon::parse($artwork->created_at)->format('j/F/Y') }}
                                    </span>
                                </p>
                                <p class="card-text fw-bold text-dark ms-2 mb-1" style="font-size: 0.9rem;">
                                    Rs. {{ number_format($artwork->price) }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-4">
                {{ $artworks->links() }}
            </div>
        </div>
    </main>
@endsection
