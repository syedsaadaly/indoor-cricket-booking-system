@extends('layouts.app')
@section('title', 'Booking Confirmed – Indoor Cricket')

@section('content')
<div class="max-w-lg mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl shadow-xl p-10 text-center">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">✅</div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Booking Submitted!</h1>
        <p class="text-gray-500 mb-7">Your request has been received. We'll confirm it shortly via phone/WhatsApp.</p>

        <div class="bg-gray-50 rounded-xl p-5 text-left space-y-3 text-sm mb-7">
            <div class="flex justify-between">
                <span class="text-gray-500">Booking ID</span>
                <span class="font-bold text-gray-800">#{{ $booking->id }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Name</span>
                <span class="font-semibold">{{ $booking->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Date</span>
                <span class="font-semibold">{{ $booking->booking_date->format('D, d M Y') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Time</span>
                <span class="font-semibold">
                    {{ \Carbon\Carbon::parse($booking->start_time)->format('g:i A') }}
                    – {{ \Carbon\Carbon::parse($booking->end_time)->format('g:i A') }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Duration</span>
                <span class="font-semibold">{{ $booking->duration_hours }} Hour(s)</span>
            </div>
            <div class="flex justify-between border-t pt-3 mt-1">
                <span class="text-gray-600 font-medium">Amount (pay at venue)</span>
                <span class="font-bold text-green-700 text-base">PKR {{ number_format($booking->amount, 0) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Status</span>
                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Pending Confirmation</span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('booking.index') }}"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition">
                Book Another Slot
            </a>
            <a href="{{ route('booking.my-bookings') }}"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg text-sm font-semibold transition">
                Check My Bookings
            </a>
        </div>
    </div>
</div>
@endsection
