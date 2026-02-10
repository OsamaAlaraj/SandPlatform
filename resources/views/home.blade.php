<x-app-layout>
    @push('styles')
        <!-- Custom CSS files for home page -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/globle.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/home.css') }}" />
    @endpush

    <!--  ================================= start hero ====================== -->

    <!-- قسم الهبوط -->
    <section class="py-5 hero-section" id="hero-section">
      <div class="container">
        <div class="row flex-column-reverse flex-md-row align-items-center gy-4">
          <!-- النص -->
          <div class="col-md-6">
            <h1 class="fs-4 fs-md-3 lh-lg">
              {{ __('messages.hero_title') }}
            </h1>
            <p class="mt-3 fs-5">{{ __('messages.hero_subtitle') }}</p>
            <p class="mt-2 text-muted">{{ __('messages.test_arabic') }}</p>
            <a href="{{ route('donate') }}" class="mt-3 btn donate-btn-orange">
              <img src="{{ asset('images/Layer_1.png') }}" alt="">
              {{ __('messages.donate_now') }}
            </a>
          </div>
          <!-- الصور -->
          <div class="col-md-6 position-relative">
            <div class="image-stack-2">
              <img src="{{ asset('images/image 11.png') }}" alt="صورة 1" class="stack-img img1">
              <img src="{{ asset('images/image 10.png') }}" alt="صورة 2" class="stack-img img2">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================== end hero ============================================== -->

    <!-- ===================================== قسم التبرع الآن =============================-->
    <section class="p-5 text-center bg-white" id="donation-section">
      <div class="container" data-aos="fade-up" data-aos-duration="1000">
          <p class="lead">
            {{ __('messages.donation_description') }}
          </p>
          <a href="{{ route('donate') }}" class="mt-3 btn btn-success btn-lg donate-btn-green">
            <img src="{{ asset('images/Layer_1.png') }}" alt=""> {{ __('messages.donate_now') }}
          </a>
      </div>
    </section>
    <!--  ======================================= end ================================= -->

    <!-- ================================قسم طالب المساعدة ================================ -->
    <section class="py-5" style="background:  #4caf4c21 100%;" id="help-request-section">
      <div class="container" data-aos="fade-up" data-aos-duration="1000">
        <div class="row justify-content-center">
          <div class="col-lg-10">
            <div class="gap-2 p-5 text-white rounded d-flex flex-column-reverse flex-md-row bg-dark position-relative align-items-center justify-content-between">

               <!-- صورة الزخرفة -->
               <img src="{{ asset('images/Group 3 (1).png') }}" alt="زخرفة" class="top-0 bottom-0 no-img position-absolute me-2 ms-0" style="width: 100px; margin-top: -12px;">
              <!-- النص -->
                <div>
                  <p class="mb-2 fs-5">" {{ __('messages.help_request_title') }} "</p>
                  <p class="mb-3 small">{{ __('messages.help_request_description') }}</p>
                  <a href="#" class="btn btn-outline-light donate-btn-orange">{{ __('messages.create_account') }}</a>
                </div>

                <!--الصورةة -->
                <div class="flex-shrink-0">
                  <img src="{{ asset('images/image 12.png') }}" alt="طفل يبتسم" class="rounded shadow img-fluid" style="max-height: 230px;">
                </div>

              <!-- صورة الزخرفة -->
              <img src="{{ asset('images/Group 2.png') }}" alt="زخرفة" class="bottom-0 no-img position-absolute me-2 ms-0" style="width: 100px; margin-bottom: -12px;">
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ========================================= end ================================================ -->

      <!--====================================== قسم الداعمين ====================================-->
      <section class="py-5 bg-white" id="supporters-section">
        <div class="" data-aos="fade-up" data-aos-duration="1000">
            <div class="p-4 pt-5 text-center text-white rounded bg-dark position-relative custom-card rounded-0">
              <p class="mb-3 h5">{{ __('messages.supporters_title') }}</p>
              <p class="small">{{ __('messages.supporters_description') }}</p>
              <a href="#" class="mt-3 btn btn-outline-light donate-btn-green">{{ __('messages.create_account') }}</a>
              <div class="chevron-deco"></div>
            </div>
           <!-- صورة الزخرفة -->
           <img src="{{ asset('images/Group 4.png') }}" alt="زخرفة" class="bottom-0 position-absolute start-50 translate-middle-x" style="width: 210px; margin-bottom: -13px;">
        </div>
      </section>
    <!-- ============================================== end  ============================================ -->

    <!-- ============================================== posttttt  ============================================ -->
    <div class="container py-5" id="posts-section">
        <div class="mb-4 text-center">
          <h4 class="fw-bold">{{ __('messages.posts_title') }}</h4>
          <p class="text-muted">{{ __('messages.posts_description') }}</p>
        </div>

      <!-- سلايدر Swiper -->
       <div class="position-relative">
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">

          @forelse($donationRequests as $request)
          @php
            $media = $request->getMedia('images')->first();
            $progress = $request->target_amount > 0 ? min(100, round((($request->current_amount ?? 0) * 100) / $request->target_amount)) : 0;
          @endphp
          <div class="swiper-slide" data-aos="zoom-in" data-aos-duration="1000">
            <div class="card h-100">
              <div class="position-relative">
                @if($media)
                  <img src="{{ $media->getUrl() }}" class="card-img-top" alt="{{ $request->title }}" />
                @else
                  <img src="{{ asset('images/placeholder.jpg') }}" class="card-img-top" alt="{{ $request->title }}" />
                @endif
                <span class="badge bg-success badge-position">{{ __('messages.' . $request->category->value) }}</span>
              </div>
              <div class="card-body d-flex flex-column">
                <h6 class="card-title fw-bold">{{ Str::limit($request->title, 70) }}</h6>
                <a href="{{ route('donation-requests.show', $request) }}" class="mb-3 btn btn-details">{{ __('messages.view_details') }} <i class="bi bi-arrow-left"></i></a>
                <div class="mb-2 d-flex justify-content-between goal-text">
                  <span>{{ __('messages.goal') }}: {{ number_format($request->target_amount) }} ش</span>
                  <span>{{ $progress }}%</span>
                </div>
                <div class="progress">
                  <div class="progress-bar" style="width: {{ $progress }}%"></div>
                </div>
              </div>
            </div>
          </div>
          @empty
            <div class="swiper-slide">
              <div class="card">
                <div class="card-body text-center text-muted">{{ __('messages.no_requests_found') }}</div>
              </div>
            </div>
          @endforelse

        </div>

        <!-- أزرار التنقل -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>

        <!-- Pagination -->
        <div class="mt-3 swiper-pagination"></div>
      </div>
    </div>
    <!-- ============================================== end  ============================================ -->

    <!-- ========================== قسم تواصل معنا =========================== -->
    <section class="contact-section" id="contact-section">
      <div class="container" data-aos="fade-up" data-aos-duration="1000">
        <h5 class="mb-3">{{ __('messages.contact_title') }}</h5>
        <p class="mb-4 text-muted">{{ __('messages.contact_description') }}</p>

        <div class="contact-form">
          <form id="contactForm" method="POST" action="{{ route('contact.store') }}">
            @csrf
            <div class="mb-3 text-start">
              <input type="text" class="form-control" name="name" placeholder="{{ __('messages.name') }}" required>
            </div>
            <div class="mb-3 text-start">
              <input type="email" class="form-control" name="email" placeholder="{{ __('messages.email') }}" required>
            </div>
            <div class="mb-3 text-start">
              <textarea class="form-control" name="message" rows="4" placeholder="{{ __('messages.message') }}" required></textarea>
            </div>
            <button type="submit" class="btn btn-send ms-auto d-block">{{ __('messages.send') }}</button>
          </form>
        </div>
      </div>
    </section>
    <!--   ======================== end =============================  -->

    <!-- Swiper JavaScript -->
    @push('scripts')
    <script>
      // انتظار تحميل الصفحة والمكتبات
      document.addEventListener('DOMContentLoaded', function() {
        // تأخير قصير للتأكد من تحميل جميع المكتبات
        setTimeout(function() {
          // التأكد من وجود Swiper قبل التهيئة
          if (typeof Swiper !== 'undefined') {
            const swiper = new Swiper(".mySwiper", {
              slidesPerView: 1,
              slidesPerGroup: 1,
              spaceBetween: 20,
              loop: true,
              grabCursor: true,
              autoplay: {
                delay: 4000,
                disableOnInteraction: false,
              },
              pagination: {
                el: ".swiper-pagination",
                clickable: true,
              },
              navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
              },
              breakpoints: {
                768: {
                  slidesPerView: 2,
                  slidesPerGroup: 2,
                },
                992: {
                  slidesPerView: 3,
                  slidesPerGroup: 3,
                },
              },
            });
            console.log('Swiper initialized successfully');
          } else {
            console.error('Swiper library is not loaded');
          }
        }, 100); // تأخير 100ms

        // Smooth scroll functionality (only for home page)
        const scrollLinks = document.querySelectorAll('.scroll-link');

        scrollLinks.forEach(link => {
          link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');

            // Only handle if it's a hash link (not full URL)
            if (href.startsWith('#')) {
              e.preventDefault();

              const targetId = href;
              const targetSection = document.querySelector(targetId);

              if (targetSection) {
                // حساب المسافة مع مراعاة ارتفاع الناف بار
                const navbarHeight = document.querySelector('.navbar').offsetHeight;
                let targetPosition;

                // إذا كان الرابط هو الرئيسية، نذهب إلى أعلى الصفحة
                if (targetId === '#hero-section') {
                  targetPosition = 0;
                } else {
                  targetPosition = targetSection.offsetTop - navbarHeight - 20;
                }

                // إغلاق الناف بار في الموبايل إذا كان مفتوح
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse.classList.contains('show')) {
                  const navbarToggler = document.querySelector('.navbar-toggler');
                  navbarToggler.click();
                }

                // تنفيذ الـ smooth scroll
                window.scrollTo({
                  top: targetPosition,
                  behavior: 'smooth'
                });

                // إضافة تأثير بصري للرابط النشط
                scrollLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
              }
            }
          });
        });

        // تحديث الرابط النشط عند التمرير
        window.addEventListener('scroll', function() {
          const sections = document.querySelectorAll('section[id], div[id]');
          const scrollPosition = window.scrollY + 100;

          // إزالة الكلاس النشط من جميع الروابط
          scrollLinks.forEach(link => link.classList.remove('active'));

          // إذا كنا في أعلى الصفحة، نشغل رابط الرئيسية
          if (window.scrollY < 100) {
            const homeLink = document.querySelector('a[href="#hero-section"]');
            if (homeLink) {
              homeLink.classList.add('active');
            }
            return;
          }

          // البحث عن القسم النشط
          sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');

            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
              const activeLink = document.querySelector(`a[href="#${sectionId}"]`);
              if (activeLink) {
                activeLink.classList.add('active');
              }
            }
          });
        });
      });
    </script>
    @endpush
</x-app-layout>
