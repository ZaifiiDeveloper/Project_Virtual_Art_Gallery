@extends('layouts.artist.main')

@section('title', 'Available Exhibition')

@section('content')
    <main class="content px-4 pt-4"> {{-- Add margin from left and top --}}
        <div class="container-fluid">
            <h2 class="mb-4"> Available Exhibitions</h2>

            @forelse ($exhibitions as $exhibition)
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-body">
                        <h4 class="card-title text-primary">{{ $exhibition->title }}</h4>

                        <div class="mb-2">
                            <span class="badge bg-info text-dark">Status: {{ ucfirst($exhibition->live_status) }}</span>
                        </div>

                        <p><strong>Start Date:</strong>
                            {{ \Carbon\Carbon::parse($exhibition->start_date)->format('F d, Y') }}</p>
                        <p><strong>End Date:</strong> {{ \Carbon\Carbon::parse($exhibition->end_date)->format('F d, Y') }}
                        </p>

                        {{-- @if ($exhibition->venue)
                            <p><strong>Venue:</strong> {{ $exhibition->venue }}</p>
                        @endif --}}

                        @if ($exhibition->description)
                            <p><strong>Description:</strong></p>
                            <div class="border rounded p-2 bg-light text-muted">
                                {{ $exhibition->description }}
                            </div>
                        @endif

                        <div class="mt-3">
                            <a href="{{ route('artist.exhibitions.payment', $exhibition->id) }}"
                                class="btn btn-outline-primary">
                                Participate Now
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p>No exhibitions available at the moment.</p>
            @endforelse
        </div>
    </main>
@endsection
