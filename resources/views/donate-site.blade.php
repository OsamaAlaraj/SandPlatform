<x-app-layout>
    @section('title', __('messages.donate_now'))

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/globle.css') }}" />
        <style>
            body { background-color: #e8f0e6; font-family: 'Cairo', sans-serif; }
            .btn-green { background-color: #4CAF50; color: white; border-radius: 8px; padding: 8px 20px; font-weight: bold; border: none; }
            .btn-green:hover { background-color: #218838 !important; color: white; }
            .donation-box { max-width: 600px; margin: auto; background: #fff; border-radius: 12px; box-shadow: 0 0 20px rgba(0,0,0,0.05); padding: 30px; margin-top: 60px; }
            .amount-btn { width: 100px; }
            .amount-input { width: 150px; }
            form .form-control{ border: 1px solid #4caf4f2b; border-radius: 4px; font-size: 0.95rem; background-color: #4caf4f2b !important; padding: 15px; }
            .donation-method { border: 1px solid #ccc; padding: 10px; border-radius: 8px; margin-top: 15px; }
        </style>
    @endpush

    <div class="container">
        <div class="donation-box">
            <div class="d-flex justify-content-between mb-3">
                <a href="{{ route('home') }}" class="text-decoration-none fw-bold text-dark">
                    <i class="fa-solid fa-arrow-right-long ms-2"></i> {{ __('messages.back') }}
                </a>
            </div>

            <div class="text-center mb-3">
                <img src="{{ asset('images/Layer_1.png') }}" alt="Sanad Logo" style="width:80px;height:auto;object-fit:contain;">
                <p class="mt-2 mb-1 fw-bold">{{ __('messages.you_are_supporting') }} {{ config('app.name') }}</p>
                <small class="text-muted">{{ __('messages.support_type') }} {{ __('messages.platform_support') }}</small>
            </div>

            <h6 class="mb-3">{{ __('messages.enter_your_donation') }}</h6>

            <div class="d-flex justify-content-center gap-2 mb-3 flex-wrap">
                <button class="btn btn-outline-secondary amount-btn" data-amount="10">10$</button>
                <button class="btn btn-outline-secondary amount-btn" data-amount="20">20$</button>
                <button class="btn btn-outline-secondary amount-btn" data-amount="50">50$</button>
                <button class="btn btn-outline-secondary amount-btn" data-amount="100">100$</button>
            </div>

            <form method="POST" action="{{ route('site-donations.store') }}">
                @csrf
                <div class="input-group mb-3 amount-input mx-auto">
                    <span class="input-group-text">$ USD</span>
                    <input type="number" class="form-control text-end" name="amount" id="customAmount" placeholder="0.00" required>
                </div>
                @error('amount')
                    <div class="text-danger text-center mb-3">{{ $message }}</div>
                @enderror

                <div class="mb-3">
                    <label class="form-label fw-bold">{{ __('messages.donation_message') }}</label>
                    <textarea class="form-control" name="message" rows="3" placeholder="{{ __('messages.donation_message_placeholder') }}"></textarea>
                </div>

                <br>
                <div class="form-check text-end mb-3">
                    <label class="form-check-label" for="anonymous">
                        {{ __('messages.do_not_publish_name') }}
                    </label>
                    <input class="form-check-input" type="checkbox" name="anonymous" value="1" id="anonymous">
                </div>

                <div class="alert text-end" role="alert">
                    <strong>{{ __('messages.sanad_platform_tips') }}:</strong> <br><br>
                    {{ __('messages.sanad_platform_description') }}
                    <a href="#" class="text-success text-decoration-underline">{{ __('messages.here') }}</a>
                </div>

                <hr>
                <label class="form-label fw-bold">{{ __('messages.payment_method') }}</label>
                <div class="donation-method text-end">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal" checked>
                        <label class="form-check-label" for="paypal">
                            <i class="fa-brands fa-cc-paypal ms-2" style="color: #218838;"></i>
                            {{ __('messages.paypal') }}
                        </label>
                    </div>
                    <hr>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="card" value="card">
                        <label class="form-check-label" for="card">
                            <i class="fa-duotone fa-solid fa-cards-blank ms-2" style="color: #218838;"></i>
                            {{ __('messages.bank_card') }}
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-green w-100 mt-4">{{ __('messages.donate') }}</button>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.querySelectorAll('.amount-btn').forEach(function(button) {
                button.addEventListener('click', function() {
                    const amount = this.getAttribute('data-amount');
                    document.getElementById('customAmount').value = amount;
                });
            });
        </script>
    @endpush
</x-app-layout>


