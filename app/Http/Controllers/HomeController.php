<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Setting::all_settings();
        return view('home', compact('settings'));
    }

    public function contact()
    {
        $settings = Setting::all_settings();
        return view('contact', compact('settings'));
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'nullable|string|max:20',
            'message' => 'required|string|max:2000',
        ]);

        // Log the contact message (email sending can be configured later)
        \Log::info('Contact form submission', $request->only('name', 'email', 'phone', 'message'));

        return back()->with('success', 'Thank you! We will get back to you soon.');
    }
}
