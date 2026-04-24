@extends('layouts.admin')
@section('title', 'Booking #' . str_pad($booking->id, 5, '0', STR_PAD_LEFT))
@section('page_title', 'Booking Detail')
@section('content')

<div style="margin-bottom:1rem">
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Back to Bookings</a>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start">

    {{-- Main Info --}}
    <div style="display:grid;gap:1.5rem">
        <div class="card">
            <div class="card-header">
                <span style="color:#fff">Booking #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                <span class="badge badge-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
            </div>
            <div class="card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                <div>
                    <div style="color:var(--muted);font-size:.78rem;margin-bottom:.2rem">BOOKING DATE</div>
                    <div style="font-weight:600;font-size:1.1rem">{{ $booking->booking_date->format('D, d M Y') }}</div>
                </div>
                <div>
                    <div style="color:var(--muted);font-size:.78rem;margin-bottom:.2rem">TIME SLOT</div>
                    <div style="font-weight:600;font-size:1.1rem">{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}</div>
                </div>
                <div>
                    <div style="color:var(--muted);font-size:.78rem;margin-bottom:.2rem">DURATION</div>
                    <div>{{ $booking->duration_hours }} Hours</div>
                </div>
                <div>
                    <div style="color:var(--muted);font-size:.78rem;margin-bottom:.2rem">AMOUNT</div>
                    <div style="color:var(--neon);font-family:'Rajdhani',sans-serif;font-size:1.3rem;font-weight:700">PKR {{ number_format($booking->amount) }}</div>
                </div>
                <div>
                    <div style="color:var(--muted);font-size:.78rem;margin-bottom:.2rem">SUBMITTED</div>
                    <div style="font-size:.9rem">{{ $booking->created_at->format('d M Y H:i') }}</div>
                </div>
                @if($booking->confirmed_at)
                <div>
                    <div style="color:var(--muted);font-size:.78rem;margin-bottom:.2rem">CONFIRMED</div>
                    <div style="font-size:.9rem;color:var(--neon)">{{ $booking->confirmed_at->format('d M Y H:i') }}</div>
                </div>
                @endif
                @if($booking->cancelled_at)
                <div>
                    <div style="color:var(--muted);font-size:.78rem;margin-bottom:.2rem">CANCELLED</div>
                    <div style="font-size:.9rem;color:var(--red)">{{ $booking->cancelled_at->format('d M Y H:i') }}</div>
                </div>
                @endif
            </div>
            @if($booking->notes)
            <div style="padding:0 1.2rem 1.2rem">
                <div style="color:var(--muted);font-size:.78rem;margin-bottom:.3rem">CUSTOMER NOTES</div>
                <div style="background:rgba(255,255,255,.04);border:1px solid var(--border);border-radius:6px;padding:.75rem;font-size:.88rem">{{ $booking->notes }}</div>
            </div>
            @endif
        </div>

        {{-- Customer Info --}}
        <div class="card">
            <div class="card-header"><span style="color:#fff"><i class="fas fa-user" style="color:var(--neon)"></i> Customer Details</span></div>
            <div class="card-body" style="display:grid;gap:.75rem">
                <div><span style="color:var(--muted);font-size:.82rem">Name</span><div style="font-weight:500;margin-top:.15rem">{{ $booking->name }}</div></div>
                <div><span style="color:var(--muted);font-size:.82rem">Email</span><div style="margin-top:.15rem"><a href="mailto:{{ $booking->email }}" style="color:var(--neon);text-decoration:none">{{ $booking->email }}</a></div></div>
                <div><span style="color:var(--muted);font-size:.82rem">Phone</span><div style="margin-top:.15rem"><a href="tel:{{ $booking->phone }}" style="color:var(--neon);text-decoration:none">{{ $booking->phone }}</a></div></div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div style="display:grid;gap:1rem">
        @if($booking->isPending())
        <div class="card">
            <div class="card-header"><span style="color:var(--amber)"><i class="fas fa-hourglass-half"></i> Pending Approval</span></div>
            <div class="card-body">
                <p style="color:var(--muted);font-size:.88rem;margin-bottom:1rem">This booking is waiting for your confirmation.</p>
                <form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center"><i class="fas fa-check-circle"></i> Confirm Booking</button>
                </form>
            </div>
        </div>
        @endif

        @if(!$booking->isCancelled())
        <div class="card">
            <div class="card-header"><span style="color:var(--red)"><i class="fas fa-times-circle"></i> Cancel Booking</span></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Cancellation Reason</label>
                        <textarea name="admin_notes" class="form-control" rows="3" placeholder="Optional reason...">{{ $booking->admin_notes }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center" onclick="return confirm('Cancel this booking?')"><i class="fas fa-times"></i> Cancel Booking</button>
                </form>
            </div>
        </div>
        @endif

        @if($booking->admin_notes && $booking->isCancelled())
        <div class="card">
            <div class="card-header"><span style="color:var(--muted)">Admin Notes</span></div>
            <div class="card-body"><p style="font-size:.88rem;color:var(--muted)">{{ $booking->admin_notes }}</p></div>
        </div>
        @endif

        <div class="card">
            <div class="card-header"><span style="color:var(--muted)">Quick Actions</span></div>
            <div class="card-body" style="display:grid;gap:.5rem">
                <a href="mailto:{{ $booking->email }}" class="btn btn-ghost btn-sm"><i class="fas fa-envelope"></i> Email Customer</a>
                <a href="tel:{{ $booking->phone }}" class="btn btn-ghost btn-sm"><i class="fas fa-phone"></i> Call Customer</a>
                <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('Permanently delete this booking?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-ghost btn-sm" style="width:100%;color:var(--red)"><i class="fas fa-trash"></i> Delete Record</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
