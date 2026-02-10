@php use Mcamara\LaravelLocalization\Facades\LaravelLocalization; @endphp

<!-- شريط التنقل -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
  <div class="container d-flex justify-content-between align-items-center">

    <!-- الشعار -->
    <a class="navbar-brand fw-bold text-success" href="{{ url('/') }}">
      <img src="{{ asset('images/image 8.png') }}" alt="الشعار">
    </a>

    <!-- زر التبديل للموبايل -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- القائمة -->
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item px-2">
          <a class="nav-link scroll-link {{ request()->is('/') ? 'active' : '' }}" href="{{ request()->is('/') ? '#hero-section' : url('/') . '#hero-section' }}" data-page="home">{{ __('messages.home') }}</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link scroll-link" href="{{ request()->is('/') ? '#donation-section' : url('/') . '#donation-section' }}" data-page="about">{{ __('messages.about') }}</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link scroll-link" href="{{ request()->is('/') ? '#posts-section' : url('/') . '#posts-section' }}" data-page="goals">{{ __('messages.goals') }}</a>
        </li>
        <li class="nav-item px-2">
          <a class="nav-link scroll-link" href="{{ request()->is('/') ? '#contact-section' : url('/') . '#contact-section' }}" data-page="contact">{{ __('messages.contact') }}</a>
        </li>
      </ul>

      <!-- اللغة + زر التبرع + البروفايل داخل الـ collapse للموبايل -->
      <div class="d-flex align-items-center gap-3 {{ app()->getLocale() == 'ar' ? 'me-auto' : 'ms-auto' }} flex-lg-row flex-column mt-3 mt-lg-0">
        <a href="{{ route('site-donate') }}">
          <button class="btn donate-btn-green w-auto">
            <img src="{{ asset('images/Layer_1.png') }}" alt="">
            {{ __('messages.donate_us') }}
          </button>
        </a>
        <span class="lang-switch">
          <a href="/ar" class="lang {{ app()->getLocale() == 'ar' ? 'active' : '' }}" data-lang="ar">AR</a> |
          <a href="/en" class="lang {{ app()->getLocale() == 'en' ? 'active' : '' }}" data-lang="en">EN</a>
        </span>

        @auth
        <!-- User Profile Dropdown -->
        <div class="dropdown">
          <button class="btn btn-link nav-link dropdown-toggle d-flex align-items-center gap-2 p-0 border-0" type="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
            <img src="{{ auth()->user()->profile_photo_url ?? asset('images/user-img.jpg') }}" alt="{{ auth()->user()->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #4CAF50;">
            <span class="fw-semibold d-none d-md-inline text-dark">{{ auth()->user()->name }}</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width: 200px; z-index: 2000;">
                    @if(auth()->user()->is_admin)
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>{{ __('messages.dashboard') }}
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    @endif
            <li>
              <a class="dropdown-item" href="{{ route('donor.profile') }}">
                <i class="bi bi-card-list me-2"></i>{{ __('messages.my_posts') }}
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="{{ route('donation-requests.create') }}">
                <i class="bi bi-plus-square me-2"></i>{{ __('messages.add_post') }}
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" href="{{ route('donor.profile') }}">
                <i class="bi bi-person me-2"></i>{{ __('messages.my_profile') }}
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="{{ route('profile.show') }}">
                <i class="bi bi-gear me-2"></i>{{ __('messages.settings') }}
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="dropdown-item text-danger w-100 text-start border-0 bg-transparent">
                  <i class="bi bi-box-arrow-right me-2"></i>{{ __('messages.logout') }}
                </button>
              </form>
            </li>
          </ul>
        </div>
        @endauth
        @guest
        <div class="d-flex align-items-center gap-2">
          <a href="{{ route('login') }}" class="btn btn-outline-success">{{ __('messages.login') }}</a>
          <a href="{{ route('register') }}" class="btn btn-success text-white">{{ __('messages.create_account') }}</a>
        </div>
        @endguest
      </div>
    </div>

  </div>
</nav>
