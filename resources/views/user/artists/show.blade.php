@extends('layouts.user.main')

@section('title', $artist->name)

@section('content')

    <style>
        /* Card lift + cursor pointer */
        .artwork-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            overflow: hidden;
        }

        .artwork-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        /* Zoom effect on image */
        .artwork-img {
            transition: transform 0.5s ease;
            transform-origin: center center;
        }

        .artwork-card:hover .artwork-img {
            transform: scale(1.1);
        }

        /* Parallax move effect */
        .artwork-card {
            position: relative;
            perspective: 1000px;
        }

        .artwork-card:hover .artwork-img {
            will-change: transform;
        }
    </style>


    <div class="container mt-5 mb-5 ms-2 my-2">

        <h2 class="mb-4">Work By {{ $artist->name }}</h2>
        {{-- <p class="text-muted">{{ $artist->bio }}</p> --}}

        <div class="row">
            @forelse($artist->artworks as $artwork)
                <div class="col-md-4 mb-4">
                    <a href="{{ route('user.artists.seeWork', $artwork->id) }}" style="text-decoration: none; color: inherit;">
                        <div class="card artwork-card shadow border-0 h-100">
                            <img src="{{ asset('storage/' . $artwork->image_path) }}" alt="Artwork"
                                class="card-img-top artwork-img" style="height: 300px; object-fit: cover;">
                            <div class="card-body text-start">
                                <p class="fw-bold text-dark mb-1 text-capitalize" style="font-size: 0.9rem;">
                                    {{ Str::ucfirst(Str::lower($artwork->title)) }}
                                </p>
                                <p class="fw-normal mb-1" style="font-size: 0.85rem;">
                                    {{ \Carbon\Carbon::parse($artwork->created_at)->format('j/F/Y') }}
                                </p>
                                <p class="card-text fw-bold text-dark mb-0" style="font-size: 0.9rem;">
                                    Rs. {{ number_format($artwork->price) }}
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        No artworks found for this artist.
                    </div>
                </div>
            @endforelse

        </div>

    </div>

    <script>
        document.querySelectorAll('.artwork-card').forEach(card => {
            const img = card.querySelector('.artwork-img');

            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const moveX = ((x / rect.width) - 0.5) * 10; // range: -5 to +5
                const moveY = ((y / rect.height) - 0.5) * 10;

                img.style.transform = `scale(1.1) translate(${moveX}px, ${moveY}px)`;
            });

            card.addEventListener('mouseleave', () => {
                img.style.transform = 'scale(1)';
            });
        });
    </script>

@endsection
