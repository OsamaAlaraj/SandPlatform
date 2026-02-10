<x-app-layout>
    @section('title', __('messages.all_posts'))

    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="m-0">{{ __('messages.all_posts') }}</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.donation-requests.index') }}" class="btn btn-outline-primary btn-sm">{{ __('messages.pending_requests') }}</a>
                <a href="{{ route('admin.donation-requests.all') }}" class="btn btn-primary btn-sm">{{ __('messages.all_posts') }}</a>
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
                                <th>{{ __('messages.title') }}</th>
                                <th>{{ __('messages.category') }}</th>
                                <th>{{ __('messages.status') }}</th>
                                <th>{{ __('messages.target_amount') }}</th>
                                <th>{{ __('messages.my_profile') }}</th>
                                <th>{{ __('messages.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allRequests as $request)
                                <tr>
                                    <td>{{ $request->id }}</td>
                                    <td>{{ Str::limit($request->title, 40) }}</td>
                                    <td>{{ __('messages.' . $request->category->value) }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($request->status === 'pending') bg-warning
                                            @elseif($request->status === 'active') bg-success
                                            @elseif($request->status === 'completed') bg-info
                                            @else bg-danger
                                            @endif">
                                            {{ __('messages.' . $request->status) }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($request->target_amount, 2) }}</td>
                                    <td>{{ $request->user->name }}</td>
                                    <td class="d-flex gap-1">
                                        <a href="{{ route('admin.donation-requests.edit', $request) }}" class="btn btn-sm btn-outline-primary">{{ __('messages.edit') }}</a>
                                        <form method="POST" action="{{ route('admin.donation-requests.destroy', $request) }}" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">{{ __('messages.no_requests_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex justify-content-center">{{ $allRequests->links() }}</div>
    </div>
</x-app-layout>
