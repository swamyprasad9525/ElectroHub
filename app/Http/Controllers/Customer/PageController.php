<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('customer.pages.about');
    }

    public function contact()
    {
        return view('customer.pages.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:191',
            'email'   => 'required|email',
            'subject' => 'required|string|max:191',
            'message' => 'required|string|min:10|max:2000',
        ]);

        // In production, send email to admin
        // Mail::to(Setting::get('site_email', 'admin@coolzone.com'))->send(...)

        return redirect()->back()->with('success', 'Thank you! Your message has been sent. We\'ll reply within 24 hours.');
    }

    public function privacy()
    {
        return view('customer.pages.privacy');
    }
}
