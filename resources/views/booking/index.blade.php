@extends('layouts.app')
@section('title', 'Book a Slot – ' . ($settings['site_name'] ?? 'Indoor Cricket'))

@section('content')

<section class="bg-green-800 text-white py-10 px-4">
    <div class="max-w-2xl mx-auto text-center">
        <h1 class="text-3xl font-extrabold mb-1">Book Your Slot</h1>
        <p class="text-green-200">{{ $slotDuration }}-hour session · PKR {{ number_format($slotPrice) }}</p>
    </div>
</section>

<section class="max-w-2xl mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl shadow-xl p-8">

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="03xx-xxxxxxx"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Booking Date *</label>
                    <input type="date" name="booking_date" value="{{ old('booking_date') }}" required
                        min="{{ date('Y-m-d') }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Time *</label>
                    <select name="start_time" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                        <option value="">-- Select Start Time --</option>
                        @php
                            $open  = strtotime($openTime);
                            $close = strtotime($closeTime) - ($slotDuration * 3600);
                            for ($t = $open; $t <= $close; $t += 3600) {
                                $val  = date('H:i', $t);
                                $end  = date('g:i A', $t + $slotDuration * 3600);
                                $disp = date('g:i A', $t) . ' – ' . $end;
                                $sel  = old('start_time') == $val ? ' selected' : '';
                                echo "<option value=\"{$val}\"{$sel}>{$disp}</option>";
                            }
                        @endphp
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Each slot is {{ $slotDuration }} hour(s). Times shown as: Start – End.</p>
                </div>
            </div>

            <div class="mt-5 bg-green-50 border border-green-200 rounded-xl px-5 py-4 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-700">Total Amount</p>
                    <p class="text-xs text-gray-400">{{ $slotDuration }}-hour slot · Pay at venue</p>
                </div>
                <p class="text-2xl font-bold text-green-700">PKR {{ number_format($slotPrice) }}</p>
            </div>

            <div class="mt-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes (optional)</label>
                <textarea name="notes" rows="2" placeholder="Number of players, equipment needs, etc."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">{{ old('notes') }}</textarea>
            </div>

            <button type="submit"
                class="mt-6 w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl transition text-base shadow-lg">
                🏏 Confirm Booking Request
            </button>
        </form>
    </div>

    <p class="text-center text-sm text-gray-400 mt-4">
        Already booked?
        <a href="{{ route('booking.my-bookings') }}" class="text-green-600 hover:underline">Check your booking status</a>
    </p>
</section>

@endsection
