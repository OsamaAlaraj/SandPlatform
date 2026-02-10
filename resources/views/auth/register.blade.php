@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
@endphp

<x-guest-layout>
    <!-- Custom CSS for register page -->
    <link rel="stylesheet" href="{{ asset('css/forms.style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sanad.css') }}">
    <link rel="stylesheet" href="{{ asset('css/register.style.css') }}">

    <div class="main-container">
        <!-- Header section with back button and language switcher -->
        <div id="header">
            <a href="{{ route('home') }}" class="back-link">
                {{ app()->getLocale() == 'ar' ? '➔' : '←' }} {{ __('messages.back') }}
            </a>
            <div class="lang-switch">
                <a href="{{ LaravelLocalization::getLocalizedURL('ar', route('register')) }}" class="{{ app()->getLocale() == 'ar' ? 'active' : '' }}">عربي</a>
                <a href="{{ LaravelLocalization::getLocalizedURL('en', route('register')) }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
            </div>
        </div>

        <!-- Registration form container -->
        <div class="form-container">
            <h1 class="form-title">{{ __('messages.welcome_to_sanad') }}</h1>
            <p class="form-subtitle">{{ __('messages.register_subtitle') }}</p>

            <!-- Registration form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name input field -->
                <div class="form-group">
                    <x-input
                        type="text"
                        name="name"
                        placeholder="{{ __('messages.name') }}"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        field="name"
                    />
                    <x-field-error field="name" />
                </div>

                <!-- Email input field -->
                <div class="form-group">
                    <x-input
                        type="email"
                        name="email"
                        placeholder="{{ __('messages.email') }}"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        field="email"
                    />
                    <x-field-error field="email" />
                </div>

                <!-- Phone number input field -->
                <div class="form-group">
                    <x-input
                        type="tel"
                        name="phone"
                        placeholder="{{ __('messages.phone') }}"
                        value="{{ old('phone') }}"
                        required
                        autocomplete="tel"
                        field="phone"
                    />
                    <x-field-error field="phone" />
                </div>

                <!-- Birth date input field -->
                <div class="form-group">
                    <x-input
                        type="date"
                        name="birth_date"
                        placeholder="{{ __('messages.birth_date') }}"
                        value="{{ old('birth_date') }}"
                        required
                        field="birth_date"
                    />
                    <x-field-error field="birth_date" />
                </div>

                <!-- Password input field with toggle visibility -->
                <div class="form-group password-container">
                    <x-input
                        type="password"
                        name="password"
                        placeholder="{{ __('messages.password') }}"
                        required
                        autocomplete="new-password"
                        id="password"
                        field="password"
                    />
                    <span class="password-toggle" onclick="togglePassword()">👁</span>
                    <x-field-error field="password" />
                </div>

                <!-- Confirm Password input field with toggle visibility -->
                <div class="form-group password-container">
                    <x-input
                        type="password"
                        name="password_confirmation"
                        placeholder="{{ __('messages.confirm_password') }}"
                        required
                        autocomplete="new-password"
                        id="password_confirmation"
                        field="password_confirmation"
                    />
                    <span class="password-toggle" onclick="togglePasswordConfirmation()">👁</span>
                    <x-field-error field="password_confirmation" />
                </div>

                <!-- Terms and conditions -->
                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="terms-container">
                        <x-checkbox name="terms" id="terms" required />
                        <label for="terms">
                            {!! __('messages.terms_and_privacy') !!}
                        </label>
                    </div>
                @endif

                <!-- Submit button -->
                <x-button>{{ __('messages.register') }}</x-button>
            </form>

            <!-- Link to login page -->
            <div class="form-link">
                {{ __('messages.already_registered') }} 
                <a href="{{ route('login') }}">{{ __('messages.login') }}</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-container:first-of-type .password-toggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleIcon.textContent = '👁';
            }
        }

        function togglePasswordConfirmation() {
            const passwordInput = document.getElementById('password_confirmation');
            const toggleIcon = document.querySelector('.password-container:last-of-type .password-toggle');
            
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
