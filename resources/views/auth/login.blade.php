@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
@endphp

<x-guest-layout>
    <!-- Custom CSS for login page -->
    <link rel="stylesheet" href="{{ asset('css/forms.style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sanad.css') }}">


    <div class="main-container">
        <!-- Header section with back button and language switcher -->
        <div id="header">
            <a href="{{ route('home') }}" class="back-link">
                {{ app()->getLocale() == 'ar' ? '➔' : '←' }} {{ __('messages.back') }}
            </a>
            <div class="lang-switch">
                <a href="{{ LaravelLocalization::getLocalizedURL('ar', route('login')) }}" class="{{ app()->getLocale() == 'ar' ? 'active' : '' }}">عربي</a>
                <a href="{{ LaravelLocalization::getLocalizedURL('en', route('login')) }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
            </div>
        </div>

        <!-- Login form container -->
        <div class="form-container">
            <h1 class="form-title">{{ __('messages.welcome_back') }}</h1>


            <!-- Status Message -->
            @if (session('status'))
                <div class="success-message">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Login form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email input field -->
                <div class="form-group">
                    <x-input
                        type="email"
                        name="email"
                        placeholder="{{ __('messages.email') }}"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        field="email"
                    />
                    <x-field-error field="email" />
                </div>

                <!-- Password input field with toggle visibility -->
                <div class="form-group password-container">
                    <x-input
                        type="password"
                        name="password"
                        placeholder="{{ __('messages.password') }}"
                        required
                        autocomplete="current-password"
                        id="password"
                        field="password"
                    />
                    <span class="password-toggle" onclick="togglePassword()">👁</span>
                    <x-field-error field="password" />
                </div>

                <!-- Remember me checkbox -->
                <div class="remember-me">
                    <x-checkbox id="remember_me" name="remember" />
                    <label for="remember_me">{{ __('messages.remember_me') }}</label>
                </div>

                <!-- Forgot password link -->
                {{-- <div id="forgot-pass">
                    @if (Route::has('password.request'))
                        <a id="forgot-password-link" href="{{ route('password.request') }}">
                            {{ __('messages.forgot_password') }}
                        </a>
                    @endif
                </div> --}}

                <!-- Submit button -->
                <x-button>{{ __('messages.login') }}</x-button>
            </form>

            <!-- Link to registration page -->
            <div class="form-link">
                {{ __('messages.no_account') }} 
                <a href="{{ route('register') }}">{{ __('messages.create_account') }}</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleIcon.textContent = '👁';
            }
        }
    </script>
</x-guest-layout>
