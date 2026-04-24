@extends('layouts.app')
@section('title', 'Booking Confirmed – Indoor Arena')

@section('content')
<div class="max-w-lg mx-auto px-4 py-16 text-center">
    <div class="bg-white rounded-2xl shadow-lg p-10">
        <div class="text-6xl mb-4">✅</div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Booking Submitted!</h1>
        <p class="text-gray-500 mb-6">Your booking request has been received. We'll confirm it shortly.</p>

        <div class="bg-gray-50 rounded-xl p-5 text-left space-y-3 text-sm mb-6">
            <div class="flex justify-between">
                <span class="text-gray-500">Booking ID</span>
                <span class="font-semibold">#{{ $booking->id }}</span>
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
            <div class="flex justify-between border-t pt-3">
                <span class="text-gray-500 font-medium">Amount</span>
                <span class="font-bold text-green-700">Rs. {{ number_format($booking->amount, 0) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Status</span>
                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Pending</span>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('home') }}"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                Book Another Slot
            </a>
            <a href="{{ route('booking.my') }}"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm font-medium transition">
                Check My Bookings
            </a>
        </div>
    </div>
</div>
@endsection
