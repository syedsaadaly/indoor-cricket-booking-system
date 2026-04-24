@extends('layouts.app')
@section('title', 'My Bookings – Indoor Arena')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">My Bookings</h1>

    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
        <p class="text-gray-500 text-sm mb-4">Enter your email address or phone number to find your bookings.</p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('booking.search') }}" method="POST" class="flex gap-3">
            @csrf
            <input type="text" name="search" value="{{ old('search', $search ?? '') }}" required
                placeholder="Email or phone number"
                class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition whitespace-nowrap">
                Search
            </button>
        </form>
    </div>

    @if (isset($bookings))
        @if ($bookings->isEmpty())
            <div class="text-center text-gray-500 py-8">No bookings found for "{{ $search }}".</div>
        @else
            <div class="space-y-4">
                @foreach ($bookings as $booking)
                    <div class="bg-white rounded-xl shadow p-5 border-l-4
                        {{ $booking->isConfirmed() ? 'border-green-500' : ($booking->isCancelled() ? 'border-red-400' : 'border-yellow-400') }}">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-semibold text-gray-800">#{{ $booking->id }} – {{ $booking->booking_date->format('D, d M Y') }}</p>
                                <p class="text-sm text-gray-500 mt-0.5">
                                    {{ \Carbon\Carbon::parse($booking->start_time)->format('g:i A') }}
                                    – {{ \Carbon\Carbon::parse($booking->end_time)->format('g:i A') }}
                                    &bull; {{ $booking->duration_hours }}hr
                                </p>
                            </div>
                            <div class="text-right">
                                @if ($booking->isConfirmed())
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Confirmed</span>
                                @elseif ($booking->isCancelled())
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-600">Cancelled</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Pending</span>
                                @endif
                                <p class="text-sm font-bold text-gray-700 mt-1">Rs. {{ number_format($booking->amount, 0) }}</p>
                            </div>
                        </div>
                        @if ($booking->notes)
                            <p class="text-xs text-gray-400 mt-2 italic">Note: {{ $booking->notes }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    @endif
</div>
@endsection
