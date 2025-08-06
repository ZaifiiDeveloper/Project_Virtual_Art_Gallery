<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #0e0e0e url('/template/img/photos/background_image.jpg') center center / cover no-repeat;
            background-blend-mode: soft-light;
            color: #fff;
            font-family: 'Inter', sans-serif;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 2rem;
            color: #f8f9fa;
        }

        .card h2,
        .card label,
        .card .form-label,
        .card .text-muted,
        .card .text-center,
        .card p {
            color: #f1f1f1 !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.6);
        }

        .card .text-muted {
            color: #d1d1d1 !important;
            font-weight: 400;
        }

        .card .form-control {
            background-color: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
        }

        .card .form-control::placeholder {
            color: #ccc;
        }

        .form-control:focus {
            border-color: #fff;
            box-shadow: 0 0 5px rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg">
                <h2 class="text-center mb-4">Email Verification</h2>
                <p class="text-center text-muted mb-4">
                    We have sent an OTP to your email. Please enter the code below to verify your account.
                </p>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <!-- Feedback Message for Resend -->
                <div id="resendFeedback" class="my-2"></div>

                <form action="{{ route('artist.auth.verify_otp_session.submit') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="otp_code" class="form-label">OTP Code</label>
                        <input type="text" name="otp_code" id="otp_code" autocomplete="off" inputmode="numeric"
                            class="form-control @error('otp_code') is-invalid @enderror" pattern="\d*"
                            placeholder="Enter the 6-digit code" maxlength="6" autofocus>
                        @error('otp_code')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Verify & Continue</button>
                    </div>

                    <!-- Timer -->
                    <div class="text-center text-warning fw-bold mt-3" id="timer">
                        Resend available in 5:00
                    </div>

                    <!-- Resend Button -->
                    <div class="text-center mt-3">
                        <button type="button" id="resendBtn" class="btn btn-outline-info btn-sm"
                            style="display: none; border-radius: 3px;" onclick="resendOTP()">Resend OTP</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let timerDisplay = document.getElementById('timer');
        let resendBtn = document.getElementById('resendBtn');
        let feedbackDiv = document.getElementById('resendFeedback');
        let timeLeft = 300; // 5 minutes

        const startCountdown = () => {
            let countdown = setInterval(() => {
                let minutes = Math.floor(timeLeft / 60);
                let seconds = timeLeft % 60;
                timerDisplay.innerText =
                    `Resend available in ${minutes}:${seconds.toString().padStart(2, '0')}`;
                timeLeft--;

                if (timeLeft < 0) {
                    clearInterval(countdown);
                    timerDisplay.innerText = "Didn't receive the code?";
                    resendBtn.style.display = 'inline-block';
                }
            }, 1000);
        };

        const resendOTP = () => {
            resendBtn.disabled = true;
            resendBtn.innerText = "Sending...";
            feedbackDiv.innerHTML = ''; // Clear previous message

            fetch("{{ route('artist.otp.resend') }}", {
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    feedbackDiv.innerHTML =
                        `<div class="alert alert-success py-2">${data.message || 'OTP resent successfully.'}</div>`;
                    resendBtn.innerText = "Resend OTP";
                    resendBtn.disabled = false;
                    resendBtn.style.display = 'none';
                    timeLeft = 300;
                    startCountdown();
                })
                .catch(error => {
                    feedbackDiv.innerHTML =
                        `<div class="alert alert-danger py-2">Error resending OTP. Please try again.</div>`;
                    resendBtn.innerText = "Resend OTP";
                    resendBtn.disabled = false;
                });
        };

        startCountdown(); // Initialize on load
    </script>

</body>

</html>
