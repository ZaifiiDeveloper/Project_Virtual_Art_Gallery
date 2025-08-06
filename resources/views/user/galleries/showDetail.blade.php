@extends('layouts.user.main')

@section('title', $artwork->title)

@section('content')
    <style>
        .artwork-detail-img {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
            border-radius: 1rem;
        }

        .purchase-btn {
            background-color: #000;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            transition: 0.3s ease;
        }

        .purchase-btn:hover {
            background-color: #007bff;
            color: white;
        }

        /* Horizontal separator */
        .section-divider {
            height: 2px;
            background-color: #ddd;
            margin: 3rem 0 2rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 2rem;
            color: #222;
        }

        /* ✅ Modern masonry layout using CSS Grid */
        .other-artworks {
            column-count: 3;
            column-gap: 1.5rem;
        }

        .other-artworks .card {
            display: inline-block;
            width: 100%;
            margin-bottom: 1.5rem;
            border-radius: 1rem;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            break-inside: avoid;
        }

        .other-artworks .card:hover {
            transform: translateY(-5px);
        }

        .other-artworks img {
            width: 100%;
            height: auto;
            object-fit: cover;
            display: block;
        }

        .other-artworks .card-body {
            padding: 10px 15px;
        }

        .other-artworks .card-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0;
            color: #000;
        }

        .other-artworks .card-text {
            font-size: 0.9rem;
            color: #555;
        }

        @media (max-width: 992px) {
            .other-artworks {
                column-count: 2;
            }
        }

        @media (max-width: 576px) {
            .other-artworks {
                column-count: 1;
            }

            .section-title {
                font-size: 1.4rem;
            }
        }
    </style>

    <div class="container ms-2 mt-5 mb-5">
        <div class="row">
            <!-- Left Side: Large Artwork Image -->
            <div class="col-md-7 pe-md-5">
                <img src="{{ asset('storage/' . $artwork->image_path) }}" alt="{{ $artwork->title }}"
                    class="artwork-detail-img shadow">
            </div>

            <!-- Right Side: Artwork Details -->
            <div class="col-md-5 ps-md-4">
                <div class="artwork-details" style="margin-left: 10px;">
                    <h2 class="fw-bold text-capitalize mb-3" style="font-size: 2rem; width: 100%;">
                        {{ $artwork->title }}
                    </h2>

                    <p class="text-muted mb-2" style="font-size: 1.1rem;">
                        <strong>Artist:</strong> {{ $artwork->artist->name ?? 'Unknown' }}
                    </p>

                    {{-- <p style="font-size: 1.1rem;" class="mb-2">
                        <strong>Price:</strong> Rs. {{ number_format($artwork->price) }}
                    </p> --}}

                    <p class="text-muted mb-2" style="font-size: 1.1rem;">
                        <strong>Category:</strong> {{ $artwork->category->name ?? 'Unknown' }}
                    </p>

                    <p style="font-size: 1.1rem;" class="mb-2">
                        <strong>Created On:</strong> {{ \Carbon\Carbon::parse($artwork->created_at)->format('j F, Y') }}
                    </p>

                    <p style="font-size: 1.6rem;" class="mb-2 fw-bold">
                        Rs. {{ number_format($artwork->price) }}
                    </p>

                    {{-- <p style="font-size: 1.1rem;" class="mb-1"><strong>Description:</strong>
                        {{ $artwork->description ?? 'No description available.' }}
                    </p> --}}


                    <!-- Button container to match title width -->
                    <div class="mt-4" style="width: 90%; max-width: 95%;">
                        <button class="purchase-btn w-100 px-4 py-2 text-center" style="font-size: 1.1rem;">
                            Purchase
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="section-divider mt-4 mb-4">
            <div class="section-title">Description</div>
            <div
                style="max-width: 60%; border: 1px solid #ccc; padding: 20px; border-radius: 10px; background-color: #fdfdfd; margin-bottom: 40px;">
                <p style="font-size: 1.1rem;" class="mb-1">
                    {{ $artwork->description ?? 'No description available.' }}
                </p>
            </div>
        </div> --}}


        <!-- Other artworks by the same artist -->
        @if ($otherArtworks->count() > 0)
            <div class="section-divider"></div>

            <div class="mt-5">
                <div class="section-title">Other works by {{ $artwork->artist->name }}</div>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4 other-artworks">
                    @foreach ($otherArtworks as $other)
                        <div class="col">
                            <a href="{{ route('user.galleries.showDetail', $other->id) }}"
                                class="card text-decoration-none h-100 shadow-sm">
                                <img src="{{ asset('storage/' . $other->image_path) }}" alt="{{ $other->title }}"
                                    class="card-img-top" style="height: 200px; object-fit: cover;">
                                <div class="card-body p-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="card-title text-capitalize mb-0 text-dark">{{ $other->title }}</h6>
                                    </div>
                                    <p class="card-text text-muted mt-2">Rs. {{ number_format($other->price) }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
