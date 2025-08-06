@php
    if (Auth::check() && Auth::user()->role === 'artist' && Auth::user()->artist->status !== 'approved') {
        header('Location: ' . route('artist.waiting'));
        exit();
    }
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Artist Dashboard</title>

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

            {{-- 🔶 START: Exhibition Banner --}}
            @php
                use App\Models\Exhibition;

                $nextExhibition = Exhibition::all()
                    ->filter(function ($exhibition) {
                        return in_array($exhibition->live_status, ['upcoming', 'ongoing']);
                    })
                    ->sortBy('start_date')
                    ->first();
            @endphp

            @if ($nextExhibition)
                <style>
                    /* Drop-down animation */
                    @keyframes dropDown {
                        0% {
                            transform: translateY(-100%);
                            opacity: 0;
                        }

                        100% {
                            transform: translateY(0);
                            opacity: 1;
                        }
                    }

                    .drop-animate {
                        animation: dropDown 1s ease-out;
                    }

                    #exhibition-banner {
                        background: linear-gradient(135deg, #6a11cb, #2575fc);
                        /* gradient */
                        color: #fff;
                        /* text color */
                        border: none;
                        border-radius: 2px;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                        font-size: 1rem;
                        padding: 15px;
                    }

                    #exhibition-text {
                        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
                    }

                    #countdown {
                        color: #ffeb3b;
                        /* soft yellow */
                        font-weight: bold;
                    }
                </style>

                <div class="text-center fw-semibold mb-4 drop-animate" id="exhibition-banner"
                    style="transition: opacity 0.5s ease;">
                    <span id="exhibition-text">
                        📢 {{ ucfirst($nextExhibition->live_status) }} Exhibition: {{ $nextExhibition->title }} |
                        Starts on: {{ \Carbon\Carbon::parse($nextExhibition->start_date)->format('d M, Y h:i A') }}
                        @if ($nextExhibition->status == 'ongoing')
                            | <span id="countdown"></span>
                        @endif
                    </span>
                </div>

                <script>
                    const banner = document.getElementById('exhibition-banner');

                    // Re-run drop-down animation every 7 seconds
                    setInterval(() => {
                        banner.classList.remove('drop-animate');
                        void banner.offsetWidth; // trigger reflow
                        banner.classList.add('drop-animate');
                    }, 7000);

                    @if ($nextExhibition->status == 'ongoing')
                        const endTime = new Date("{{ $nextExhibition->end_date }}").getTime();

                        const countdownInterval = setInterval(function() {
                            const now = new Date().getTime();
                            const distance = endTime - now;

                            if (distance <= 0) {
                                clearInterval(countdownInterval);
                                banner.style.display = 'none';
                            } else {
                                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                                document.getElementById("countdown").innerHTML =
                                    `⏳ Ends in: ${days}d ${hours}h ${minutes}m ${seconds}s`;
                            }
                        }, 1000);
                    @endif
                </script>
            @endif


            {{-- 🔶 END: Exhibition Banner --}}

            <main class="content">
                <div class="container-fluid p-0">

                    <h1 class="h3 mb-4">Artist Dashboard</h1>

                    <div class="row">
                        <!-- My Artworks -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <div class="card border-start border-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-primary text-uppercase fw-bold small mb-1">My Artworks</div>
                                    <div class="h5 mb-0 fw-bold">{{ $totalArtworks }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- My Galleries -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <div class="card border-start border-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-success text-uppercase fw-bold small mb-1">My Galleries</div>
                                    <div class="h5 mb-0 fw-bold">{{ $totalGalleries }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Bids -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <div class="card border-start border-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-danger text-uppercase fw-bold small mb-1">Bids</div>
                                    <div class="h5 mb-0 fw-bold">{{ $totalBids }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <div class="card border-start border-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-info text-uppercase fw-bold small mb-1">Earnings</div>
                                    <div class="h5 mb-0 fw-bold">Rs {{ number_format($totalEarnings, 0) }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming Exhibitions -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <div class="card border-start border-secondary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-secondary text-uppercase fw-bold small mb-1">Upcoming Events</div>
                                    <div class="h5 mb-0 fw-bold">{{ $upcomingExhibitions }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Recent Activities (Optional: Uncomment when needed) --}}
                    {{--
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">🕓 Recent Activity</h5>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                @forelse($activities as $activity)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="text-capitalize">[{{ $activity->type }}]</strong>
                                            {{ $activity->description }}
                                        </div>
                                        <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                    </li>
                                @empty
                                    <li class="list-group-item text-muted">No recent activity yet.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                    --}}
                </div>
            </main>

            {{-- Footer (Optional) --}}
            @include('partials.admin.footer')

        </div>
    </div>

    <script src="{{ asset('template/js/app.js') }}"></script>
</body>

</html>
