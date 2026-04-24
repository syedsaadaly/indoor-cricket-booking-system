<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $settings = Setting::all_settings();
        return view('booking', compact('settings'));
    }

    public function availability(Request $request)
    {
        $request->validate(['date' => 'required|date|after_or_equal:today']);

        $bookings = Booking::where('booking_date', $request->date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->get(['start_time', 'end_time', 'status'])
            ->map(fn($b) => [
                'start'  => substr($b->start_time, 0, 5),
                'end'    => substr($b->end_time, 0, 5),
                'status' => $b->status,
            ]);

        return response()->json(['bookings' => $bookings]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|max:150',
            'phone'        => 'required|string|max:20',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time'   => 'required|date_format:H:i',
            'end_time'     => 'required|date_format:H:i',
            'notes'        => 'nullable|string|max:500',
        ]);

        $start = Carbon::createFromFormat('H:i', $validated['start_time']);
        $end   = Carbon::createFromFormat('H:i', $validated['end_time']);

        if ($end->lte($start)) {
            return back()->withErrors(['end_time' => 'End time must be after start time.'])->withInput();
        }

        $hours = $start->diffInHours($end);

        if ($hours < 2) {
            return back()->withErrors(['end_time' => 'Minimum booking duration is 2 hours.'])->withInput();
        }

        if ($hours % 2 !== 0) {
            return back()->withErrors(['end_time' => 'Booking must be in 2-hour increments.'])->withInput();
        }

        $startFull = $validated['start_time'] . ':00';
        $endFull   = $validated['end_time'] . ':00';

        if (Booking::isSlotTaken($validated['booking_date'], $startFull, $endFull)) {
            return back()->withErrors(['start_time' => 'This slot is no longer available. Please choose another time.'])->withInput();
        }

        $pricePerSlot = (int) Setting::get('slot_price', 6000);
        $slots        = $hours / 2;

        $booking = Booking::create([
            'name'          => $validated['name'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'],
            'booking_date'  => $validated['booking_date'],
            'start_time'    => $startFull,
            'end_time'      => $endFull,
            'duration_hours'=> $hours,
            'amount'        => $pricePerSlot * $slots,
            'status'        => 'pending',
            'notes'         => $validated['notes'] ?? null,
        ]);

        return redirect()->route('booking.confirmation', $booking->id);
    }

    public function confirmation(Booking $booking)
    {
        $settings = Setting::all_settings();
        return view('booking-confirmation', compact('booking', 'settings'));
    }

    public function calendarData(Request $request)
    {
        $request->validate(['month' => 'required|date_format:Y-m']);
        $month = $request->month;

        $bookings = Booking::where('booking_date', 'like', "$month-%")
            ->whereIn('status', ['pending', 'confirmed'])
            ->get(['booking_date', 'start_time', 'end_time', 'status']);

        $data = [];
        foreach ($bookings as $b) {
            $dateKey = $b->booking_date->format('Y-m-d');
            $data[$dateKey][] = [
                'start'  => substr($b->start_time, 0, 5),
                'end'    => substr($b->end_time, 0, 5),
                'status' => $b->status,
            ];
        }

        return response()->json(['slots' => $data]);
    }

    public function myBookings()
    {
        $settings = Setting::all_settings();
        return view('my-bookings', compact('settings'));
    }

    public function searchBookings(Request $request)
    {
        $request->validate(['search' => 'required|string|max:100']);
        $search = $request->search;
        $settings = Setting::all_settings();
        $bookings = Booking::where('email', $search)
            ->orWhere('phone', $search)
            ->orderByDesc('booking_date')
            ->get();

        return view('my-bookings', compact('bookings', 'search', 'settings'));
    }
}
