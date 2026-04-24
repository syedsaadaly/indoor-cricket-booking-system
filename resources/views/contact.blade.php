@extends('layouts.app')
@section('title', 'Contact Us – ' . ($settings['site_name'] ?? 'Indoor Cricket'))

@section('content')

<section class="bg-green-800 text-white py-10 px-4">
    <div class="max-w-2xl mx-auto text-center">
        <h1 class="text-3xl font-extrabold mb-1">Contact Us</h1>
        <p class="text-green-200">Get in touch with any questions or queries.</p>
    </div>
</section>

<section class="max-w-4xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-2 gap-8">

    {{-- Contact Info --}}
    <div class="space-y-5">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Get In Touch</h2>

        @if (!empty($settings['phone']))
        <div class="flex items-start gap-3">
            <span class="text-2xl">📞</span>
            <div>
                <p class="font-semibold text-gray-800">Phone</p>
                <a href="tel:{{ $settings['phone'] }}" class="text-green-600 hover:underline">{{ $settings['phone'] }}</a>
            </div>
        </div>
        @endif

        @if (!empty($settings['email']))
        <div class="flex items-start gap-3">
            <span class="text-2xl">✉️</span>
            <div>
                <p class="font-semibold text-gray-800">Email</p>
                <a href="mailto:{{ $settings['email'] }}" class="text-green-600 hover:underline">{{ $settings['email'] }}</a>
            </div>
        </div>
        @endif

        @if (!empty($settings['address']))
        <div class="flex items-start gap-3">
            <span class="text-2xl">📍</span>
            <div>
                <p class="font-semibold text-gray-800">Address</p>
                <p class="text-gray-500">{{ $settings['address'] }}</p>
            </div>
        </div>
        @endif

        @if (!empty($settings['working_hours']))
        <div class="flex items-start gap-3">
            <span class="text-2xl">🕐</span>
            <div>
                <p class="font-semibold text-gray-800">Working Hours</p>
                <p class="text-gray-500">{{ $settings['working_hours'] }}</p>
            </div>
        </div>
        @endif

        @if (!empty($settings['whatsapp']))
        <a href="{{ $settings['whatsapp'] }}" target="_blank"
            class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
            💬 Message on WhatsApp
        </a>
        @endif
    </div>

    {{-- Contact Form --}}
    <div class="bg-white rounded-2xl shadow-lg p-7">
        <h2 class="text-xl font-bold text-gray-800 mb-5">Send a Message</h2>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-3 mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Message *</label>
                <textarea name="message" rows="4" required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('message') }}</textarea>
            </div>
            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 rounded-lg transition">
                Send Message
            </button>
        </form>
    </div>
</section>

@endsection
