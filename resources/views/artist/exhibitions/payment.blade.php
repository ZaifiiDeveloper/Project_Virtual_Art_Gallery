@extends('layouts.artist.main')

@section('title', 'Participation Fee')

@section('content')
    <div class="container mt-5 mb-4">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Participate in: {{ $exhibition->title }}</h4>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('artist.exhibitions.pay', $exhibition->id) }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-bold">Choose Your Package:</label>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="package_type" value="default"
                                        id="defaultPackage" checked>
                                    <label class="form-check-label" for="defaultPackage">
                                        🎨 <strong>Default Package</strong> – 5 Artworks – <strong>$5</strong>
                                    </label>
                                </div>

                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="radio" name="package_type" value="extended"
                                        id="extendedPackage">
                                    <label class="form-check-label" for="extendedPackage">
                                        ➕ <strong>Extended Package</strong> – Add More Artworks ($1 per artwork)
                                    </label>
                                </div>
                            </div>

                            <div id="artwork-limit-box" class="mb-3" style="display: none;">
                                <label for="artwork_limit" class="form-label">How many artworks? (6 to 15)</label>
                                <input type="number" class="form-control" name="artwork_limit" id="artwork_limit"
                                    min="6" max="15">
                                <div class="form-text">Each additional artwork costs $1. Total will be calculated below.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="fw-bold">Total Fee:</label>
                                <p class="h5 text-success" id="totalFee">$5</p>
                            </div>

                            {{-- Hidden input for final total fee --}}
                            <input type="hidden" name="total_amount" id="total_amount" value="5">

                            <button type="submit" class="btn btn-success w-100">Confirm & Pay</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        const defaultPrice = 5;
        const perArtworkPrice = 1;

        const artworkLimitInput = document.getElementById('artwork_limit');
        const artworkBox = document.getElementById('artwork-limit-box');
        const totalFeeDisplay = document.getElementById('totalFee');
        const totalAmountInput = document.getElementById('total_amount');

        function updateTotal() {
            const selected = document.querySelector('input[name="package_type"]:checked').value;
            if (selected === 'default') {
                totalFeeDisplay.textContent = `$${defaultPrice}`;
                totalAmountInput.value = defaultPrice;
            } else {
                const count = parseInt(artworkLimitInput.value) || 6;
                const extraArtworks = count - 5;
                const total = defaultPrice + (extraArtworks * perArtworkPrice);
                totalFeeDisplay.textContent = `$${total}`;
                totalAmountInput.value = total;
            }
        }

        document.querySelectorAll('input[name="package_type"]').forEach((el) => {
            el.addEventListener('change', function() {
                if (this.value === 'extended') {
                    artworkBox.style.display = 'block';
                    updateTotal();
                } else {
                    artworkBox.style.display = 'none';
                    totalFeeDisplay.textContent = `$${defaultPrice}`;
                    totalAmountInput.value = defaultPrice;
                }
            });
        });

        artworkLimitInput.addEventListener('input', updateTotal);
    </script>
@endsection
