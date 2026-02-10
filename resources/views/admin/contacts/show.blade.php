<x-app-layout>
    @section('title', __('messages.contact_us'))
    <div class="container py-4">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-link">{{ __('messages.back') }}</a>
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">{{ $contactMessage->name }} <small class="text-muted">&lt;{{ $contactMessage->email }}&gt;</small></h5>
                <p class="card-text">{!! nl2br(e($contactMessage->message)) !!}</p>
                <hr>
                @if($contactMessage->reply)
                    <div class="alert alert-success">
                        <strong>{{ __('messages.reply') ?? 'Reply' }}:</strong><br>
                        {!! nl2br(e($contactMessage->reply)) !!}
                        @if($contactMessage->repliedBy)
                            <br><small class="text-muted mt-2 d-block">{{ __('messages.replied_by') ?? 'Replied by' }}: {{ $contactMessage->repliedBy->name }} - {{ $contactMessage->replied_at->format('Y-m-d H:i') }}</small>
                        @endif
                    </div>
                    <hr>
                @endif
                <form method="POST" action="{{ route('admin.contacts.reply', $contactMessage) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.reply') ?? 'Reply' }}</label>
                        <textarea class="form-control" name="reply" rows="5" required>{{ old('reply', $contactMessage->reply ?? '') }}</textarea>
                    </div>
                    <button class="btn btn-success" type="submit">{{ $contactMessage->reply ? __('messages.update') : __('messages.send') }}</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>


