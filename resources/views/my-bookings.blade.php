@extends('layouts.app')
@section('title', 'My Bookings – Indoor Cricket')
@section('content')
<div style="background:linear-gradient(135deg,var(--c2),var(--c3));padding:3rem 0 2rem;text-align:center;border-bottom:1px solid var(--border)">
    <div class="container">
        <h1 class="section-title">My <span>Bookings</span></h1>
        <p class="section-subtitle">Look up your booking status by email or phone</p>
    </div>
</div>

<section class="section"><div class="container" style="max-width:700px">
    <div class="card" style="margin-bottom:2rem">
        <div class="card-body">
            <form method="POST" action="{{ route('booking.search-bookings') }}" style="display:flex;gap:.75rem">
                @csrf
                <input type="text" name="search" class="form-control" placeholder="Enter your email or phone number..." value="{{ $search ?? '' }}" required style="flex:1">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>
    </div>

    @isset($bookings)
        @if($bookings->count() > 0)
            <p style="color:var(--muted);margin-bottom:1rem;font-size:.9rem">Found {{ $bookings->count() }} booking(s) for "{{ $search }}"</p>
            @foreach($bookings as $b)
            <div class="card" style="margin-bottom:1rem">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
                    <span style="color:#fff;font-weight:600">#{{ str_pad($b->id,5,'0',STR_PAD_LEFT) }} – {{ $b->booking_date->format('D, d M Y') }}</span>
                    <span class="badge badge-{{ $b->status }}">{{ ucfirst($b->status) }}</span>
                </div>
                <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;font-size:.9rem">
                    <div><div style="color:var(--muted);font-size:.78rem">TIME</div><div>{{ substr($b->start_time,0,5) }} – {{ substr($b->end_time,0,5) }}</div></div>
                    <div><div style="color:var(--muted);font-size:.78rem">DURATION</div><div>{{ $b->duration_hours }} hours</div></div>
                    <div><div style="color:var(--muted);font-size:.78rem">AMOUNT</div><div style="color:var(--neon);font-family:'Rajdhani',sans-serif;font-weight:700">PKR {{ number_format($b->amount) }}</div></div>
                </div>
            </div>
            @endforeach
        @else
            <div class="alert alert-info"><i class="fas fa-search"></i> No bookings found for "{{ $search }}".</div>
        @endif
    @endisset

    <div style="text-align:center;margin-top:2rem">
        <a href="{{ route('booking.index') }}" class="btn btn-primary"><i class="fas fa-calendar-plus"></i> Make a New Booking</a>
    </div>
</div></section>
@endsection
