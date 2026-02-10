@php use App\DonationCategory; @endphp

<x-app-layout>
    @section('title', __('messages.edit_post'))

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between">
                        <h5 class="m-0">{{ __('messages.edit_post') }}</h5>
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

                        <form method="POST" action="{{ route('donation-requests.update', $donationRequest) }}" enctype="multipart/form-data">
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
                                    <option value="" disabled>--</option>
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

                            <!-- Current Images -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.current_images') }}</label>
                                <div class="row">
                                    @foreach($donationRequest->getMedia('images') as $media)
                                        <div class="col-md-4 mb-2">
                                            <div class="position-relative">
                                                <img src="{{ $media->getUrl() }}" class="img-thumbnail" style="width: 100%; height: 150px; object-fit: cover;">
                                                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1" onclick="deleteImage({{ $media->id }})">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Add New Images -->
                            <div class="mb-3">
                                <label class="form-label">{{ __('messages.add_new_images') }}</label>
                                <input type="file" name="new_images[]" class="form-control" accept="image/*" multiple>
                                <div class="form-text">{{ __('messages.new_images_hint') }}</div>
                                @error('new_images')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                @error('new_images.*')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('donor.profile') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                                <button type="submit" class="btn btn-success">{{ __('messages.update') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function deleteImage(mediaId) {
                if (confirm('{{ __("messages.confirm_delete_image") }}')) {
                    // Create a form to delete the image
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route("donation-requests.destroy-image", ":id") }}'.replace(':id', mediaId);
                    
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';
                    
                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';
                    
                    form.appendChild(csrfToken);
                    form.appendChild(methodField);
                    document.body.appendChild(form);
                    form.submit();
                }
            }
        </script>
    @endpush
</x-app-layout>
