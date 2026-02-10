<x-app-layout>
    @section('title', __('messages.identity_verifications'))

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="m-0">{{ __('messages.identity_verifications') }}</h4>
                <small class="text-muted">
                    {{ __('messages.showing') }} {{ $pendingVerifications->firstItem() ?? 0 }}
                    {{ __('messages.to') }} {{ $pendingVerifications->lastItem() ?? 0 }}
                    {{ __('messages.of') }} {{ $pendingVerifications->total() }}
                    {{ __('messages.results') }}
                </small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.identity-verifications.index') }}" class="btn btn-primary btn-sm">{{ __('messages.pending_verifications') }}</a>
                <a href="{{ route('admin.identity-verifications.all') }}" class="btn btn-outline-primary btn-sm">{{ __('messages.all_verifications') }}</a>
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
                                <th>{{ __('messages.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingVerifications as $verification)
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
                                        @if($verification->status === 'pending')
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal{{ $verification->id }}">
                                                    {{ __('messages.approve') }}
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $verification->id }}">
                                                    {{ __('messages.reject') }}
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#viewModal{{ $verification->id }}">
                                                    {{ __('messages.view') }}
                                                </button>
                                            </div>
                                        @else
                                            <span class="text-muted">{{ __('messages.reviewed') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">{{ __('messages.no_verifications_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($pendingVerifications->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                <nav aria-label="Page navigation">
                    {{ $pendingVerifications->links('pagination::bootstrap-4') }}
                </nav>
            </div>
        @endif
    </div>

    <!-- Modals moved outside the table loop -->
    @foreach($pendingVerifications as $verification)
        <!-- Approve Modal -->
        <div class="modal fade" id="approveModal{{ $verification->id }}" tabindex="-1" aria-labelledby="approveModalLabel{{ $verification->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="approveModalLabel{{ $verification->id }}">{{ __('messages.approve_verification') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('messages.confirm_approve_verification') }}</p>
                        <div class="alert alert-info">
                            <strong>{{ __('messages.user_name') }}:</strong> {{ $verification->user->name }}<br>
                            <strong>{{ __('messages.email') }}:</strong> {{ $verification->user->email }}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                        <form method="POST" action="{{ route('admin.identity-verifications.approve', $verification) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success">{{ __('messages.approve') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Modal -->
        <div class="modal fade" id="rejectModal{{ $verification->id }}" tabindex="-1" aria-labelledby="rejectModalLabel{{ $verification->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rejectModalLabel{{ $verification->id }}">{{ __('messages.reject_verification') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.identity-verifications.reject', $verification) }}">
                        @csrf
                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <strong>{{ __('messages.user_name') }}:</strong> {{ $verification->user->name }}<br>
                                <strong>{{ __('messages.email') }}:</strong> {{ $verification->user->email }}
                            </div>
                            <div class="mb-3">
                                <label for="rejection_reason{{ $verification->id }}" class="form-label">{{ __('messages.rejection_reason') }}</label>
                                <textarea name="rejection_reason" id="rejection_reason{{ $verification->id }}" class="form-control" rows="3" required placeholder="{{ __('messages.enter_rejection_reason') }}"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                            <button type="submit" class="btn btn-danger">{{ __('messages.reject') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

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
    @endforeach
</x-app-layout>
