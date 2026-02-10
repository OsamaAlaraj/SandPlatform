@php use App\DonationCategory; @endphp

<x-app-layout>
    @section('title', __('messages.add_post'))

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between">
                        <h5 class="m-0">{{ __('messages.add_post') }}</h5>
                        <a href="{{ route('donor.profile') }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.back') }}</a>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('donation-requests.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.title') }}</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.description') }}</label>
                                <textarea name="description" rows="5" class="form-control" required>{{ old('description') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.category') }}</label>
                                <select name="category" class="form-select" required>
                                    <option value="" disabled selected>--</option>
                                    @foreach (DonationCategory::toArray() as $cat)
                                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ __("messages.$cat") }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.target_amount') }}</label>
                                <input type="number" step="0.01" min="1" name="target_amount" class="form-control" value="{{ old('target_amount') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.images') }} <span class="text-danger">*</span></label>
                                <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
                                <div class="form-text">{{ __('messages.images_required_hint') }}</div>
                                @error('images')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                @error('images.*')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('donor.profile') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                                <button type="submit" class="btn btn-success">{{ __('messages.save') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Reserved for any client-side helpers later
        </script>
    @endpush
</x-app-layout>


