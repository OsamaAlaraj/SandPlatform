<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ساند - منصة التبرعات') }}</title>

        <!-- Arabic font links -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@100..900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Cairo:wght@200;300;400;500;600&display=swap" rel="stylesheet">

        <!-- Font Awesome icons library -->
        <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.4.2/css/all.css">
        <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.4.2/css/sharp-solid.css">
        <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.4.2/css/sharp-regular.css">
        <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.4.2/css/sharp-light.css">

        <!-- Animation library CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

        <!-- Bootstrap CSS framework -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

        <!-- AOS animation library -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Swiper slider CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Custom Styles -->
        @stack('styles')

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <!-- Navigation -->
        <x-navbar />

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

        <!-- Footer -->
        <x-footer />

        @stack('modals')

        <!-- Contact Success Modal -->
        <div class="modal fade" id="contactSuccessModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">{{ __('messages.contact_sent_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body text-center">
                {{ __('messages.contact_sent_message') }}
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>

        <!-- Swiper JS -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

        <!-- AOS Animation JS -->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>AOS.init();</script>

        <!-- Initialize Bootstrap Dropdowns and Navigation -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // AJAX submit for contact form
                const contactForm = document.getElementById('contactForm');
                if (contactForm) {
                    contactForm.addEventListener('submit', async function(e) {
                        e.preventDefault();
                        const formData = new FormData(contactForm);
                        const response = await fetch(contactForm.action, {
                            method: 'POST',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            body: formData
                        });
                        if (response.ok) {
                            contactForm.reset();
                            const modalEl = document.getElementById('contactSuccessModal');
                            if (modalEl) {
                                const modal = new bootstrap.Modal(modalEl);
                                modal.show();
                            }
                        }
                    });
                }
                // Initialize all dropdowns
                var dropdownElementList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'));
                var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                    return new bootstrap.Dropdown(dropdownToggleEl);
                });

                // Global navigation handling for scroll links
                const scrollLinks = document.querySelectorAll('.scroll-link');

                scrollLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        const href = this.getAttribute('href');

                        // Check if the link contains a hash (section ID)
                        if (href.includes('#')) {
                            const [url, hash] = href.split('#');
                            const currentUrl = window.location.origin + window.location.pathname;

                            // If we're not on the home page, navigate to home first
                            if (!currentUrl.endsWith('/') && !currentUrl.endsWith('/ar') && !currentUrl.endsWith('/en')) {
                                e.preventDefault();

                                // Store the target section in sessionStorage
                                sessionStorage.setItem('scrollToSection', hash);

                                // Navigate to home page
                                window.location.href = url + '#' + hash;
                                return;
                            }

                            // If we're on the home page, handle smooth scroll
                            if (currentUrl.endsWith('/') || currentUrl.endsWith('/ar') || currentUrl.endsWith('/en')) {
                                e.preventDefault();

                                const targetSection = document.querySelector('#' + hash);
                                if (targetSection) {
                                    const navbarHeight = document.querySelector('.navbar').offsetHeight;
                                    let targetPosition;

                                    // If it's the hero section, go to top
                                    if (hash === 'hero-section') {
                                        targetPosition = 0;
                                    } else {
                                        targetPosition = targetSection.offsetTop - navbarHeight - 20;
                                    }

                                    // Close mobile navbar if open
                                    const navbarCollapse = document.querySelector('.navbar-collapse');
                                    if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                                        const navbarToggler = document.querySelector('.navbar-toggler');
                                        if (navbarToggler) navbarToggler.click();
                                    }

                                    // Smooth scroll
                                    window.scrollTo({
                                        top: targetPosition,
                                        behavior: 'smooth'
                                    });

                                    // Update active link
                                    scrollLinks.forEach(l => l.classList.remove('active'));
                                    this.classList.add('active');
                                }
                            }
                        }
                    });
                });

                // Handle scroll to section after page load (for cross-page navigation)
                const scrollToSection = sessionStorage.getItem('scrollToSection');
                if (scrollToSection) {
                    sessionStorage.removeItem('scrollToSection');

                    setTimeout(() => {
                        const targetSection = document.querySelector('#' + scrollToSection);
                        if (targetSection) {
                            const navbarHeight = document.querySelector('.navbar').offsetHeight;
                            let targetPosition;

                            if (scrollToSection === 'hero-section') {
                                targetPosition = 0;
                            } else {
                                targetPosition = targetSection.offsetTop - navbarHeight - 20;
                            }

                            window.scrollTo({
                                top: targetPosition,
                                behavior: 'smooth'
                            });

                            // Update active link
                            const activeLink = document.querySelector(`a[href*="${scrollToSection}"]`);
                            if (activeLink) {
                                scrollLinks.forEach(l => l.classList.remove('active'));
                                activeLink.classList.add('active');
                            }
                        }
                    }, 500); // Wait for page to fully load
                }
            });
        </script>

        <!-- Custom Scripts -->
        @stack('scripts')

        @livewireScripts
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    </body>
</html>

