<footer class="bg-dark text-white mt-auto elegant-footer">
    <div class="container py-4">
        <div class="row gy-3 align-items-start">
            <!-- Left: Branding -->
            <div class="col-md-4 text-md-start text-center">
                <h6 class="fw-bold mb-1 ms-1 text-white">🎨 Virtual Art Gallery</h6>
                <small class="text-light d-block mt-1 ms-1">© {{ date('Y') }} All rights reserved.</small>
            </div>

            <!-- Center: Navigation + Powered by -->
            <div class="col-md-4 text-center">
                <!-- Row 1: Navigation Links (inline) -->
                <div class="mb-1 d-flex justify-content-center flex-wrap gap-3">
                    <a href="{{ route('artist.dashboard') }}" class="footer-link">Dashboard</a>
                    <a href="#" class="footer-link">Users</a>
                    <a href="#" class="footer-link">Artists</a>
                    {{-- <a href="#" class="footer-link">Exhibitions</a> --}}
                </div>
                <!-- Row 2: Powered by -->
                <small class="text-light d-block mt-1">
                    Powered by <span class="fw-semibold text-white">Laravel</span> &
                    <span class="fw-semibold text-white">Bootstrap</span>
                </small>
            </div>

            <!-- Right: Social Icons -->
            <div class="col-md-4 text-md-end text-center">
                <span class="me-2 text-light">Follow us:</span>
                <a href="#" class="footer-icon facebook"><i data-feather="facebook"></i></a>
                <a href="#" class="footer-icon twitter"><i data-feather="twitter"></i></a>
                <a href="#" class="footer-icon instagram"><i data-feather="instagram"></i></a>
            </div>
        </div>
    </div>
</footer>

<!-- Feather Icons Init -->
<script>
    feather.replace();
</script>

<!-- Footer Styles -->
<style>
    .elegant-footer {
        background-color: #1c2331 !important;
        font-size: 0.95rem;
    }

    .footer-link {
        color: #adb5bd;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .footer-link:hover {
        color: #ffffff;
    }

    .footer-icon {
        margin-left: 8px;
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }

    .footer-icon.facebook {
        color: #1877F2;
    }

    .footer-icon.facebook:hover {
        background-color: #1877F2;
        color: white;
        border-radius: 50%;
        padding: 4px;
    }

    .footer-icon.twitter {
        color: #1DA1F2;
    }

    .footer-icon.twitter:hover {
        background-color: #1DA1F2;
        color: white;
        border-radius: 50%;
        padding: 4px;
    }

    .footer-icon.instagram {
        color: #E1306C;
    }

    .footer-icon.instagram:hover {
        background-color: #E1306C;
        color: white;
        border-radius: 50%;
        padding: 4px;
    }

    @media (max-width: 575.98px) {
        .footer-link {
            display: block;
            margin: 5px 0;
        }

        .footer-icon {
            margin: 5px 4px;
        }
    }
</style>
