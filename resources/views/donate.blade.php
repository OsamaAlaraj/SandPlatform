<x-app-layout>
    @section('title', __('messages.donate_now'))

    @push('styles')
        <!-- Custom CSS files for donation page -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/globle.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/home.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/donate.css') }}" />
        <style>
            /* Main container matching home.html */
            .main-container { padding: 2rem; width: 70%; margin: 5rem auto 2rem; }

            /* Page title */
            .page-title { margin-bottom: 1.25rem; }
            .page-title h4 { margin: 0; font-weight: bold; font-size: 1.6rem; color: var(--bodyfont, #333); }

            /* Filters inline - above posts */
            .filters-section { margin-bottom: 2rem; }
            .filters-toggle {
                background: var(--orange, #f47824);
                color: white;
                border: none;
                padding: 0.6rem 1.2rem;
                border-radius: 8px;
                font-weight: 600;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
            }
            .filters-toggle:hover { background: #eb792e; }
            .filters-panel-inline {
                display: none;
                margin-top: 1rem;
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 14px;
                padding: 1.5rem;
                box-shadow: 0 8px 24px rgba(0,0,0,.06);
            }
            .filters-panel-inline.show { display: block; }
            .filters-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 1rem; }

            /* Posts container - vertical layout like home.html */
            .posts-container { display: flex; flex-direction: column; gap: 30px; }

            /* Post card - horizontal layout like home.html */
            .post-card {
                padding: 1.5rem;
                margin-top: 2rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 2rem;
                border-bottom: 1px solid #f2ecec;
                background: #fff;
            }
            /* RTL: keep user/goal section on the right */
            html[dir="rtl"] .post-card { flex-direction: row-reverse; }
            html[dir="ltr"] .post-card { flex-direction: row; }

            .post-content { flex: 1; }

            /* Right container for user + goal */
            .right-container {
                display: flex;
                align-items: center;
                flex-direction: column;
                gap: 20px;
            }

            /* User info matching home.html */
            .post-user {
                display: flex;
                align-items: center;
                gap: 0.8rem;
                min-width: 220px;
            }
            /* RTL: image on the right, text on the left */
            html[dir="rtl"] .post-user { flex-direction: row-reverse; text-align: right; }
            html[dir="ltr"] .post-user { flex-direction: row; text-align: left; }
            .user-img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; }
            .user-name { font-size: 16px; font-weight: bold; margin: 0; }
            .user-role { font-size: 13px; color: #777; }

            /* Goal container matching home.html */
            .goal-container {
                display: flex;
                align-items: flex-start;
                gap: 30px;
                flex-direction: column;
                width: 100%;
            }
            .goal-title { font-weight: bold; font-size: 13px; }
            .goal-range-container { display: flex; flex-direction: column; gap: 10px; width: 100%; }
            .goal-range { background-color: #f9ecec; border-radius: 10px; overflow: hidden; position: relative; width: 100%; height: 10px; }
            .goal-rang-inner { height: 100%; position: absolute; border-radius: 20%; right: 0; top: 0; background-color: var(--orange, #f47824); transition: width .3s ease; }
            html[dir="ltr"] .goal-rang-inner { right: auto; left: 0; }
            .goal-percentage-amount { width: 100%; display: flex; justify-content: space-between; align-items: center; }
            .goal-percentage { box-shadow: 0 4px 15px rgba(0,0,0,0.146); padding: 0.2rem 0.6rem; border-radius: 6px; font-weight: 600; }
            .goal-percentage span { font-weight: 600; }
            .goal-amount { font-weight: 600; }
            .goal-btn { background-color: #4caf50; color: white; border-radius: 5px; padding: 10px 30px; font-size: 20px; border: none; cursor: pointer; }
            .goal-btn:hover { background-color: #218838; }

            /* Post content matching home.html */
            .post-title { font-size: 18px; font-weight: bold; margin-bottom: 0.8rem; }
            .post-text { font-size: 14px; color: #777; margin-bottom: 0.8rem; line-height: 1.8; max-width: 600px; }
            .post-link { color: #4a7bff; font-weight: 600; text-decoration: none; display: inline-block; margin-top: 0.5rem; }
            .post-link:hover { text-decoration: underline; color: #4a7bff; }

            /* Post meta (target + category badges) */
            .post-meta { display: flex; gap: 0.8rem; margin-top: 0.8rem; flex-wrap: wrap; }
            .target-amount { background: #e3f2fd; color: #1976d2; padding: 0.4rem 0.8rem; border-radius: 8px; font-weight: 600; font-size: 13px; }
            .category-badge { background: var(--orange, #f47824); color: #fff; padding: 0.4rem 0.8rem; border-radius: 8px; font-weight: 600; font-size: 13px; }

            /* Filter checkboxes */
            .filters-list label { display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.3rem 0.4rem; border-radius: 8px; transition: background 0.2s; }
            .filters-list label:hover { background: #f9fafb; }
            .filters-list input[type="checkbox"] {
                appearance: none;
                background-color: white;
                border: 1px solid var(--orange, #f47824);
                border-radius: 5px;
                width: 20px;
                height: 20px;
                outline: none;
                cursor: pointer;
                position: relative;
            }
            .filters-list input[type="checkbox"]:checked {
                background-color: var(--orange, #f47824);
                border: 1px solid var(--orange, #f47824);
            }
            .filters-list input[type="checkbox"]:checked::after {
                content: "";
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 10px;
                height: 10px;
                background-color: white;
                border-radius: 50%;
            }
            .btn-apply-filter {
                background-color: var(--orange, #f47824);
                padding: 0.6rem 1.5rem;
                font-size: 1em;
                color: white;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
            }
            .btn-apply-filter:hover { background-color: #eb792e; }

            /* Responsive */
            @media (max-width: 992px) {
                .main-container { width: 90%; }
                .filters-grid { grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); }
            }

            /* Mobile responsive */
            @media (max-width: 768px) {
                .main-container { 
                    width: 95%; 
                    padding: 1rem; 
                    margin: 2rem auto 1rem; 
                }
                
                .post-card { 
                    flex-direction: column !important; 
                    gap: 1rem; 
                    padding: 1rem; 
                    margin-top: 1rem; 
                }
                
                .post-content { 
                    width: 100%; 
                    order: 1; 
                }
                
                .right-container { 
                    width: 100%; 
                    order: 2; 
                    flex-direction: row; 
                    justify-content: space-between; 
                    align-items: flex-start; 
                }
                
                .post-user { 
                    min-width: auto; 
                    flex-direction: column; 
                    text-align: center; 
                    gap: 0.5rem; 
                }
                
                .user-img { 
                    width: 60px; 
                    height: 60px; 
                }
                
                .goal-container { 
                    width: 100%; 
                    max-width: 200px; 
                }
                
                .goal-btn { 
                    font-size: 14px; 
                    padding: 8px 16px; 
                }
                
                .image-gallery { 
                    height: 120px; 
                }
                
                .post-title { 
                    font-size: 16px; 
                }
                
                .post-text { 
                    font-size: 13px; 
                }
                
                .filters-grid { 
                    grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); 
                    gap: 0.5rem; 
                }
                
                .filters-panel-inline { 
                    padding: 1rem; 
                }
            }

            /* Image Gallery Styles */
            .post-images {
                margin-bottom: 1rem;
            }

            .image-gallery {
                display: grid;
                grid-template-columns: 2fr 1fr 1fr;
                gap: 0.5rem;
                height: 150px;
                border-radius: 12px;
                overflow: hidden;
            }

            .gallery-item {
                position: relative;
                overflow: hidden;
            }

            .gallery-item.main-image {
                grid-row: 1 / 3;
            }

            .gallery-item img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.3s ease;
            }

            .gallery-item:hover img {
                transform: scale(1.05);
            }

            .more-images-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.6);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 700;
                font-size: 1.2rem;
            }

            /* Single image layout */
            .image-gallery:has(.gallery-item:only-child) {
                grid-template-columns: 1fr;
                height: 200px;
            }

            /* Two images layout */
            .image-gallery:has(.gallery-item:nth-child(2):last-child) {
                grid-template-columns: 1fr 1fr;
                height: 150px;
            }
        </style>
    @endpush

    <!-- ============================== Main Content Section ================= -->
    <div class="main-container">
      <div class="page-title">
        <h4>{{ __('messages.latest_posts') }}</h4>
      </div>

      <!-- Filters section -->
      <div class="filters-section">
        <button class="filters-toggle" onclick="toggleFilters()">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path d="M1.5 1.5A.5.5 0 0 1 2 1h12a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.128.334L10 8.692V13.5a.5.5 0 0 1-.342.474l-3 1A.5.5 0 0 1 6 14.5V8.692L1.628 3.834A.5.5 0 0 1 1.5 3.5v-2z"/>
          </svg>
          {{ __('messages.filter') }}
        </button>

        <form method="GET" action="{{ url()->current() }}">
          <div class="filters-panel-inline" id="filtersPanel">
            <div class="filters-grid filters-list">
              @foreach($categories as $category)
              <label>
                <input type="checkbox" name="filter[category]" value="{{ $category }}" {{ request('filter.category') == $category ? 'checked' : '' }} />
                {{ __('messages.' . $category) }}
              </label>
              @endforeach
            </div>
            <button type="submit" class="btn-apply-filter">{{ __('messages.filter') }}</button>
          </div>
        </form>
      </div>

      <!-- Posts container -->
      <div class="posts-container">

      @forelse($donationRequests as $request)
      <!-- Post Card -->
      <div class="post-card">
        <!-- Post content (left/center) -->
        <div class="post-content">
          <h5 class="post-title">{{ $request->title }}</h5>
          <p class="post-text">
            {{ Str::limit($request->description, 150) }}
          </p>

          @if($request->getMedia('images')->count() > 0)
          <div class="post-images">
            <div class="image-gallery">
              @foreach($request->getMedia('images')->take(3) as $index => $image)
                <div class="gallery-item {{ $index === 0 ? 'main-image' : 'thumb-image' }}">
                  <img src="{{ $image->getUrl() }}" alt="{{ $request->title }}" />
                  @if($index === 0 && $request->getMedia('images')->count() > 3)
                    <div class="more-images-overlay">
                      <span>+{{ $request->getMedia('images')->count() - 3 }}</span>
                    </div>
                  @endif
                </div>
              @endforeach
            </div>
          </div>
          @endif

          @if(\Illuminate\Support\Str::length($request->description) > 150)
          <a href="{{ route('donation-requests.show', $request) }}" class="post-link">{{ __('messages.read_more') }}</a>
          @endif

          <div class="post-meta">
            <span class="target-amount">{{ __('messages.target') }}: {{ number_format($request->target_amount) }} ش</span>
            <span class="category-badge">{{ __('messages.' . $request->category->value) }}</span>
          </div>
        </div>

        <!-- Right container (user info + goal) -->
        <div class="right-container">
          <div class="post-user">
            <img src="{{ $request->user->profile_photo_url ?? asset('images/user-img.jpg') }}" alt="user" class="user-img" />
            <div>
              <h6 class="user-name">{{ $request->user->name }}</h6>
              <span class="user-role">{{ __('messages.' . $request->category->value) }}</span>
            </div>
          </div>

          @php
            $progressPercent = ($request->target_amount && $request->target_amount > 0)
              ? min(100, round((($request->current_amount ?? 0) * 100) / $request->target_amount))
              : 0;
          @endphp
          <div class="goal-container">
              <span class="goal-title">{{ __('messages.goal_completion') }}:</span>
              <div class="goal-range-container">
                  <div class="goal-range">
                      <div class="goal-rang-inner" style="width: {{ $progressPercent }}%"></div>
                  </div>
                  <div class="goal-percentage-amount">
                      <div class="goal-percentage">
                          <span>{{ $progressPercent }}%</span>
                      </div>
                      <span class="goal-amount">{{ number_format($request->current_amount ?? 0) }} ش</span>
                  </div>
              </div>
              <a href="{{ route('donation.form', $request) }}" class="goal-btn" style="text-decoration: none; color: white; display: inline-block;">{{ __('messages.donate_now') }}</a>
          </div>
        </div>
      </div>
      @empty
      <div class="no-requests">
        <p>{{ __('messages.no_requests_found') }}</p>
      </div>
      @endforelse

      <!-- Pagination -->
      <div class="pagination-container" style="display:flex; justify-content:center; margin-top: 1rem;">
        {{ $donationRequests->onEachSide(1)->links() }}
      </div>

      </div><!-- end posts-container -->
    </div><!-- end main-container -->

    @push('scripts')
        <!-- AOS Animation JavaScript -->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
          AOS.init();

          // Toggle filters panel
          function toggleFilters() {
            const panel = document.getElementById('filtersPanel');
            panel.classList.toggle('show');
          }
        </script>
    @endpush
</x-app-layout>
