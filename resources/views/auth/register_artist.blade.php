<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register as Artist</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" />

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
    <div id="particles-js"></div>

    <main class="d-flex w-100">
        <div class="container d-flex flex-column">
            <div class="row vh-100">
                <div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
                    <div class="d-table-cell align-middle">
                        <div class="text-center mt-4">
                            <h1 class="h2 animate__animated animate__fadeInDown">Register as Artist</h1>
                            <p class="lead animate__animated animate__fadeIn animate__delay-1s">
                                Showcase your artwork to the world
                            </p>
                        </div>

                        <div class="card animate__animated animate__fadeInUp animate__delay-1s">
                            <div class="card-body">
                                <div class="m-sm-4">

                                    @include('partials.alerts')

                                    <form action="{{ route('register.artist.submit') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf

                                        {{-- 🔶 Fullname --}}
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Full Name</label>
                                            <input type="text" name="name" id="name"
                                                class="form-control form-control-lg @error('name') is-invalid @enderror"
                                                value="{{ old('name') }}" placeholder="Enter your full name">
                                            @error('name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- 🔶 Username --}}
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" name="username" id="username"
                                                class="form-control form-control-lg @error('username') is-invalid @enderror"
                                                value="{{ old('username') }}" placeholder="Choose a unique username">
                                            @error('username')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- 🔶 Email --}}
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" name="email" id="email"
                                                class="form-control form-control-lg @error('email') is-invalid @enderror"
                                                value="{{ old('email') }}" placeholder="Enter your email">
                                            @error('email')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- 🔶 Phone Number --}}
                                        <div class="mb-3">
                                            <label for="phone_number" class="form-label">Phone Number</label>
                                            <div class="input-group">
                                                <select id="country_code" class="form-select" style="max-width: 100px;">
                                                    <option value="+92" selected>🇵🇰 +92 (Pakistan)</option>
                                                    <option value="+1">🇺🇸 +1 (USA)</option>
                                                    <option value="+44">🇬🇧 +44 (UK)</option>
                                                    <option value="+971">🇦🇪 +971 (UAE)</option>
                                                    <option value="+91">🇮🇳 +91 (India)</option>
                                                </select>
                                                <input type="text" id="phone_number_input"
                                                    class="form-control form-control-lg @error('phone_number') is-invalid @enderror"
                                                    placeholder="3001234567">
                                            </div>

                                            {{-- Hidden field to submit full phone number --}}
                                            <input type="hidden" name="phone_number" id="phone_number"
                                                value="{{ old('phone_number') }}">

                                            @error('phone_number')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror

                                            <div id="phone_number_error" class="text-danger"></div>
                                        </div>

                                        {{-- 🔶 Profile Picture --}}
                                        <div class="mb-3">
                                            <label for="profile_picture" class="form-label">Profile Picture</label>
                                            <input type="file" name="profile_picture" id="profile_picture"
                                                class="form-control form-control-lg @error('profile_picture') is-invalid @enderror"
                                                accept="image/*">
                                            @error('profile_picture')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- 🔶 Art Style --}}
                                        <div class="mb-3">
                                            <label for="art_style" class="form-label">Art Style</label>
                                            <input type="text" name="art_style" id="art_style"
                                                class="form-control form-control-lg @error('art_style') is-invalid @enderror"
                                                value="{{ old('art_style') }}"
                                                placeholder="e.g. Digital, Realism, Abstract">
                                            @error('art_style')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- 🔶 Sample Artwork --}}
                                        <div class="mb-3">
                                            <label for="sample_artworks" class="form-label">Sample Artwork</label>
                                            <input type="file" name="sample_artworks" id="sample_artworks"
                                                class="form-control form-control-lg @error('sample_artworks') is-invalid @enderror"
                                                accept="image/*">
                                            @error('sample_artworks')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- 🔶 Bio --}}
                                        <div class="mb-3">
                                            <label for="bio" class="form-label">Short Bio</label>
                                            <textarea name="bio" id="bio" class="form-control form-control-lg @error('bio') is-invalid @enderror"
                                                rows="3" placeholder="Tell us about yourself">{{ old('bio') }}</textarea>
                                            @error('bio')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- 🔶 Password --}}
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" name="password" id="password"
                                                class="form-control form-control-lg @error('password') is-invalid @enderror"
                                                placeholder="Create a password">
                                            @error('password')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- 🔶 Password Confirmation --}}
                                        <div class="mb-3">
                                            <label for="password_confirmation" class="form-label">Confirm
                                                Password</label>
                                            <input type="password" name="password_confirmation"
                                                id="password_confirmation" class="form-control form-control-lg"
                                                placeholder="Confirm password">
                                        </div>

                                        <div class="text-center mt-3 d-grid gap-2">
                                            <input type="submit" class="btn btn-primary" value="Register">
                                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Back
                                                to
                                                Login</a>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-2 text-white-50">
                            &copy; {{ date('Y') }} VirtualArtGallery. All rights reserved.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="{{ asset('template/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        // copy your particleJS script from login file
    </script>

    <script>
        window.addEventListener('pageshow', function(event) {
            if (event.persisted || window.performance.navigation.type === 2) {
                // Reset all forms on the page
                document.querySelectorAll("form").forEach(form => form.reset());
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');

            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const numberInput = document.getElementById('phone_number_input');
            const codeSelect = document.getElementById('country_code');
            const hiddenPhoneField = document.getElementById('phone_number');

            const nameError = document.createElement('div');
            nameError.className = 'text-danger';
            nameInput.insertAdjacentElement('afterend', nameError);

            const emailError = document.createElement('div');
            emailError.className = 'text-danger';
            emailInput.insertAdjacentElement('afterend', emailError);

            const phoneError = document.getElementById('phone_number_error');

            // Country-specific rules
            const rules = {
                '+92': {
                    length: 10,
                    prefix: /^3/,
                    prefixLabel: '3'
                },
                '+1': {
                    length: 10,
                    prefix: /^[2-9]/,
                    prefixLabel: '2 to 9'
                },
                '+44': {
                    length: 10,
                    prefix: /^7/,
                    prefixLabel: '7'
                },
                '+971': {
                    length: 9,
                    prefix: /^5/,
                    prefixLabel: '5'
                },
                '+91': {
                    length: 10,
                    prefix: /^[6-9]/,
                    prefixLabel: '6 to 9'
                }
            };

            function applyMaxLength() {
                const rule = rules[codeSelect.value];
                numberInput.maxLength = rule ? rule.length : 15;
            }

            function validateName() {
                const value = nameInput.value.trim();
                const valid = /^[A-Za-z\s]+$/.test(value);
                nameError.textContent = valid || !value ? '' : 'Name can only contain letters and spaces.';
            }

            function validateEmail() {
                const value = emailInput.value.trim();
                const strictEmailRegex =
                    /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.(com|net|org|edu|gov|pk|info|co|us|uk|in)$/i;

                const valid = strictEmailRegex.test(value);
                emailError.textContent = valid || !value ?
                    '' :
                    'Please enter a valid email address (e.g. user@gmail.com).';
            }

            function validatePhone() {
                phoneError.textContent = '';
                const code = codeSelect.value;
                const number = numberInput.value.trim();
                const rule = rules[code];

                if (!rule) {
                    phoneError.textContent = 'Unsupported country code.';
                    return;
                }

                if (number.length !== rule.length) {
                    phoneError.textContent = `Must be exactly ${rule.length} digits for ${code}.`;
                    return;
                }

                if (!rule.prefix.test(number)) {
                    phoneError.textContent = `Must start with ${rule.prefixLabel} for ${code}.`;
                    return;
                }
            }

            // Attach events
            applyMaxLength();
            codeSelect.addEventListener('change', () => {
                applyMaxLength();
                validatePhone();
            });

            nameInput.addEventListener('input', validateName);
            emailInput.addEventListener('input', validateEmail);
            numberInput.addEventListener('input', validatePhone);

            form.addEventListener('submit', function(e) {
                validateName();
                validateEmail();
                validatePhone();

                if (nameError.textContent || emailError.textContent || phoneError.textContent) {
                    e.preventDefault(); // block form
                    return;
                }

                hiddenPhoneField.value = codeSelect.value + numberInput.value.trim();
            });
        });
    </script>




</body>

</html>
