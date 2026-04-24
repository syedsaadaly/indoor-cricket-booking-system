@extends('layouts.app')
@section('title', 'Book a Slot – Indoor Cricket')

@push('styles')
<style>
    .booking-hero { background: linear-gradient(135deg, var(--charcoal-mid), var(--charcoal-light)); padding: 3rem 0 2rem; text-align: center; border-bottom: 1px solid var(--border); }
    .booking-layout { display: grid; grid-template-columns: 1fr 1.1fr; gap: 2rem; max-width: 1000px; margin: 3rem auto; padding: 0 1.5rem; }

    /* Calendar */
    .cal-card { background: var(--dark-card); border: 1px solid var(--border); border-radius: 10px; padding: 1.5rem; }
    .cal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.2rem; }
    .cal-title { font-family: 'Rajdhani', sans-serif; font-size: 1.3rem; color: var(--white); }
    .cal-nav { background: rgba(255,255,255,0.05); border: 1px solid var(--border); color: var(--text); width: 34px; height: 34px; border-radius: 4px; cursor: pointer; font-size: 0.9rem; transition: all 0.2s; }
    .cal-nav:hover { border-color: var(--neon); color: var(--neon); }
    .cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
    .cal-day-label { text-align: center; font-size: 0.72rem; color: var(--text-muted); letter-spacing: 1px; padding: 0.3rem 0; }
    .cal-day {
        aspect-ratio: 1; border-radius: 6px; display: flex; flex-direction: column;
        align-items: center; justify-content: center; cursor: pointer;
        font-size: 0.85rem; transition: all 0.2s; border: 1px solid transparent;
        position: relative;
    }
    .cal-day.empty { cursor: default; }
    .cal-day.past { opacity: 0.3; cursor: not-allowed; }
    .cal-day.available { background: rgba(57,255,20,0.06); }
    .cal-day.available:hover { background: rgba(57,255,20,0.15); border-color: var(--neon); }
    .cal-day.has-booking { background: rgba(255,165,2,0.08); }
    .cal-day.fully-booked { background: rgba(255,71,87,0.08); opacity: 0.6; cursor: not-allowed; }
    .cal-day.selected { background: rgba(57,255,20,0.2) !important; border-color: var(--neon) !important; color: var(--neon); font-weight: 700; }
    .cal-day.today { border-color: rgba(255,255,255,0.3); }
    .cal-dot { width: 5px; height: 5px; border-radius: 50%; margin-top: 2px; }
    .cal-dot.pending { background: var(--amber); }
    .cal-dot.confirmed { background: var(--neon); }

    .cal-legend { display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem; font-size: 0.78rem; color: var(--text-muted); }
    .legend-item { display: flex; align-items: center; gap: 0.4rem; }
    .legend-dot { width: 10px; height: 10px; border-radius: 3px; }

    /* Time Slots */
    .slots-container { margin-top: 1rem; }
    .slots-loading { text-align: center; color: var(--text-muted); padding: 1.5rem; }
    .slots-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 0.5rem; margin-top: 0.75rem; }
    .time-slot {
        padding: 0.5rem 0.3rem; border-radius: 6px; text-align: center;
        font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.2s;
        border: 1px solid var(--border); background: rgba(255,255,255,0.03);
    }
    .time-slot.available:hover { border-color: var(--neon); background: rgba(57,255,20,0.1); color: var(--neon); }
    .time-slot.pending-slot { border-color: rgba(255,165,2,0.3); background: rgba(255,165,2,0.06); color: var(--amber); cursor: not-allowed; }
    .time-slot.booked-slot { border-color: rgba(255,71,87,0.3); background: rgba(255,71,87,0.06); color: var(--red); cursor: not-allowed; text-decoration: line-through; opacity: 0.6; }
    .time-slot.selected-start { border-color: var(--neon); background: rgba(57,255,20,0.2); color: var(--neon); }
    .time-slot.in-range { border-color: rgba(57,255,20,0.4); background: rgba(57,255,20,0.1); color: var(--neon); }

    /* Form */
    .booking-form-card { background: var(--dark-card); border: 1px solid var(--border); border-radius: 10px; padding: 2rem; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .price-summary { background: rgba(57,255,20,0.05); border: 1px solid var(--border); border-radius: 8px; padding: 1rem 1.2rem; margin: 1rem 0; }
    .price-row { display: flex; justify-content: space-between; align-items: center; padding: 0.3rem 0; }
    .price-total { font-size: 1.3rem; color: var(--neon); font-family: 'Rajdhani', sans-serif; font-weight: 700; }

    @media (max-width: 768px) {
        .booking-layout { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="booking-hero">
    <div class="container">
        <h1 class="section-title">Book a <span>Slot</span></h1>
        <p class="section-subtitle">Select a date from the calendar then choose your time slot</p>
    </div>
</div>

@if($errors->any())
<div class="container" style="margin-top:1.5rem">
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    </div>
</div>
@endif

<div class="booking-layout">
    {{-- Calendar --}}
    <div>
        <div class="cal-card">
            <div class="cal-header">
                <button class="cal-nav" id="prevMonth"><i class="fas fa-chevron-left"></i></button>
                <span class="cal-title" id="calTitle"></span>
                <button class="cal-nav" id="nextMonth"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="cal-grid" id="calGrid"></div>
            <div class="cal-legend">
                <div class="legend-item"><div class="legend-dot" style="background:rgba(57,255,20,0.3)"></div> Available</div>
                <div class="legend-item"><div class="legend-dot" style="background:var(--amber)"></div> Has Pending</div>
                <div class="legend-item"><div class="legend-dot" style="background:var(--neon)"></div> Has Confirmed</div>
                <div class="legend-item"><div class="legend-dot" style="background:var(--red)"></div> Fully Booked</div>
            </div>
        </div>

        <div class="cal-card" style="margin-top:1.5rem;display:none" id="slotsCard">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem">
                <h3 style="font-size:1rem;color:var(--white)">Available Times for <span id="selectedDateLabel" style="color:var(--neon)"></span></h3>
                <span style="font-size:0.78rem;color:var(--text-muted)">Click to select range</span>
            </div>
            <div class="slots-container" id="slotsContainer">
                <p class="slots-loading"><i class="fas fa-spinner fa-spin"></i> Loading slots...</p>
            </div>
            <p style="color:var(--text-muted);font-size:0.78rem;margin-top:0.75rem"><i class="fas fa-info-circle" style="color:var(--neon)"></i> Minimum 2-hour booking. Select start time then end time.</p>
        </div>
    </div>

    {{-- Booking Form --}}
    <div class="booking-form-card">
        <h2 style="font-size:1.5rem;color:var(--white);margin-bottom:1.5rem"><i class="fas fa-user-edit" style="color:var(--neon)"></i> Your Details</h2>

        <form method="POST" action="{{ route('booking.store') }}" id="bookingForm">
            @csrf
            <input type="hidden" name="booking_date" id="f_date" value="{{ old('booking_date') }}">
            <input type="hidden" name="start_time" id="f_start" value="{{ old('start_time') }}">
            <input type="hidden" name="end_time" id="f_end" value="{{ old('end_time') }}">

            <div id="selectionSummary" style="background:rgba(57,255,20,0.06);border:1px solid var(--border);border-radius:8px;padding:1rem;margin-bottom:1.5rem;{{ old('booking_date') ? '' : 'display:none' }}">
                <div style="display:flex;gap:1rem;flex-wrap:wrap;font-size:0.9rem">
                    <span><i class="fas fa-calendar" style="color:var(--neon)"></i> <span id="sum_date">{{ old('booking_date') }}</span></span>
                    <span><i class="fas fa-clock" style="color:var(--neon)"></i> <span id="sum_time">{{ old('start_time') ? old('start_time').' – '.old('end_time') : '' }}</span></span>
                    <span><i class="fas fa-hourglass" style="color:var(--neon)"></i> <span id="sum_duration">2 hours</span></span>
                </div>
            </div>

            <div id="noSelection" style="{{ old('booking_date') ? 'display:none' : '' }};background:rgba(255,255,255,0.03);border:1px dashed rgba(255,255,255,0.15);border-radius:8px;padding:1.5rem;text-align:center;margin-bottom:1.5rem;color:var(--text-muted)">
                <i class="fas fa-calendar-alt" style="font-size:1.5rem;margin-bottom:0.5rem;display:block"></i>
                Select a date and time from the calendar to continue
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" placeholder="Your name" value="{{ old('name') }}" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number *</label>
                    <input type="tel" name="phone" class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" placeholder="+92 3XX XXXXXXX" value="{{ old('phone') }}" required>
                    @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="you@example.com" value="{{ old('email') }}" required>
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Additional Notes (optional)</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Any special requirements...">{{ old('notes') }}</textarea>
            </div>

            <div class="price-summary" id="priceSummary">
                <div class="price-row">
                    <span style="color:var(--text-muted)">Rate per 2-hour slot</span>
                    <span>PKR {{ number_format($settings['slot_price'] ?? 6000) }}</span>
                </div>
                <div class="price-row">
                    <span style="color:var(--text-muted)">Duration</span>
                    <span id="p_duration">—</span>
                </div>
                <div class="price-row" style="border-top:1px solid var(--border);padding-top:0.6rem;margin-top:0.3rem">
                    <span style="font-weight:600">Total Amount</span>
                    <span class="price-total" id="p_total">PKR —</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:1.1rem" id="submitBtn" disabled>
                <i class="fas fa-lock"></i> <span id="submitLabel">Select Date & Time First</span>
            </button>
            <p style="text-align:center;color:var(--text-muted);font-size:0.78rem;margin-top:0.75rem">
                Your slot will be marked <strong style="color:var(--amber)">Pending</strong> until confirmed by admin.
            </p>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const SLOT_PRICE = {{ (int)($settings['slot_price'] ?? 6000) }};
const AVAILABILITY_URL = '{{ route("booking.availability") }}';
const CALENDAR_URL = '{{ route("booking.calendar-data") }}';

let currentYear = new Date().getFullYear();
let currentMonth = new Date().getMonth();
let selectedDate = null;
let slotStart = null;
let slotEnd = null;
let calData = {};
const HOURS = Array.from({length:16}, (_,i) => String(i+7).padStart(2,'0')+':00'); // 07:00–22:00

async function loadCalendarData(y, m) {
    const monthStr = `${y}-${String(m+1).padStart(2,'0')}`;
    try {
        const r = await fetch(`${CALENDAR_URL}?month=${monthStr}`);
        calData = (await r.json()).slots || {};
    } catch(e) { calData = {}; }
}

function renderCalendar() {
    const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    document.getElementById('calTitle').textContent = `${months[currentMonth]} ${currentYear}`;
    const grid = document.getElementById('calGrid');
    grid.innerHTML = '';

    ['SUN','MON','TUE','WED','THU','FRI','SAT'].forEach(d => {
        const el = document.createElement('div');
        el.className = 'cal-day-label'; el.textContent = d; grid.appendChild(el);
    });

    const firstDay = new Date(currentYear, currentMonth, 1).getDay();
    const daysInMonth = new Date(currentYear, currentMonth+1, 0).getDate();
    const today = new Date(); today.setHours(0,0,0,0);

    for (let i = 0; i < firstDay; i++) {
        const el = document.createElement('div'); el.className = 'cal-day empty'; grid.appendChild(el);
    }

    for (let d = 1; d <= daysInMonth; d++) {
        const date = new Date(currentYear, currentMonth, d);
        const dateStr = `${currentYear}-${String(currentMonth+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        const el = document.createElement('div');
        el.className = 'cal-day';
        el.innerHTML = `<span>${d}</span>`;

        if (date < today) {
            el.classList.add('past');
        } else {
            el.classList.add('available');
            const slots = calData[dateStr] || [];
            if (slots.length > 0) {
                el.classList.add('has-booking');
                const hasPending = slots.some(s => s.status === 'pending');
                const hasConfirmed = slots.some(s => s.status === 'confirmed');
                const dotEl = document.createElement('div');
                dotEl.className = 'cal-dot ' + (hasConfirmed ? 'confirmed' : 'pending');
                el.appendChild(dotEl);
            }
            if (selectedDate === dateStr) el.classList.add('selected');
            el.addEventListener('click', () => selectDate(dateStr, el));
        }

        if (date.toDateString() === today.toDateString()) el.classList.add('today');
        grid.appendChild(el);
    }
}

async function selectDate(dateStr, el) {
    selectedDate = dateStr;
    slotStart = null; slotEnd = null;
    document.querySelectorAll('.cal-day.selected').forEach(e => e.classList.remove('selected'));
    el.classList.add('selected');

    document.getElementById('slotsCard').style.display = 'block';
    const [y,m,d] = dateStr.split('-');
    document.getElementById('selectedDateLabel').textContent = new Date(y,m-1,d).toLocaleDateString('en-PK',{weekday:'short',year:'numeric',month:'long',day:'numeric'});
    document.getElementById('slotsContainer').innerHTML = '<p class="slots-loading"><i class="fas fa-spinner fa-spin"></i> Loading slots...</p>';

    const r = await fetch(`${AVAILABILITY_URL}?date=${dateStr}`);
    const data = await r.json();
    renderSlots(dateStr, data.bookings || []);
    updateForm();
}

function isSlotBlocked(hour, bookings) {
    const slotStart = hour + ':00';
    const slotEnd = String(parseInt(hour)+1).padStart(2,'0') + ':00';
    for (const b of bookings) {
        if (slotStart >= b.start && slotStart < b.end) return b.status;
        if (slotEnd > b.start && slotEnd <= b.end) return b.status;
    }
    return null;
}

function renderSlots(dateStr, bookings) {
    const container = document.getElementById('slotsContainer');
    container.innerHTML = '';
    const grid = document.createElement('div'); grid.className = 'slots-grid';

    HOURS.forEach(h => {
        const blocked = isSlotBlocked(h, bookings);
        const el = document.createElement('div');
        el.dataset.hour = h;

        if (blocked) {
            el.className = `time-slot ${blocked === 'pending' ? 'pending-slot' : 'booked-slot'}`;
            el.innerHTML = `${h}<br><small>${blocked}</small>`;
        } else {
            el.className = 'time-slot available';
            el.textContent = h;
            el.addEventListener('click', () => handleSlotClick(h, bookings, el));
        }
        grid.appendChild(el);
    });

    container.appendChild(grid);
}

function handleSlotClick(h, bookings, el) {
    if (!slotStart) {
        // First click = start time
        slotStart = h;
        document.querySelectorAll('.time-slot').forEach(e => e.classList.remove('selected-start','in-range'));
        el.classList.add('selected-start');
    } else {
        const startIdx = HOURS.indexOf(slotStart);
        const endIdx   = HOURS.indexOf(h);

        if (endIdx <= startIdx) {
            slotStart = h;
            document.querySelectorAll('.time-slot').forEach(e => e.classList.remove('selected-start','in-range'));
            el.classList.add('selected-start');
            return;
        }

        const duration = endIdx - startIdx;
        if (duration < 2 || duration % 2 !== 0) {
            alert('Please select an end time that is at least 2 hours after start, in 2-hour increments.');
            return;
        }

        // Check no blocked slots in range
        for (let i = startIdx; i < endIdx; i++) {
            if (isSlotBlocked(HOURS[i], bookings)) {
                alert('One or more selected hours are already booked. Please choose a different range.');
                slotStart = null;
                document.querySelectorAll('.time-slot').forEach(e => e.classList.remove('selected-start','in-range'));
                return;
            }
        }

        slotEnd = HOURS[endIdx];
        document.querySelectorAll('.time-slot').forEach((e,i) => {
            e.classList.remove('selected-start','in-range');
            const idx = HOURS.indexOf(e.dataset.hour);
            if (idx >= startIdx && idx < endIdx) e.classList.add('in-range');
        });
        updateForm();
    }
}

function updateForm() {
    const dateEl  = document.getElementById('f_date');
    const startEl = document.getElementById('f_start');
    const endEl   = document.getElementById('f_end');
    const sumEl   = document.getElementById('selectionSummary');
    const noSel   = document.getElementById('noSelection');
    const submit  = document.getElementById('submitBtn');
    const label   = document.getElementById('submitLabel');

    if (selectedDate && slotStart && slotEnd) {
        dateEl.value  = selectedDate;
        startEl.value = slotStart;
        endEl.value   = slotEnd;

        const startIdx = HOURS.indexOf(slotStart);
        const endIdx   = HOURS.indexOf(slotEnd);
        const hours    = endIdx - startIdx;
        const slots    = hours / 2;
        const total    = slots * SLOT_PRICE;

        document.getElementById('sum_date').textContent = new Date(selectedDate+'T00:00:00').toLocaleDateString('en-PK',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
        document.getElementById('sum_time').textContent = `${slotStart} – ${slotEnd}`;
        document.getElementById('sum_duration').textContent = `${hours} hour${hours>1?'s':''}`;
        document.getElementById('p_duration').textContent = `${hours} hour${hours>1?'s':''}`;
        document.getElementById('p_total').textContent = `PKR ${total.toLocaleString()}`;

        sumEl.style.display = 'block'; noSel.style.display = 'none';
        submit.disabled = false; label.textContent = 'Confirm Booking Request';
    } else {
        submit.disabled = true;
        label.textContent = slotStart ? 'Select End Time' : 'Select Date & Time First';
        document.getElementById('p_duration').textContent = '—';
        document.getElementById('p_total').textContent = 'PKR —';
        if (!selectedDate) { sumEl.style.display = 'none'; noSel.style.display = ''; }
    }
}

document.getElementById('prevMonth').addEventListener('click', async () => {
    currentMonth--; if (currentMonth < 0) { currentMonth = 11; currentYear--; }
    await loadCalendarData(currentYear, currentMonth);
    renderCalendar();
});
document.getElementById('nextMonth').addEventListener('click', async () => {
    currentMonth++; if (currentMonth > 11) { currentMonth = 0; currentYear++; }
    await loadCalendarData(currentYear, currentMonth);
    renderCalendar();
});

// Init
(async () => {
    await loadCalendarData(currentYear, currentMonth);
    renderCalendar();

    // Restore old input if validation error
    @if(old('booking_date') && old('start_time'))
    selectedDate = '{{ old("booking_date") }}';
    slotStart    = '{{ old("start_time") }}';
    slotEnd      = '{{ old("end_time") }}';
    updateForm();
    @endif

    // Refresh every 30 seconds for real-time updates
    setInterval(async () => {
        await loadCalendarData(currentYear, currentMonth);
        renderCalendar();
        if (selectedDate) {
            const r = await fetch(`${AVAILABILITY_URL}?date=${selectedDate}`);
            const data = await r.json();
            renderSlots(selectedDate, data.bookings || []);
        }
    }, 30000);
})();
</script>
@endpush
