<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Mail\ContactReplyMail;

class ContactMessageAdminController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(20);
        return view('admin.contacts.index', compact('messages'));
    }

    public function show(ContactMessage $contactMessage)
    {
        return view('admin.contacts.show', compact('contactMessage'));
    }

    public function reply(Request $request, ContactMessage $contactMessage)
    {
        $validated = $request->validate([
            'reply' => ['required','string','max:5000'],
        ]);

        Mail::to($contactMessage->email)->send(new ContactReplyMail($contactMessage, $validated['reply']));

        $contactMessage->reply = $validated['reply'];
        $contactMessage->status = 'replied';
        $contactMessage->replied_at = now();
        $contactMessage->replied_by = Auth::id();
        $contactMessage->save();

        return back()->with('status', __('messages.request_updated_successfully'));
    }
}


