<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Log In</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- App CSS -->
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Animate.css -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" />

    <!-- Custom Glassmorphism + Particles Styles -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            overflow-y: auto;
            /* ✅ Enables vertical scrolling */
            overflow-x: hidden;
            /* Optional: Prevent horizontal scroll */
            font-family: 'Inter', sans-serif;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background: url('/template/img/photos/background_image.jpg') center center / cover no-repeat;
            filter: blur(8px) brightness(0.7);
            z-index: -2;
        }

        #particles-js {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            z-index: -1;
        }

        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 1rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 1s ease-out;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #fff;
            border-radius: 0.5rem;
        }

        .form-control::placeholder {
            color: #e0e0e0;
        }

        .form-control:focus {
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
            border-color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
        }

        .btn-primary {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            border-radius: 0.5rem;
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        label,
        .lead,
        .h2,
        .text-white-50 {
            color: #fff !important;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <!-- Particle background -->
    <div id="particles-js"></div>

    <main class="d-flex w-100">
        <div class="container d-flex flex-column">
            <div class="row vh-100">
                <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
                    <div class="d-table-cell align-middle">

                        <div class="text-center mt-4">
                            <h1 class="h2 animate__animated animate__fadeInDown">Welcome back</h1>
                            <p class="lead animate__animated animate__fadeIn animate__delay-1s">
                                Sign in to your account to continue
                            </p>
                        </div>

                        <div class="card animate__animated animate__fadeInUp animate__delay-1s">
                            <div class="card-body">
                                <div class="text-center mb-4">
                                    <img src="{{ asset('template/img/photos/Magic_wand.svg') }}" alt="Magic Icon"
                                        width="40" class="animate__animated animate__tada" />
                                </div>
                                <div class="m-sm-4">

                                    @include('partials.alerts')

                                    <form action="{{ route('login') }}" method="POST">
                                        @csrf

                                        <input type="hidden" name="action" value="login">

                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input
                                                class="form-control form-control-lg @error('email') is-invalid @enderror"
                                                type="email" name="email" id="email" value="{{ old('email') }}"
                                                placeholder="Enter your email" />

                                            @error('email')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input
                                                class="form-control form-control-lg @error('password') is-invalid @enderror"
                                                type="password" name="password" id="password"
                                                placeholder="Enter your password" />

                                            @error('password')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="text-center mt-3 d-grid gap-2">
                                            <input type="submit" class="btn btn-primary" value="Sign In">
                                        </div>

                                    </form>

                                    <div class="mt-3">
                                        <form method="POST"
                                            action="{{ route('force.logout.redirect', ['role' => 'user']) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-light w-100 mt-2">Register as
                                                User</button>
                                        </form>

                                        <form method="POST"
                                            action="{{ route('force.logout.redirect', ['role' => 'artist']) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-info w-100 mt-2">Register as
                                                Artist</button>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-3 text-white-50">
                            &copy; {{ date('Y') }} VirtualArtGallery. All rights reserved.
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="{{ asset('template/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        particlesJS('particles-js', {
            "particles": {
                "number": {
                    "value": 80,
                    "density": {
                        "enable": true,
                        "value_area": 800
                    }
                },
                "color": {
                    "value": "#ffffff"
                },
                "shape": {
                    "type": "circle"
                },
                "opacity": {
                    "value": 0.5
                },
                "size": {
                    "value": 3
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#ffffff",
                    "opacity": 0.4,
                    "width": 1
                },
                "move": {
                    "enable": true,
                    "speed": 2
                }
            },
            "interactivity": {
                "events": {
                    "onhover": {
                        "enable": true,
                        "mode": "repulse"
                    },
                    "onclick": {
                        "enable": true,
                        "mode": "push"
                    }
                },
                "modes": {
                    "repulse": {
                        "distance": 100
                    },
                    "push": {
                        "particles_nb": 4
                    }
                }
            },
            "retina_detect": true
        });
    </script>

    <script>
        window.addEventListener('pageshow', function(event) {
            if (event.persisted || window.performance.navigation.type === 2) {
                // Reset all forms on the page
                document.querySelectorAll("form").forEach(form => form.reset());
            }
        });
    </script>

</body>

</html>
