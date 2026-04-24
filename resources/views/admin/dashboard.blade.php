@extends('layouts.admin')
@section('title','Dashboard')
@section('page_title','Dashboard')
@section('content')

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-bottom:1.5rem">
    <div class="stat-card"><div class="stat-val" style="color:var(--amb)">{{ $stats['pending'] }}</div><div class="stat-label"><i class="fas fa-hourglass-half"></i> Pending</div></div>
    <div class="stat-card"><div class="stat-val" style="color:var(--neon)">{{ $stats['confirmed'] }}</div><div class="stat-label"><i class="fas fa-check-circle"></i> Confirmed</div></div>
    <div class="stat-card"><div class="stat-val" style="color:var(--red)">{{ $stats['cancelled'] }}</div><div class="stat-label"><i class="fas fa-times-circle"></i> Cancelled</div></div>
    <div class="stat-card"><div class="stat-val" style="color:#fff">{{ $stats['total'] }}</div><div class="stat-label"><i class="fas fa-list"></i> Total</div></div>
    <div class="stat-card"><div class="stat-val" style="color:var(--neon);font-size:1.6rem">{{ number_format($stats['revenue']) }}</div><div class="stat-label"><i class="fas fa-money-bill-wave"></i> Revenue (PKR)</div></div>
</div>

@if($stats['pending'] > 0)
<div class="alert alert-warning" style="margin-bottom:1.5rem">
    <i class="fas fa-bell"></i>
    <span>You have <strong>{{ $stats['pending'] }}</strong> pending booking{{ $stats['pending'] > 1 ? 's' : '' }} awaiting review.</span>
    <a href="{{ route('admin.bookings.index', ['status'=>'pending']) }}" class="btn btn-amber btn-sm" style="margin-left:auto">Review Now</a>
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem;align-items:start">

    <div class="card">
        <div class="card-header">
            <span style="color:#fff"><i class="fas fa-calendar-day" style="color:var(--neon)"></i> Today's Bookings</span>
            <span style="color:var(--m);font-size:.78rem">{{ now()->format('d M') }}</span>
        </div>
        <div style="padding:.5rem 0">
            @forelse($todayBookings as $b)
            <div style="padding:.7rem 1.2rem;border-bottom:1px solid rgba(255,255,255,.05);display:flex;justify-content:space-between;align-items:center">
                <div>
                    <div style="font-weight:500;font-size:.88rem">{{ $b->name }}</div>
                    <div style="color:var(--m);font-size:.78rem">{{ substr($b->start_time,0,5) }} – {{ substr($b->end_time,0,5) }}</div>
                </div>
                <span class="badge badge-{{ $b->status }}">{{ ucfirst($b->status) }}</span>
            </div>
            @empty
            <div style="padding:1.5rem;text-align:center;color:var(--m);font-size:.85rem"><i class="fas fa-calendar-times"></i><br>No bookings today</div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span style="color:#fff"><i class="fas fa-clock" style="color:var(--neon)"></i> Recent Requests</span>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div style="overflow-x:auto">
            <table>
                <thead><tr><th>#</th><th>Name</th><th>Date</th><th>Time</th><th>Amount</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse($recentBookings as $b)
                <tr>
                    <td style="color:var(--m)">#{{ str_pad($b->id,4,'0',STR_PAD_LEFT) }}</td>
                    <td><div style="font-weight:500">{{ $b->name }}</div><div style="color:var(--m);font-size:.76rem">{{ $b->phone }}</div></td>
                    <td>{{ $b->booking_date->format('d M Y') }}</td>
                    <td style="color:var(--m);font-size:.82rem">{{ substr($b->start_time,0,5) }}–{{ substr($b->end_time,0,5) }}</td>
                    <td style="color:var(--neon);font-family:'Rajdhani',sans-serif;font-weight:700">{{ number_format($b->amount) }}</td>
                    <td><span class="badge badge-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                    <td>
                        <div style="display:flex;gap:.4rem">
                            <a href="{{ route('admin.bookings.show',$b) }}" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i></a>
                            @if($b->isPending())
                            <form method="POST" action="{{ route('admin.bookings.confirm',$b) }}">@csrf<button type="submit" class="btn btn-primary btn-sm" title="Confirm"><i class="fas fa-check"></i></button></form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:var(--m);padding:2rem">No bookings yet</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
