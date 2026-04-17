<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|max:150',
        ]);

        $already = NewsletterSubscriber::where('email', $request->email)->exists();

        if ($already) {
            return back()->with('newsletter_error', 'This email address is already subscribed.');
        }

        NewsletterSubscriber::create([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('newsletter_success', 'Thank you for subscribing! You will receive our latest updates.');
    }
}
