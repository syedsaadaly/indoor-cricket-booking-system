@extends('layouts.admin')
@section('title', 'Site Settings')
@section('page_title', 'Site Settings')
@section('content')

<form method="POST" action="{{ route('admin.settings.update') }}">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    @csrf
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;align-items:start">

        {{-- Basic Info --}}
        <div class="card">
            <div class="card-header"><span style="color:#fff"><i class="fas fa-info-circle" style="color:var(--neon)"></i> Basic Information</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Site Name *</label>
                    <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tagline</label>
                    <input type="text" name="tagline" class="form-control" value="{{ $settings['tagline'] ?? '' }}" placeholder="Book Your Slot. Play Your Game.">
                </div>
                <div class="form-group">
                    <label class="form-label">Hero Title</label>
                    <input type="text" name="hero_title" class="form-control" value="{{ $settings['hero_title'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Hero Subtitle</label>
                    <input type="text" name="hero_subtitle" class="form-control" value="{{ $settings['hero_subtitle'] ?? '' }}">
                </div>
                <div class="form-group">
                    <label class="form-label">About Us Text</label>
                    <textarea name="about_text" class="form-control" rows="5">{{ $settings['about_text'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- Contact Info --}}
        <div style="display:grid;gap:1.5rem">
            <div class="card">
                <div class="card-header"><span style="color:#fff"><i class="fas fa-phone" style="color:var(--neon)"></i> Contact Details</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ $settings['phone'] ?? '' }}" placeholder="+92 300 0000000">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ $settings['email'] ?? '' }}" placeholder="info@indoorcricket.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Physical Address</label>
                        <input type="text" name="address" class="form-control" value="{{ $settings['address'] ?? '' }}" placeholder="Arena location...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Working Hours</label>
                        <input type="text" name="working_hours" class="form-control" value="{{ $settings['working_hours'] ?? '' }}" placeholder="9:00 AM – 11:00 PM (All Days)">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Notification Email (for new bookings)</label>
                        <input type="email" name="notification_email" class="form-control" value="{{ $settings['notification_email'] ?? '' }}">
                    </div>
                </div>
            </div>

            {{-- Social Media --}}
            <div class="card">
                <div class="card-header"><span style="color:#fff"><i class="fas fa-share-alt" style="color:var(--neon)"></i> Social Media Links</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label"><i class="fab fa-whatsapp" style="color:#25d366"></i> WhatsApp URL</label>
                        <input type="text" name="whatsapp" class="form-control" value="{{ $settings['whatsapp'] ?? '' }}" placeholder="https://wa.me/923XXXXXXXXX">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fab fa-instagram" style="color:#e1306c"></i> Instagram URL</label>
                        <input type="text" name="instagram" class="form-control" value="{{ $settings['instagram'] ?? '' }}" placeholder="https://instagram.com/...">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fab fa-facebook" style="color:#1877f2"></i> Facebook URL</label>
                        <input type="text" name="facebook" class="form-control" value="{{ $settings['facebook'] ?? '' }}" placeholder="https://facebook.com/...">
                    </div>
                </div>
            </div>
        </div>

        {{-- Google Maps --}}
        <div class="card">
            <div class="card-header"><span style="color:#fff"><i class="fas fa-map-marked-alt" style="color:var(--neon)"></i> Google Maps Embed</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Embed Code (paste from Google Maps → Share → Embed)</label>
                    <textarea name="google_maps_embed" class="form-control" rows="6" placeholder='&lt;iframe src="https://maps.google.com/..." ...&gt;&lt;/iframe&gt;'>{{ $settings['google_maps_embed'] ?? '' }}</textarea>
                </div>
                <p style="color:var(--muted);font-size:.8rem"><i class="fas fa-info-circle"></i> Go to Google Maps → Share → Embed a map → Copy HTML</p>
            </div>
        </div>

        {{-- Pricing --}}
        <div class="card">
            <div class="card-header"><span style="color:#fff"><i class="fas fa-money-bill-wave" style="color:var(--neon)"></i> Pricing & Booking</span></div>
            <div class="card-body">
                <div style="background:rgba(57,255,20,.06);border:1px solid var(--border);border-radius:6px;padding:1rem;margin-bottom:1rem">
                    <p style="color:var(--muted);font-size:.85rem"><i class="fas fa-info-circle" style="color:var(--amber)"></i> Slot price and duration are fixed by default. Change carefully as existing bookings may be affected.</p>
                </div>
                <div class="form-group">
                    <label class="form-label">Price per 2-hour slot (PKR)</label>
                    <input type="number" name="slot_price" class="form-control" value="{{ $settings['slot_price'] ?? 6000 }}" min="0" step="100">
                </div>
                <div class="form-group">
                    <label class="form-label">Minimum duration (hours)</label>
                    <input type="number" name="slot_duration" class="form-control" value="{{ $settings['slot_duration'] ?? 2 }}" min="1" max="6" step="1">
                    <span style="color:var(--muted);font-size:.78rem;display:block;margin-top:.25rem">Users must book in multiples of this duration.</span>
                </div>
            </div>
        </div>

    </div>

    <div style="position:sticky;bottom:0;background:var(--c1);border-top:1px solid var(--border);padding:1rem 0;margin-top:1.5rem;display:flex;gap:1rem;align-items:center">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save All Settings</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">Cancel</a>
    </div>
</form>
@endsection
