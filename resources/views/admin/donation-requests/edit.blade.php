@php use App\DonationCategory; @endphp

<x-app-layout>
    @section('title', __('messages.edit_post'))

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between">
                        <h5 class="m-0">{{ __('messages.edit_post') }}</h5>
                        <a href="{{ route('admin.donation-requests.all') }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.back') }}</a>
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

                        <form method="POST" action="{{ route('admin.donation-requests.update', $donationRequest) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.title') }}</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $donationRequest->title) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.description') }}</label>
                                <textarea name="description" rows="5" class="form-control" required>{{ old('description', $donationRequest->description) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.category') }}</label>
                                <select name="category" class="form-select" required>
                                    @foreach (DonationCategory::toArray() as $cat)
                                        <option value="{{ $cat }}" {{ old('category', $donationRequest->category->value) === $cat ? 'selected' : '' }}>{{ __("messages.$cat") }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.target_amount') }}</label>
                                <input type="number" step="0.01" min="1" name="target_amount" class="form-control" value="{{ old('target_amount', $donationRequest->target_amount) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.status') }}</label>
                                <select name="status" class="form-select" required>
                                    <option value="pending" {{ old('status', $donationRequest->status) === 'pending' ? 'selected' : '' }}>{{ __('messages.pending') }}</option>
                                    <option value="active" {{ old('status', $donationRequest->status) === 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                                    <option value="completed" {{ old('status', $donationRequest->status) === 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                                    <option value="expired" {{ old('status', $donationRequest->status) === 'expired' ? 'selected' : '' }}>{{ __('messages.expired') }}</option>
                                </select>
                            </div>

                            <!-- Current Images Section -->
                            <div class="mb-4">
                                <label class="form-label">{{ __('messages.current_images') }}</label>
                                @if($donationRequest->getMedia('images')->count() > 0)
                                    <div class="row g-2">
                                        @foreach($donationRequest->getMedia('images') as $media)
                                            <div class="col-md-3 col-sm-4 col-6">
                                                <div class="position-relative">
                                                    <img src="{{ $media->getUrl() }}" class="img-fluid rounded border" style="height: 120px; width: 100%; object-fit: cover;" alt="Image">
                                                    <div class="position-absolute top-0 end-0 p-1">
                                                        <input type="checkbox" name="delete_images[]" value="{{ $media->id }}" class="form-check-input bg-danger border-danger" style="transform: scale(1.2);">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <small class="text-muted">{{ __('messages.check_to_delete') }}</small>
                                @else
                                    <p class="text-muted">{{ __('messages.no_images') }}</p>
                                @endif
                            </div>

                            <!-- Add New Images Section -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.add_new_images') }}</label>
                                <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                                <small class="text-muted">{{ __('messages.max_file_size') }}</small>
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('admin.donation-requests.all') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                                <button type="submit" class="btn btn-success">{{ __('messages.save') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
