<x-app-layout>
    @section('title', __('messages.admin_dashboard'))

    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">{{ __('messages.admin_dashboard') }}</h2>
            <div class="text-muted">{{ __('messages.welcome_back') }}, {{ auth()->user()->name }}</div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <!-- Total Posts -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                                    <i class="bi bi-file-text text-primary fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">{{ __('messages.total_posts') }}</div>
                                <div class="h4 mb-0">{{ number_format($stats['total_posts']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Posts -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                                    <i class="bi bi-clock text-warning fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">{{ __('messages.pending_posts') }}</div>
                                <div class="h4 mb-0">{{ number_format($stats['pending_posts']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Posts -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                                    <i class="bi bi-check-circle text-success fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">{{ __('messages.active_posts') }}</div>
                                <div class="h4 mb-0">{{ number_format($stats['active_posts']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completed Posts -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 rounded-3 p-3">
                                    <i class="bi bi-trophy text-info fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">{{ __('messages.completed_posts') }}</div>
                                <div class="h4 mb-0">{{ number_format($stats['completed_posts']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Second Row Statistics -->
        <div class="row g-4 mb-4">
            <!-- Total Users -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-secondary bg-opacity-10 rounded-3 p-3">
                                    <i class="bi bi-people text-secondary fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">{{ __('messages.total_users') }}</div>
                                <div class="h4 mb-0">{{ number_format($stats['total_users']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Verified Users -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                                    <i class="bi bi-shield-check text-success fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">{{ __('messages.verified_users') }}</div>
                                <div class="h4 mb-0">{{ number_format($stats['verified_users']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Verifications -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                                    <i class="bi bi-person-check text-warning fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">{{ __('messages.pending_verifications') }}</div>
                                <div class="h4 mb-0">{{ number_format($stats['pending_verifications']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Donations -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                                    <i class="bi bi-currency-exchange text-success fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">{{ __('messages.total_donations') }}</div>
                                <div class="h4 mb-0">{{ number_format($stats['total_donations']) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Contact Messages -->
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 rounded-3 p-3">
                                    <i class="bi bi-envelope text-info fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">{{ __('messages.contact_messages') }}</div>
                                <div class="h4 mb-0">{{ number_format($stats['total_contact_messages']) }}</div>
                                @if(($stats['new_contact_messages'] ?? 0) > 0)
                                  <div class="small text-info mt-1">{{ __('messages.new_messages') }}: {{ $stats['new_contact_messages'] }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">{{ __('messages.quick_actions') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="{{ route('admin.donation-requests.index') }}" class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-clock"></i>
                                    {{ __('messages.pending_requests') }}
                                    @if($stats['pending_posts'] > 0)
                                        <span class="badge bg-primary">{{ $stats['pending_posts'] }}</span>
                                    @endif
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.donation-requests.all') }}" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-list-ul"></i>
                                    {{ __('messages.all_posts') }}
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.identity-verifications.index') }}" class="btn btn-outline-warning w-100 d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-shield-check"></i>
                                    {{ __('messages.identity_verifications') }}
                                    @if($stats['pending_verifications'] > 0)
                                        <span class="badge bg-warning">{{ $stats['pending_verifications'] }}</span>
                                    @endif
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('donate') }}" class="btn btn-outline-success w-100 d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-eye"></i>
                                    {{ __('messages.view_site') }}
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-info w-100 d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-envelope"></i>
                                    {{ __('messages.contact_messages') }}
                                    @if(($stats['new_contact_messages'] ?? 0) > 0)
                                        <span class="badge bg-info">{{ $stats['new_contact_messages'] }}</span>
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row g-4">
            <!-- Recent Posts -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ __('messages.recent_posts') }}</h5>
                        <a href="{{ route('admin.donation-requests.all') }}" class="btn btn-sm btn-outline-primary">{{ __('messages.view_all') }}</a>
                    </div>
                    <div class="card-body">
                        @forelse($recentPosts as $post)
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div class="flex-shrink-0">
                                    <div class="bg-light rounded-circle p-2">
                                        <i class="bi bi-file-text text-muted"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="fw-semibold">{{ Str::limit($post->title, 40) }}</div>
                                    <div class="text-muted small">{{ $post->user->name }} • {{ $post->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <span class="badge
                                        @if($post->status === 'pending') bg-warning
                                        @elseif($post->status === 'active') bg-success
                                        @elseif($post->status === 'completed') bg-info
                                        @else bg-danger
                                        @endif">
                                        {{ __('messages.' . $post->status) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">{{ __('messages.no_recent_posts') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Verifications -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ __('messages.recent_verifications') }}</h5>
                        <a href="{{ route('admin.identity-verifications.index') }}" class="btn btn-sm btn-outline-primary">{{ __('messages.view_all') }}</a>
                    </div>
                    <div class="card-body">
                        @forelse($recentVerifications as $verification)
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div class="flex-shrink-0">
                                    <div class="bg-light rounded-circle p-2">
                                        <i class="bi bi-person-check text-muted"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="fw-semibold">{{ $verification->user->name }}</div>
                                    <div class="text-muted small">{{ $verification->user->email }} • {{ $verification->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="flex-shrink-0">
                                    <span class="badge
                                        @if($verification->status === 'pending') bg-warning
                                        @elseif($verification->status === 'approved') bg-success
                                        @else bg-danger
                                        @endif">
                                        {{ __('messages.' . $verification->status) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">{{ __('messages.no_recent_verifications') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
