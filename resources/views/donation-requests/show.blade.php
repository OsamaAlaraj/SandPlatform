@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
    $mediaItems = $donationRequest->getMedia('images');
    $progress = $donationRequest->target_amount > 0
        ? min(100, round(($donationRequest->current_amount ?? 0) * 100 / $donationRequest->target_amount, 2))
        : 0;
@endphp

<x-app-layout>
    @section('title', $donationRequest->title)

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                            <h3 class="m-0">{{ $donationRequest->title }}</h3>
                            <span class="badge bg-success">{{ __('messages.' . $donationRequest->category->value) }}</span>
                        </div>

                        @if($mediaItems->count())
                            <div id="drGallery" class="carousel slide mb-3" data-bs-ride="carousel">
                                <div class="carousel-inner" style="border-radius:12px; overflow:hidden; max-height:420px;">
                                    @foreach ($mediaItems as $idx => $media)
                                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                            <img src="{{ $media->getUrl() }}" class="d-block w-100" alt="image">
                                        </div>
                                    @endforeach
                                </div>
                                @if($mediaItems->count() > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#drGallery" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#drGallery" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                                @endif
                            </div>
                        @endif

                        <p class="text-muted">{{ $donationRequest->description }}</p>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small text-muted mb-1">
                                <span>{{ __('messages.goal_completion') }}: {{ $progress }}%</span>
                                <span>{{ number_format($donationRequest->current_amount ?? 0, 2) }} / {{ number_format($donationRequest->target_amount, 2) }}</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('donation.form', $donationRequest) }}" class="btn donate-btn-green">
                                <img src="{{ asset('images/Layer_1.png') }}" alt=""> {{ __('messages.donate_now') }}
                            </a>
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">{{ __('messages.back') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


