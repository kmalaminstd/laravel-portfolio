<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $attributes['is_read'] = false;

        Contact::create($attributes);

        return back()->with('success', 'Message sent successfully.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return back()->with('success', 'Message deleted.');
    }

    public function markRead(Contact $contact)
    {
        $contact->update(['is_read' => true]);

        return back()->with('success', 'Marked as read.');
    }

    public function markUnread(Contact $contact)
    {
        $contact->update(['is_read' => false]);

        return back()->with('success', 'Marked as unread.');
    }

    public function markAllRead()
    {
        Contact::where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', 'All messages marked as read.');
    }
}
