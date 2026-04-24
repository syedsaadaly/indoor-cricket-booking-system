<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending'   => Booking::pending()->count(),
            'confirmed' => Booking::confirmed()->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
            'total'     => Booking::count(),
            'revenue'   => Booking::confirmed()->sum('amount'),
        ];

        $recentBookings = Booking::latest()->take(10)->get();
        $todayBookings  = Booking::where('booking_date', today())->whereIn('status', ['pending', 'confirmed'])->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'todayBookings'));
    }

    public function login()
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function loginPost(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($credentials) && auth()->user()->isAdmin()) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        auth()->logout();
        return back()->withErrors(['email' => 'Invalid credentials or insufficient permissions.'])->withInput();
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
