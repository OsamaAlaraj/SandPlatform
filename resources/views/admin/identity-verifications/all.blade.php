<x-app-layout>
    @section('title', __('messages.all_identity_verifications'))

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="m-0">{{ __('messages.all_identity_verifications') }}</h4>
                <small class="text-muted">
                    {{ __('messages.showing') }} {{ $allVerifications->firstItem() ?? 0 }}
                    {{ __('messages.to') }} {{ $allVerifications->lastItem() ?? 0 }}
                    {{ __('messages.of') }} {{ $allVerifications->total() }}
                    {{ __('messages.results') }}
                </small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.identity-verifications.index') }}" class="btn btn-outline-primary btn-sm">{{ __('messages.pending_verifications') }}</a>
                <a href="{{ route('admin.identity-verifications.all') }}" class="btn btn-primary btn-sm">{{ __('messages.all_verifications') }}</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('messages.user_name') }}</th>
                                <th>{{ __('messages.email') }}</th>
                                <th>{{ __('messages.status') }}</th>
                                <th>{{ __('messages.submitted_at') }}</th>
                                <th>{{ __('messages.reviewed_by') }}</th>
                                <th>{{ __('messages.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allVerifications as $verification)
                                <tr>
                                    <td>{{ $verification->id }}</td>
                                    <td>{{ $verification->user->name }}</td>
                                    <td>{{ $verification->user->email }}</td>
                                    <td>
                                        <span class="badge
                                            @if($verification->status === 'pending') bg-warning
                                            @elseif($verification->status === 'approved') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ __('messages.' . $verification->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $verification->created_at->format('Y-m-d H:i') }}</td>
                                    <td>
                                        @if($verification->reviewer)
                                            {{ $verification->reviewer->name }}
                                            <br>
                                            <small class="text-muted">{{ $verification->reviewed_at->format('Y-m-d H:i') }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#viewModal{{ $verification->id }}">
                                                {{ __('messages.view') }}
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#updateStatusModal{{ $verification->id }}">
                                                {{ __('messages.update_status') }}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">{{ __('messages.no_verifications_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($allVerifications->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                <nav aria-label="Page navigation">
                    {{ $allVerifications->links('pagination::bootstrap-4') }}
                </nav>
            </div>
        @endif
    </div>

    <!-- Modals -->
    @foreach($allVerifications as $verification)
        <!-- View Modal -->
        <div class="modal fade" id="viewModal{{ $verification->id }}" tabindex="-1" aria-labelledby="viewModalLabel{{ $verification->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewModalLabel{{ $verification->id }}">{{ __('messages.view_verification') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>{{ __('messages.user_name') }}:</strong> {{ $verification->user->name }}
                            </div>
                            <div class="col-md-6">
                                <strong>{{ __('messages.email') }}:</strong> {{ $verification->user->email }}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>{{ __('messages.submitted_at') }}:</strong> {{ $verification->created_at->format('Y-m-d H:i') }}
                            </div>
                            <div class="col-md-6">
                                <strong>{{ __('messages.status') }}:</strong>
                                <span class="badge
                                    @if($verification->status === 'pending') bg-warning
                                    @elseif($verification->status === 'approved') bg-success
                                    @else bg-danger
                                    @endif">
                                    {{ __('messages.' . $verification->status) }}
                                </span>
                            </div>
                        </div>
                        @if($verification->reviewer)
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>{{ __('messages.reviewed_by') }}:</strong> {{ $verification->reviewer->name }}
                            </div>
                            <div class="col-md-6">
                                <strong>{{ __('messages.reviewed_at') }}:</strong> {{ $verification->reviewed_at->format('Y-m-d H:i') }}
                            </div>
                        </div>
                        @endif
                        @if($verification->rejection_reason)
                        <div class="row mb-3">
                            <div class="col-12">
                                <strong>{{ __('messages.rejection_reason') }}:</strong>
                                <div class="alert alert-danger mt-2">{{ $verification->rejection_reason }}</div>
                            </div>
                        </div>
                        @endif
                        <hr>
                        <h6>{{ __('messages.id_images') }}:</h6>
                        <div class="row">
                            @forelse($verification->getMedia('id_images') as $index => $media)
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <img src="{{ $media->getUrl() }}" class="card-img-top" alt="ID Image {{ $index + 1 }}" style="height: 200px; object-fit: cover;">
                                        <div class="card-body p-2">
                                            <small class="text-muted">
                                                @if($index == 0)
                                                    {{ __('messages.front_side') }}
                                                @else
                                                    {{ __('messages.back_side') }}
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-warning">{{ __('messages.no_images_found') }}</div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.close') }}</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Status Modal -->
        <div class="modal fade" id="updateStatusModal{{ $verification->id }}" tabindex="-1" aria-labelledby="updateStatusModalLabel{{ $verification->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateStatusModalLabel{{ $verification->id }}">{{ __('messages.update_verification_status') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.identity-verifications.update-status', $verification) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="alert alert-info">
                                <strong>{{ __('messages.user_name') }}:</strong> {{ $verification->user->name }}<br>
                                <strong>{{ __('messages.email') }}:</strong> {{ $verification->user->email }}
                            </div>
                            <div class="mb-3">
                                <label for="status{{ $verification->id }}" class="form-label">{{ __('messages.status') }}</label>
                                <select name="status" id="status{{ $verification->id }}" class="form-select" required>
                                    <option value="pending" {{ $verification->status === 'pending' ? 'selected' : '' }}>{{ __('messages.pending') }}</option>
                                    <option value="approved" {{ $verification->status === 'approved' ? 'selected' : '' }}>{{ __('messages.approved') }}</option>
                                    <option value="rejected" {{ $verification->status === 'rejected' ? 'selected' : '' }}>{{ __('messages.rejected') }}</option>
                                </select>
                            </div>
                            <div class="mb-3" id="rejectionReasonDiv{{ $verification->id }}" style="display: none;">
                                <label for="rejection_reason{{ $verification->id }}" class="form-label">{{ __('messages.rejection_reason') }}</label>
                                <textarea name="rejection_reason" id="rejection_reason{{ $verification->id }}" class="form-control" rows="3" placeholder="{{ __('messages.enter_rejection_reason') }}">{{ $verification->rejection_reason }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                            <button type="submit" class="btn btn-primary">{{ __('messages.update') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        // Show/hide rejection reason based on status selection
        document.addEventListener('DOMContentLoaded', function() {
            @foreach($allVerifications as $verification)
                const statusSelect{{ $verification->id }} = document.getElementById('status{{ $verification->id }}');
                const rejectionReasonDiv{{ $verification->id }} = document.getElementById('rejectionReasonDiv{{ $verification->id }}');

                function toggleRejectionReason{{ $verification->id }}() {
                    if (statusSelect{{ $verification->id }}.value === 'rejected') {
                        rejectionReasonDiv{{ $verification->id }}.style.display = 'block';
                        document.getElementById('rejection_reason{{ $verification->id }}').required = true;
                    } else {
                        rejectionReasonDiv{{ $verification->id }}.style.display = 'none';
                        document.getElementById('rejection_reason{{ $verification->id }}').required = false;
                    }
                }

                statusSelect{{ $verification->id }}.addEventListener('change', toggleRejectionReason{{ $verification->id }});
                toggleRejectionReason{{ $verification->id }}(); // Initial call
            @endforeach
        });
    </script>
</x-app-layout>
