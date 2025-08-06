<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .glass-container {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            padding: 20px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            margin-bottom: 30px;
        }

        .section-title {
            font-weight: 700;
            font-size: 1.6rem;
            margin-bottom: 15px;
            text-align: center;
        }

        .artwork-scroll {
            display: flex;
            gap: 15px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            padding-bottom: 10px;
        }

        .artwork-scroll::-webkit-scrollbar {
            height: 8px;
        }

        .artwork-scroll::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 10px;
        }

        .artwork-card {
            min-width: 220px;
            scroll-snap-align: start;
            border-radius: 15px;
            overflow: hidden;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .artwork-card:hover {
            transform: translateY(-5px);
        }

        .artwork-card img {
            height: 180px;
            object-fit: cover;
            width: 100%;
        }

        .artwork-body {
            padding: 12px;
        }

        .artwork-body h6 {
            margin: 0;
            font-weight: 600;
        }

        .artwork-body p {
            font-size: 0.875rem;
            color: #666;
        }

        @media (max-width: 768px) {
            .artwork-card {
                min-width: 70%;
            }
        }
    </style>
</head>

<body>

    <div class="wrapper">
        @include('partials.user.sidebar')

        <div class="main">
            @include('partials.user.topbar')

            <main class="content">
                <div class="container my-4">

                    <!-- 🔍 Search Bar + Filter -->
                    <div class="glass-container">
                        <form method="GET" action="{{ route('user.search') }}">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-6">
                                    <input type="text" name="query" class="form-control"
                                        placeholder="Search artworks or artists...">
                                </div>
                                <div class="col-md-3">
                                    <select name="category" class="form-select">
                                        <option value="">All Categories</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="price_range" class="form-select">
                                        <option value="">Any Price</option>
                                        <option value="0-5000">Under 5,000</option>
                                        <option value="5000-20000">5,000 - 20,000</option>
                                        <option value="20000-100000">20,000+</option>
                                    </select>
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="submit" class="btn btn-primary w-100"><i
                                            class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- 🔥 Trending Artworks -->
                    <div class="glass-container">
                        <div class="section-title">
                            <i class="fas fa-fire text-danger me-2"></i>Trending Artworks
                        </div>
                        <div class="artwork-scroll">
                            @foreach ($trendingArtworks as $artwork)
                                <div class="artwork-card">
                                    <img src="{{ asset('storage/' . $artwork->image_path) }}"
                                        alt="{{ $artwork->title }}">
                                    <div class="artwork-body">
                                        <h6>{{ $artwork->title }}</h6>
                                        <p class="mb-1">By {{ $artwork->artist->name }}</p>
                                        <p class="fw-bold text-primary">Rs. {{ number_format($artwork->price) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- 🎯 Recommended For You -->
                    <div class="glass-container">
                        <div class="section-title">
                            <i class="fas fa-star text-warning me-2"></i>Recommended For You
                        </div>
                        <div class="artwork-scroll">
                            @foreach ($recommendedArtworks as $artwork)
                                <div class="artwork-card">
                                    <img src="{{ asset('storage/' . $artwork->image_path) }}"
                                        alt="{{ $artwork->title }}">
                                    <div class="artwork-body">
                                        <h6>{{ $artwork->title }}</h6>
                                        <p class="mb-1">By {{ $artwork->artist->name }}</p>
                                        <p class="fw-bold text-success">Rs. {{ number_format($artwork->price) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Future sections like Purchased Artworks, Exhibitions, etc. --}}

                </div>
            </main>

            @include('partials.user.footer')
        </div>
    </div>

    <!-- Feather Icons Init -->
    <script>
        feather.replace()
    </script>
</body>

</html>
