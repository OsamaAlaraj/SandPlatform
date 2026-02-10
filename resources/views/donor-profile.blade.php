@php use Mcamara\LaravelLocalization\Facades\LaravelLocalization; @endphp

<x-app-layout>
    @section('title', __('messages.profile_donor_title'))

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/globle.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <style>
            .main-content{ max-width: 1100px; margin: 40px auto; }
            .gradient{ height:160px; background:linear-gradient(120deg,#e8f5e9,#fffbe6); border-radius:16px; }
            .profile-section{ display:flex; gap:20px; margin-top:-60px; align-items:center; }
            .avatar{ position:relative; }
            .avatar img{ width:120px; height:120px; border-radius:50%; object-fit:cover; border:4px solid #fff; box-shadow:0 6px 18px rgba(0,0,0,.1); }
            .pencil-edit{ position:absolute; bottom:6px; {{ app()->getLocale()==='ar'?'right':'left' }}:6px; background:#4CAF50; color:#fff; width:28px; height:28px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:12px; box-shadow:0 6px 18px rgba(0,0,0,.15); }
            .profile-details{ flex:1; }
            .profile-details h4{ font-weight:800; margin-bottom:10px; }
            .profile-details-card{ background:#fff; border-radius:12px; box-shadow:0 8px 22px rgba(0,0,0,.08); padding:16px; }

            /* Donations table */
            .donations-statistics{ margin-top:28px; }
            .statistics-header h4{ font-weight:800; margin-bottom:16px; }
            .donations-header, .donation-card{ display:grid; grid-template-columns: 1.2fr 2fr 1fr 1.2fr; gap:12px; align-items:center; }
            .donations-header{ font-weight:700; color:#555; padding:10px 12px; border-bottom:1px solid #eee; background:#fff; border-radius:12px 12px 0 0; }
            .donations-list{ background:#fff; border-radius:0 0 12px 12px; box-shadow:0 8px 22px rgba(0,0,0,.06); overflow:hidden; }
            .donation-card{ padding:12px; border-bottom:1px solid #f1f1f1; }
            .donation-card:nth-child(odd){ background:#fafafa; }
            .small-muted{ color:#888; font-size:13px; }

            /* Mobile responsive */
            @media (max-width: 768px) {
                .main-content{ margin: 20px auto; padding: 0 15px; }
                .profile-section{ flex-direction: column; text-align: center; gap: 15px; }
                .profile-details{ width: 100%; }
                .profile-details-card .row{ margin-bottom: 10px; }
                .profile-details-card .col-4, .profile-details-card .col-8{ 
                    flex: 0 0 100%; 
                    max-width: 100%; 
                    text-align: center; 
                }
                .profile-details-card .col-4{ font-weight: bold; margin-bottom: 5px; }
                .donations-statistics .d-flex{ flex-direction: column; gap: 15px; text-align: center; }
                .donations-statistics .btn{ width: 100%; }
                .row.g-3 .col-12{ margin-bottom: 15px; }
                .card-body .d-flex{ flex-direction: column; gap: 10px; }
                .card-body .btn{ width: 100%; }
            }
        </style>
    @endpush

    <div class="main-content">
        <div class="gradient"></div>

        <div class="profile-section">
            <div class="avatar">
                <img src="{{ $user->profile_photo_url ?? asset('images/user-img.jpg') }}" alt="avatar" />
                <span class="pencil-edit"><i class="fa-solid fa-pencil"></i></span>
            </div>
            <div class="profile-details flex-grow-1">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="m-0">{{ __('messages.profile_donor_title') }}</h4>
                    <a href="{{ route('profile.show') }}" class="btn donate-btn-green">{{ __('messages.edit_profile') }}</a>
                </div>
                <div class="profile-details-card">
                    <div class="row mb-2">
                        <label class="col-4">{{ __('messages.full_name') }}:</label>
                        <div class="col-8">{{ $user->name }}</div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-4">{{ __('messages.email') }}:</label>
                        <div class="col-8">{{ $user->email }}</div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-4">{{ __('messages.phone') }}:</label>
                        <div class="col-8">{{ $user->phone ?? '-' }}</div>
                    </div>
                    <div class="row mb-2">
                        <label class="col-4">{{ __('messages.birth_date') }}:</label>
                        <div class="col-8">{{ optional($user->birth_date)->format('d/m/Y') ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="donations-statistics">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">{{ __('messages.my_posts') }}</h4>
                    <div class="small-muted">{{ __('messages.total_posts_count') }}: {{ $requests->total() }}</div>
                </div>
                <a href="{{ route('donation-requests.create') }}" class="btn donate-btn-orange">
                    <i class="bi bi-plus-lg"></i> {{ __('messages.add_post') }}
                </a>
            </div>

            <div class="row g-3 mt-2">
                @forelse ($requests as $request)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100">
                            @php $media = $request->getMedia('images')->first(); @endphp
                            @if($media)
                                <img src="{{ $media->getUrl() }}" class="card-img-top" alt="post image">
                            @else
                                <img src="{{ asset('images/placeholder.jpg') }}" class="card-img-top" alt="post image">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-success align-self-start">{{ strtoupper($request->category->value) }}</span>
                                <h5 class="card-title mt-2">{{ Str::limit($request->title, 60) }}</h5>
                                <p class="card-text small text-muted">{{ Str::limit($request->description, 120) }}</p>
                                <div class="mt-auto d-flex justify-content-between">
                                    <a href="{{ route('donation-requests.show', $request) }}" class="btn btn-outline-secondary btn-sm">{{ __('messages.view') }}</a>
                                    <a href="{{ route('donation-requests.edit', $request) }}" class="btn btn-secondary btn-sm">{{ __('messages.edit') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">{{ __('messages.no_posts_yet') }}</div>
                @endforelse
            </div>

            <div class="mt-3 d-flex justify-content-center">{{ $requests->links() }}</div>
        </div>
    </div>
</x-app-layout>


