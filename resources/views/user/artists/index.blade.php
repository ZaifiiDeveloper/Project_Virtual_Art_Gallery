@extends('layouts.user.main')

@section('title', 'All Artists')

@section('content')

    <style>
        .see-work-link {
            text-decoration: underline;
        }

        .see-work-link:hover {
            text-decoration: none;
        }
    </style>

    <div class="container mt-5 mb-5 ms-2">

        <div class="row">
            @forelse($artists as $artist)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-lg border-0 h-100">

                        <!-- Artist Profile Image - Full Width Top -->
                        <div class="card-img-top p-0 border-0" style="height: 300px; overflow: hidden;">
                            <img src="{{ asset('storage/' . $artist->profile_picture) }}" alt="{{ $artist->name }}"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;">
                        </div>

                        <div class="card-body">

                            <!-- Artist Name -->
                            <h5 class="fw-bold text-dark mb-1" style="font-size: 1.25rem;">
                                {{ $artist->name }}
                            </h5>

                            <!-- Artist Bio -->
                            <p class="text-muted mb-2" style="font-size: 1rem;">
                                {{ $artist->bio }}
                            </p>

                            <!-- See Work Link -->
                            <a href="{{ route('user.artists.show', $artist->id) }}"
                                class="fw-bold text-dark see-work-link see-work-link:hover" style="font-size: 1rem;">
                                See Work
                            </a>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        No approved artists found.
                    </div>
                </div>
            @endforelse
        </div>

    </div>

@endsection
