@extends('layouts.app')
@section('title', ($settings['site_name'] ?? 'Indoor Cricket') . ' – Book Your Slot')
@push('styles')
<style>
/* ── Hero ── */
.hero{min-height:92vh;background:linear-gradient(135deg,rgba(26,26,46,.97),rgba(15,52,96,.8)),url('https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?w=1600&q=80') center/cover;display:flex;align-items:center;justify-content:center;text-align:center;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at center,rgba(57,255,20,.06),transparent 70%)}
.hero-inner{position:relative;z-index:1;max-width:700px;padding:2rem}
.hero-eyebrow{color:var(--neon);font-size:.85rem;letter-spacing:4px;text-transform:uppercase;margin-bottom:1rem}
.hero-title{font-size:clamp(2.5rem,6vw,4.5rem);line-height:1.1;color:#fff;margin-bottom:1.5rem}
.hero-title span{color:var(--neon)}
.hero-sub{font-size:1.15rem;color:var(--muted);margin-bottom:2rem;line-height:1.6}
.hero-price{display:inline-block;background:rgba(57,255,20,.1);border:1px solid var(--border);border-radius:6px;padding:.5rem 1.5rem;color:var(--neon);font-family:'Rajdhani',sans-serif;font-size:1.4rem;font-weight:700;margin-bottom:2rem}
.hero-cta{display:flex;gap:1rem;justify-content:center;flex-wrap:wrap}
/* ── Stats Strip ── */
.stats-strip{background:var(--c3);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:1.5rem 0}
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr)}
.stat-item{text-align:center;padding:.5rem 1rem;border-right:1px solid var(--border)}
.stat-item:last-child{border-right:none}
.stat-num{font-family:'Rajdhani',sans-serif;font-size:2rem;font-weight:700;color:var(--neon)}
.stat-label{font-size:.78rem;color:var(--muted);letter-spacing:1px}
/* ── About ── */
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center}
.about-img{border-radius:12px;overflow:hidden}
.about-img img{width:100%;height:400px;object-fit:cover;display:block}
.af{display:flex;align-items:center;gap:.5rem;color:var(--muted);font-size:.9rem}
.af i{color:var(--neon)}
/* ── Steps ── */
.hiw-bg{background:var(--c2)}
.steps-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:2rem;margin-top:3rem}
.step-card{background:var(--card);border:1px solid var(--border);border-radius:10px;padding:2rem 1.5rem;text-align:center;transition:transform .3s,border-color .3s}
.step-card:hover{transform:translateY(-6px);border-color:var(--neon)}
.step-num{width:52px;height:52px;border-radius:50%;background:rgba(57,255,20,.1);border:2px solid var(--neon);display:flex;align-items:center;justify-content:center;font-family:'Rajdhani',sans-serif;font-size:1.4rem;font-weight:700;color:var(--neon);margin:0 auto 1.2rem}
/* ── Pricing ── */
.pricing-card{max-width:480px;margin:0 auto;background:var(--card);border:2px solid var(--neon);border-radius:12px;padding:3rem 2.5rem;text-align:center;position:relative;overflow:hidden}
.pricing-card::before{content:'BEST VALUE';position:absolute;top:1.5rem;right:-2.5rem;background:var(--neon);color:#000;font-size:.7rem;font-weight:700;letter-spacing:2px;padding:.3rem 3rem;transform:rotate(45deg)}
.price-amount{font-size:4rem;font-family:'Rajdhani',sans-serif;font-weight:700;color:var(--neon)}
.price-features{list-style:none;margin:1.5rem 0}
.price-features li{padding:.6rem 0;border-bottom:1px solid var(--border);color:var(--txt);display:flex;align-items:center;gap:.5rem}
.price-features li i{color:var(--neon)}
.price-features li:last-child{border-bottom:none}
/* ── Map ── */
.map-wrap iframe{width:100%;height:400px;border:0;border-radius:8px;display:block}
/* ── Responsive ── */
@media(max-width:768px){
.about-grid{grid-template-columns:1fr;gap:2rem}
.about-img img{height:250px}
.stats-grid{grid-template-columns:1fr 1fr}
.stat-item:nth-child(2n){border-right:none}
.stat-item:nth-child(3),.stat-item:nth-child(4){border-top:1px solid var(--border)}
}
</style>
@endpush
@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="hero-inner">
        <p class="hero-eyebrow"><i class="fas fa-cricket-bat-ball"></i> &nbsp; Karachi Premier Indoor Facility</p>
        <h1 class="hero-title">Play Indoor Cricket<br><span>Like a Pro</span></h1>
        <p class="hero-sub">{{ $settings['hero_subtitle'] ?? 'Book your 2-hour slot for just PKR 6,000. Professional turf, top equipment, full-sized indoor pitch.' }}</p>
        <div class="hero-price"><i class="fas fa-tag"></i> PKR {{ number_format($settings['slot_price'] ?? 6000) }} / {{ $settings['slot_duration'] ?? 2 }}-Hour Session</div>
        <div class="hero-cta">
            <a href="{{ route('booking.index') }}" class="btn btn-primary" style="font-size:1.1rem"><i class="fas fa-calendar-check"></i> Book a Slot Now</a>
            <a href="#about" class="btn btn-outline"><i class="fas fa-info-circle"></i> Learn More</a>
        </div>
    </div>
</section>

{{-- STATS --}}
<div class="stats-strip"><div class="container">
    <div class="stats-grid">
        <div class="stat-item"><div class="stat-num">100%</div><div class="stat-label">Indoor Turf</div></div>
        <div class="stat-item"><div class="stat-num">6K</div><div class="stat-label">PKR / 2 Hrs</div></div>
        <div class="stat-item"><div class="stat-num">7</div><div class="stat-label">Days Open</div></div>
        <div class="stat-item"><div class="stat-num">24/7</div><div class="stat-label">Online Booking</div></div>
    </div>
</div></div>

{{-- ABOUT --}}
<section class="section" id="about"><div class="container">
    <div class="about-grid">
        <div class="about-img">
            <img src="https://images.unsplash.com/photo-1562771379-eafdca7a02f8?w=800&q=80" alt="Indoor Cricket Arena" loading="lazy">
        </div>
        <div>
            <h2 class="section-title">About <span>Us</span></h2>
            <div class="divider"></div>
            <p style="color:var(--muted);line-height:1.8;margin-bottom:1.5rem">{{ $settings['about_text'] ?? 'Welcome to Indoor Cricket – the premier indoor cricket facility in Karachi. Professional pitches, top equipment, and flexible booking.' }}</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-top:1.5rem">
                <div class="af"><i class="fas fa-check-circle"></i> Professional Turf Pitch</div>
                <div class="af"><i class="fas fa-check-circle"></i> All Equipment Provided</div>
                <div class="af"><i class="fas fa-check-circle"></i> Climate Controlled</div>
                <div class="af"><i class="fas fa-check-circle"></i> Changing Rooms</div>
                <div class="af"><i class="fas fa-check-circle"></i> Scoreboard & Umpires</div>
                <div class="af"><i class="fas fa-check-circle"></i> Ample Parking</div>
            </div>
            <a href="{{ route('booking.index') }}" class="btn btn-primary" style="margin-top:2rem"><i class="fas fa-calendar-alt"></i> View Availability</a>
        </div>
    </div>
</div></section>

{{-- HOW IT WORKS --}}
<section class="section hiw-bg" id="how-it-works"><div class="container">
    <div style="text-align:center">
        <h2 class="section-title">How It <span>Works</span></h2>
        <div class="divider" style="margin:1rem auto 1rem"></div>
        <p class="section-subtitle">Book your slot in 4 simple steps</p>
    </div>
    <div class="steps-grid">
        <div class="step-card">
            <div class="step-num">1</div>
            <h3 style="font-size:1.15rem;color:#fff;margin-bottom:.6rem">Choose Date & Time</h3>
            <p style="color:var(--muted);font-size:.9rem;line-height:1.6">Browse the live calendar and pick an available time slot.</p>
        </div>
        <div class="step-card">
            <div class="step-num">2</div>
            <h3 style="font-size:1.15rem;color:#fff;margin-bottom:.6rem">Submit Request</h3>
            <p style="color:var(--muted);font-size:.9rem;line-height:1.6">Fill in your details. Slot is instantly marked "Pending" — locked for you.</p>
        </div>
        <div class="step-card">
            <div class="step-num">3</div>
            <h3 style="font-size:1.15rem;color:#fff;margin-bottom:.6rem">Get Confirmed</h3>
            <p style="color:var(--muted);font-size:.9rem;line-height:1.6">Admin confirms within 24 hours. Status updates live on the calendar.</p>
        </div>
        <div class="step-card">
            <div class="step-num">4</div>
            <h3 style="font-size:1.15rem;color:#fff;margin-bottom:.6rem">Play Cricket!</h3>
            <p style="color:var(--muted);font-size:.9rem;line-height:1.6">Arrive 10 minutes early, gear up, and enjoy your premium session.</p>
        </div>
    </div>
</div></section>

{{-- PRICING --}}
<section class="section" id="pricing"><div class="container" style="text-align:center">
    <h2 class="section-title">Simple <span>Pricing</span></h2>
    <div class="divider" style="margin:1rem auto 2rem"></div>
    <div class="pricing-card">
        <h3 style="color:var(--muted);font-size:.9rem;letter-spacing:2px;margin-bottom:.5rem">STANDARD BOOKING</h3>
        <div class="price-amount">PKR {{ number_format($settings['slot_price'] ?? 6000) }}</div>
        <p style="color:var(--muted);font-size:.9rem">per {{ $settings['slot_duration'] ?? 2 }}-hour session</p>
        <ul class="price-features">
            <li><i class="fas fa-check"></i> Full indoor pitch access</li>
            <li><i class="fas fa-check"></i> Up to 14 players per team</li>
            <li><i class="fas fa-check"></i> Equipment included</li>
            <li><i class="fas fa-check"></i> Scorekeeper provided</li>
            <li><i class="fas fa-check"></i> Instant slot reservation</li>
        </ul>
        <a href="{{ route('booking.index') }}" class="btn btn-primary" style="width:100%;justify-content:center;font-size:1.05rem"><i class="fas fa-calendar-check"></i> Book Now</a>
    </div>
</div></section>

{{-- MAP / LOCATION --}}
<section class="section hiw-bg" id="location"><div class="container">
    <div style="text-align:center;margin-bottom:2rem">
        <h2 class="section-title">Find <span>Us</span></h2>
        <div class="divider" style="margin:1rem auto 1rem"></div>
        <p class="section-subtitle">{{ $settings['address'] ?? 'Indoor Cricket Arena, Karachi, Pakistan' }}</p>
    </div>
    <div class="map-wrap">
        @if(!empty($settings['google_maps_embed']))
            {!! $settings['google_maps_embed'] !!}
        @else
            <iframe src="https://maps.google.com/maps?q=Karachi,Pakistan&output=embed" allowfullscreen loading="lazy"></iframe>
        @endif
    </div>
    <div style="display:flex;gap:2rem;flex-wrap:wrap;justify-content:center;margin-top:2rem">
        <div style="display:flex;align-items:center;gap:.75rem">
            <div style="width:44px;height:44px;background:rgba(57,255,20,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--neon)"><i class="fas fa-map-marker-alt"></i></div>
            <div><div style="font-weight:600">Address</div><div style="color:var(--muted);font-size:.9rem">{{ $settings['address'] ?? 'Karachi, Pakistan' }}</div></div>
        </div>
        <div style="display:flex;align-items:center;gap:.75rem">
            <div style="width:44px;height:44px;background:rgba(57,255,20,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--neon)"><i class="fas fa-phone"></i></div>
            <div><div style="font-weight:600">Phone</div><div style="color:var(--muted);font-size:.9rem">{{ $settings['phone'] ?? '+92 300 0000000' }}</div></div>
        </div>
        <div style="display:flex;align-items:center;gap:.75rem">
            <div style="width:44px;height:44px;background:rgba(57,255,20,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--neon)"><i class="fas fa-clock"></i></div>
            <div><div style="font-weight:600">Hours</div><div style="color:var(--muted);font-size:.9rem">{{ $settings['working_hours'] ?? '9:00 AM – 11:00 PM' }}</div></div>
        </div>
    </div>
</div></section>

@endsection
