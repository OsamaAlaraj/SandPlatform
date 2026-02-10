<x-app-layout>
    @section('title', __('messages.contact_us'))
    <div class="container py-4">
        <h4 class="mb-3">{{ __('messages.contact_us') }}</h4>
        <div class="table-responsive bg-white p-3 rounded shadow-sm">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('messages.name') }}</th>
                        <th>{{ __('messages.email') }}</th>
                        <th>Status</th>
                        <th>{{ __('messages.submitted_at') ?? 'Submitted At' }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $msg)
                    <tr>
                        <td>{{ $msg->id }}</td>
                        <td>{{ $msg->name }}</td>
                        <td>{{ $msg->email }}</td>
                        <td><span class="badge {{ $msg->status === 'replied' ? 'bg-success' : 'bg-secondary' }}">{{ $msg->status }}</span></td>
                        <td>{{ $msg->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="{{ route('admin.contacts.show', $msg) }}">{{ __('messages.view') }}</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div>
                {{ $messages->links() }}
            </div>
        </div>
    </div>
</x-app-layout>


