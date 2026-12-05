<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function index()
    {
        $subscribers = Subscriber::latest()->paginate(15);

        return view('admin.subscribers', [
            'subscribers' => $subscribers,
            'pageTitle' => 'Subscribers',
            'breadcrumbs' => [['label' => 'Subscribers']],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ]);

        Subscriber::create([
            'email' => $request->email,
            'subscribed_at' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Subscribed successfully.']);
        }

        return back()->with('success', 'Thank you for subscribing!');
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('success', 'Subscriber deleted.');
    }
}
