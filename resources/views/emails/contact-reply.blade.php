<p>{{ __('messages.hello') }} {{ $contactMessage->name }},</p>

<p>{{ __('messages.contact_reply_intro') }}</p>

<blockquote style="border-left:4px solid #4CAF50;padding-left:10px;">
    {!! nl2br(e($replyMessage)) !!}
    <br>
</blockquote>

<p>{{ __('messages.thank_you_donation') }}</p>


