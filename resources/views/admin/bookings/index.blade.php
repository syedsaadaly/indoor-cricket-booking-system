@extends('layouts.admin')
@section('title', 'Bookings')
@section('page_title', 'Booking Management')
@section('content')

{{-- Filters --}}
<div class="card" style="margin-bottom:1.2rem">
    <div class="card-body" style="padding:.9rem 1.2rem">
        <form method="GET" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:flex-end">
            <div>
                <label style="display:block;font-size:.78rem;color:var(--muted);margin-bottom:.25rem">Status</label>
                <select name="status" class="form-control" style="width:140px">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status')=='confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="cancelled" {{ request('status')=='cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:.78rem;color:var(--muted);margin-bottom:.25rem">Date</label>
                <input type="date" name="date" class="form-control" style="width:160px" value="{{ request('date') }}">
            </div>
            <div>
                <label style="display:block;font-size:.78rem;color:var(--muted);margin-bottom:.25rem">Search</label>
                <input type="text" name="search" class="form-control" style="width:200px" placeholder="Name, email, phone..." value="{{ request('search') }}">
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Clear</a>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-header">
        <span style="color:#fff;font-size:1rem">
            Bookings
            @if(request('status'))<span class="badge badge-{{ request('status') }}" style="margin-left:.5rem">{{ ucfirst(request('status')) }}</span>@endif
        </span>
        <span style="color:var(--muted);font-size:.82rem">{{ $bookings->total() }} total</span>
    </div>
    <div style="overflow-x:auto">
        <table>
            <thead><tr>
                <th>Ref#</th><th>Customer</th><th>Booking Date</th><th>Time</th><th>Duration</th><th>Amount</th><th>Status</th><th>Submitted</th><th>Actions</th>
            </tr></thead>
            <tbody>
            @forelse($bookings as $b)
            <tr>
                <td style="color:var(--muted)">#{{ str_pad($b->id,5,'0',STR_PAD_LEFT) }}</td>
                <td>
                    <div style="font-weight:500">{{ $b->name }}</div>
                    <div style="color:var(--muted);font-size:.76rem">{{ $b->email }}</div>
                    <div style="color:var(--muted);font-size:.76rem">{{ $b->phone }}</div>
                </td>
                <td style="font-weight:500">{{ $b->booking_date->format('D, d M Y') }}</td>
                <td style="color:var(--muted);font-size:.84rem">{{ substr($b->start_time,0,5) }} – {{ substr($b->end_time,0,5) }}</td>
                <td style="color:var(--muted)">{{ $b->duration_hours }}h</td>
                <td style="color:var(--neon);font-family:'Rajdhani',sans-serif;font-weight:700">{{ number_format($b->amount) }}</td>
                <td><span class="badge badge-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                <td style="color:var(--muted);font-size:.78rem">{{ $b->created_at->diffForHumans() }}</td>
                <td>
                    <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                        <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-ghost btn-sm" title="View"><i class="fas fa-eye"></i></a>
                        @if($b->isPending())
                        <form method="POST" action="{{ route('admin.bookings.confirm', $b) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm" title="Confirm"><i class="fas fa-check"></i></button>
                        </form>
                        @endif
                        @if(!$b->isCancelled())
                        <button onclick="showCancelModal({{ $b->id }})" class="btn btn-danger btn-sm" title="Cancel"><i class="fas fa-times"></i></button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;color:var(--muted);padding:3rem"><i class="fas fa-inbox" style="font-size:2rem;display:block;margin-bottom:.5rem"></i>No bookings found</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())
    <div class="card-body" style="padding:.9rem 1.2rem;border-top:1px solid var(--border)">
        <div style="display:flex;gap:.35rem;flex-wrap:wrap">
            {{ $bookings->withQueryString()->links('pagination::default') }}
        </div>
    </div>
    @endif
</div>

{{-- Cancel Modal --}}
<div id="cancelModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:9999;align-items:center;justify-content:center">
    <div style="background:var(--card);border:1px solid var(--border);border-radius:10px;padding:1.5rem;max-width:420px;width:90%">
        <h3 style="margin-bottom:1rem;color:#fff">Cancel Booking</h3>
        <form id="cancelForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Reason (optional)</label>
                <textarea name="admin_notes" class="form-control" rows="3" placeholder="Reason for cancellation..."></textarea>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end">
                <button type="button" onclick="hideCancelModal()" class="btn btn-ghost btn-sm">Cancel</button>
                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Confirm Cancel</button>
            </div>
        </form>
    </div>
</div>

@endsection
@push('scripts')
<script>
function showCancelModal(id) {
    document.getElementById('cancelForm').action = `/admin/bookings/${id}/cancel`;
    const m = document.getElementById('cancelModal');
    m.style.display = 'flex';
}
function hideCancelModal() {
    document.getElementById('cancelModal').style.display = 'none';
}
</script>
@endpush
