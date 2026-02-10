@php use Mcamara\LaravelLocalization\Facades\LaravelLocalization; @endphp

<x-app-layout>
    @section('title', __('messages.donation_effect'))
    
    @push('styles')
        <!-- Custom CSS files for donation effect page -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/globle.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/home.css') }}" />
        <style>
            /* الأزرار */
            .donate-btn-green {
                background-color: #4CAF50;
                color: white;
                border-radius: 20px;
                padding: 8px 20px;
                font-weight: bold;
                border: none;
            }
            .donate-btn-green:hover {
                background-color: #218838 !important;
                box-shadow: 0 4px 15px rgba(0, 128, 0, 0.3);
                color: white;
            }

            .donate-btn-orange {
                background-color: #F47824;
                color: white;
                border-radius: 20px;
                padding: 10px 24px;
                font-weight: bold;
                border: none;
            }
            .donate-btn-orange:hover {
                background-color: #eb792e !important;
                box-shadow: 0 4px 15px rgba(0, 128, 0, 0.3);
                color: white;
            }

            /* اللغة */
            .lang-switch .lang {
                text-decoration: none;
                color: #888;
                font-weight: 500;
            }

            .lang-switch .lang.active {
                color: #000;
                font-weight: 700;
            }

            /* القائمة */
            .nav-link.active {
                color: #4CAF50 !important;
                font-weight: bold;
            }

            .navbar-nav .nav-item {
                padding-right: 0.5rem;
                padding-left: 0.5rem;
                font-size: 18px;
            }

            /* سكشن الإحصائيات */
            .stats-section {
                text-align: center;
                padding: 50px 0;
            }
            .stats-section h2 {
                font-weight: bold;
                margin-bottom: 40px;
            }
            .stat-card {
                border: 2px solid #28a745;
                border-radius: 10px;
                padding: 30px 20px;
                transition: transform 0.3s ease;
            }
            .stat-card:hover {
                transform: translateY(-5px);
            }
            .stat-card.green {
                background-color: #28a745;
                color: white;
            }
            .stat-card h3 {
                font-size: 1.3rem;
                margin-bottom: 20px;
                font-weight: 600;
            }
            .stat-card p {
                font-size: 2rem;
                font-weight: bold;
                margin: 0;
            }

            /* سكشن قصص نجاح */
            body{ background:#fff; }
            .section-title{
                font-weight: 800;
                font-size: 2rem;
                margin: 2rem 0 1.25rem;
                text-align: center;
            }
            .donation-card{
                border: 0;
                border-radius: 14px;
                overflow: hidden;
                box-shadow: 0 8px 22px rgba(0,0,0,.08);
                background: #fff;
                height: 100%;
            }
            .donation-card .img-wrap{
                position: relative;
                height: 220px;
                overflow: hidden;
            }
            .donation-card img{
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }
            .category-badge{
                position: absolute;
                bottom: 14px;
                right: 14px;
                padding: .35rem .75rem;
                font-size: .9rem;
                border-radius: 10px;
                color: #fff;
                box-shadow: 0 6px 14px rgba(0,0,0,.15);
            }
            .badge-edu{ background:#1f96ff; }
            .badge-health{ background:#6456ff; }
            .badge-food{ background:#35b56a; }
            .badge-emergency{ background:#ff6b6b; }
            .badge-housing{ background:#4ecdc4; }

            .donation-card .card-body{
                padding: 1.15rem 1.25rem 1rem;
            }
            .donation-title{
                font-weight: 700;
                font-size: 1.1rem;
                margin-bottom: .35rem;
                color:#1c1d1f;
            }
            .donation-sub{
                color:#4b4f56;
                margin: 0 0 .75rem;
            }

            .progress{
                height: 10px;
                background: #e9ecef;
                border-radius: 8px;
                overflow: hidden;
            }
            .progress-bar{ background:#28a745; }

            .goal{
                color:#7b7f86;
                font-weight: 600;
                font-size: .95rem;
            }
            .goal .amount{
                color:#6b6f76;
                font-weight: 700;
            }
            .pill{
                background:#f2f2f2;
                padding: .35rem .65rem;
                border-radius: 10px;
                font-weight: 700;
                font-size: .95rem;
                color:#5f6368;
            }

            /* أزرار السلايدر */
            .swiper-button-next, .swiper-button-prev{
                width: 46px;
                height: 46px;
                border-radius: 50%;
                background:#ffc34d;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 8px 22px rgba(0,0,0,.18);
            }
            .swiper-button-next::after, .swiper-button-prev::after{
                font-size: 1.25rem;
                color:#fff;
            }

            /* نقاط الباجينيشن */
            .swiper-pagination{
                margin-top: 20px;
                text-align: center;
            }
            .swiper-pagination-bullet{
                width: 12px;
                height: 12px;
                background: #d6d6d6;
                opacity: 1;
                margin: 0 5px !important;
            }
            .swiper-pagination-bullet-active{
                background: #ffc34d;
            }

            /* سكشن الفيديو */
            .video-section {
                position: relative;
                padding: 50px 0;
            }

            .video-wrapper {
                position: relative;
                overflow: hidden;
                border-radius: 15px;
            }

            .video-wrapper video {
                width: 100%;
                border-radius: 15px;
            }
            /* زر التشغيل */
            .play-btn {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: rgba(0,0,0,0.7);
                width: 70px;
                height: 70px;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                cursor: pointer;
                transition: 0.3s;
            }

            .play-btn:hover {
                background: rgba(0,0,0,0.9);
                transform: translate(-50%, -50%) scale(1.1);
            }

            .play-btn::before {
                content: "";
                border-style: solid;
                border-width: 12px 0 12px 20px;
                border-color: transparent transparent transparent #fff;
                margin-left: 5px;
            }

            /* النص أسفل الفيديو */
            .video-caption {
                position: absolute;
                bottom: 10px;
                left: 15px;
                color: #333;
                font-size: 1rem;
                font-weight: 500;
            }

            /* السهم الأصفر */
            .arrow-btn {
                position: absolute;
                top: 50%;
                right: -40px;
                transform: translateY(-50%);
                background: #ffc107;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                cursor: pointer;
                transition: 0.3s;
            }

            .arrow-btn:hover {
                background: #e0a800;
                transform: translateY(-50%) scale(1.1);
            }

            .arrow-btn::before {
                content: "→";
                font-size: 1.5rem;
                color: white;
            }

            @media (max-width: 768px) {
                .stat-card {
                    margin-bottom: 20px;
                }
                .arrow-btn {
                    right: -20px;
                    width: 40px;
                    height: 40px;
                }
                .arrow-btn::before {
                    font-size: 1.2rem;
                }
            }
        </style>
    @endpush

    <!-- السكشن الثاني - الإحصائيات -->
    <section class="container stats-section">
        <h2 data-aos="fade-up">{{ __('messages.thank_you_donation') }}</h2>
        <div class="row justify-content-center">
            
            <!-- الهدف الأول -->
            <div class="mb-3 col-md-4 col-sm-12" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-card green">
                    <h3>{{ __('messages.completed_goals') }}</h3>
                    <p>{{ $completedRequests }}</p>
                </div>
            </div>

            <!-- الهدف الثاني -->
            <div class="mb-3 col-md-4 col-sm-12" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-card">
                    <h3>{{ __('messages.total_donors') }}</h3>
                    <p style="color: #28a745;">+{{ $totalDonors }}</p>
                </div>
            </div>

            <!-- الهدف الثالث -->
            <div class="mb-3 col-md-4 col-sm-12" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-card">
                    <h3>{{ __('messages.total_beneficiaries') }}</h3>
                    <p style="color: #28a745;">+{{ $totalBeneficiaries }}</p>
                </div>
            </div>

        </div>
    </section>

    
    <!-- سكشن قصص نجاح -->
    <div class="container">
        <h2 class="section-title">{{ __('messages.success_stories') }}</h2>

        <!-- Swiper -->
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                @forelse($completedDonationRequests as $request)
                <!-- بطاقة -->
                <div class="swiper-slide" data-aos="fade-up" data-aos-delay="100">
                    <div class="card donation-card">
                        <div class="img-wrap">
                            @if($request->getMedia('images')->count() > 0)
                                <img src="{{ $request->getMedia('images')->first()->getUrl() }}" alt="{{ $request->title }}">
                            @else
                                <img src="{{ asset('images/image 12.png') }}" alt="{{ $request->title }}">
                            @endif
                            <span class="category-badge badge-{{ $request->category->value }}">{{ __('messages.' . $request->category->value) }}</span>
                        </div>
                        <div class="card-body">
                            <h3 class="donation-title">{{ $request->title }}</h3>
                            <p class="donation-sub">{{ __('messages.amount_received_successfully') }}</p>
                            <div class="mb-3 progress">
                                <div class="progress-bar" style="width:100%"></div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="goal">{{ __('messages.target') }} : <span class="amount">{{ number_format($request->target_amount) }} ش</span></div>
                                <div class="pill">100%</div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center col-12">
                    <p>{{ __('messages.no_completed_requests') }}</p>
                </div>
                @endforelse

            </div>

            <!-- أزرار -->
            <div class="swiper-button-next" data-aos="fade-left" data-aos-delay="400"></div>
            <div class="swiper-button-prev" data-aos="fade-right" data-aos-delay="400"></div>
            <!-- النقاط -->
            <div class="swiper-pagination" data-aos="fade-up" data-aos-delay="500"></div>
        </div>
    </div>

    <!-- السكشن الرابع - الفيديو -->
    <section class="container video-section">
        <h3 class="mb-4 text-end fw-bold">{{ __('messages.touching_moments') }}</h3>

        <div class="position-relative d-flex justify-content-center">
            <div class="video-wrapper w-100">
                <!-- صورة بوستر للفيديو -->
                <video poster="{{ asset('images/image 12.png') }}" controls style="height: 450px;"></video>
                <!-- زر التشغيل -->
                <div class="play-btn"></div>
                <!-- التسمية أسفل الفيديو -->
                <div class="video-caption">{{ __('messages.ahmed_story') }}</div>
            </div>

            <!-- زر السهم الأصفر -->
            <div class="arrow-btn"></div>
        </div>
    </section>

    @push('scripts')
        <!-- Swiper JS -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
        <!-- AOS JS -->
        <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
        <script>
            // تهيئة Swiper
            var swiper = new Swiper(".mySwiper", {
                slidesPerView: 1,
                spaceBetween: 20,
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                grabCursor: true,
                breakpoints: {
                    768: { slidesPerView: 2 },
                    992: { slidesPerView: 3 }
                }
            });

            // تهيئة AOS
            AOS.init({
                duration: 900,
                once: true
            });
        </script>
    @endpush
</x-app-layout>
