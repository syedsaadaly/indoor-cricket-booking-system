@extends('layouts.app')
@section('title', 'Booking Submitted – Indoor Cricket')
@section('content')
<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:2rem">
    <div style="max-width:560px;width:100%;text-align:center">
        <div style="width:80px;height:80px;background:rgba(57,255,20,.1);border:2px solid var(--neon);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;font-size:2rem;color:var(--neon)">
            <i class="fas fa-check"></i>
        </div>
        <h1 style="font-size:2.2rem;color:#fff;margin-bottom:.5rem">Booking <span style="color:var(--neon)">Submitted!</span></h1>
        <p style="color:var(--muted);margin-bottom:2rem;font-size:1.05rem">Your slot request has been received and is awaiting admin confirmation.</p>

        <div class="card" style="text-align:left;margin-bottom:2rem">
            <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
                <span style="font-family:'Rajdhani',sans-serif;font-size:1.1rem;color:#fff">Booking Summary</span>
                <span class="badge badge-pending">Pending Approval</span>
            </div>
            <div class="card-body" style="display:grid;gap:.75rem">
                <div style="display:flex;justify-content:space-between;font-size:.95rem">
                    <span style="color:var(--muted)">Reference #</span>
                    <span style="color:#fff;font-weight:600">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:.95rem">
                    <span style="color:var(--muted)">Name</span>
                    <span style="color:#fff">{{ $booking->name }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:.95rem">
                    <span style="color:var(--muted)">Date</span>
                    <span style="color:#fff">{{ $booking->booking_date->format('D, d M Y') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:.95rem">
                    <span style="color:var(--muted)">Time</span>
                    <span style="color:#fff">{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:.95rem">
                    <span style="color:var(--muted)">Duration</span>
                    <span style="color:#fff">{{ $booking->duration_hours }} hours</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:.95rem;border-top:1px solid var(--border);padding-top:.75rem">
                    <span style="color:var(--muted);font-weight:600">Amount</span>
                    <span style="color:var(--neon);font-family:'Rajdhani',sans-serif;font-size:1.2rem;font-weight:700">PKR {{ number_format($booking->amount) }}</span>
                </div>
            </div>
        </div>

        <div class="alert alert-warning" style="text-align:left">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong>What happens next?</strong><br>
                Our admin will review your request within 24 hours. You'll receive a confirmation once your booking is approved. Payment is collected at the venue.
            </div>
        </div>

        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
            <a href="{{ route('booking.index') }}" class="btn btn-outline"><i class="fas fa-calendar-plus"></i> Book Another Slot</a>
            <a href="{{ route('home') }}" class="btn btn-primary"><i class="fas fa-home"></i> Back to Home</a>
        </div>
    </div>
</div>
@endsection
