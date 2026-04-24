<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Admin') – Indoor Cricket CMS</title>
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--neon:#39ff14;--nd:#2bc40f;--c1:#1a1a2e;--c2:#16213e;--c3:#0f3460;--card:#1e1e2e;--bdr:rgba(57,255,20,.2);--txt:#e0e0e0;--m:#9099a2;--red:#ff4757;--amb:#ffa502;--sw:220px}
*{box-sizing:border-box;margin:0;padding:0}body{font-family:'Inter',sans-serif;background:var(--c1);color:var(--txt);display:flex;min-height:100vh}
h1,h2,h3,h4{font-family:'Rajdhani',sans-serif;font-weight:700}
/* Sidebar */
.sb{width:var(--sw);min-height:100vh;background:var(--c2);border-right:1px solid var(--bdr);display:flex;flex-direction:column;position:fixed;left:0;top:0;bottom:0;z-index:100;transition:transform .3s}
.sb-brand{padding:1.2rem 1.5rem;border-bottom:1px solid var(--bdr)}
.sb-brand a{font-family:'Rajdhani',sans-serif;font-size:1.4rem;color:#fff;text-decoration:none}
.sb-brand a span{color:var(--neon)}
.sb-brand small{display:block;color:var(--m);font-size:.72rem;margin-top:.1rem}
.sb-nav{flex:1;padding:.75rem 0;overflow-y:auto}
.ns{padding:.5rem 1.2rem;font-size:.68rem;letter-spacing:2px;color:var(--m);text-transform:uppercase;margin-top:.5rem}
.na{display:flex;align-items:center;gap:.7rem;padding:.65rem 1.4rem;color:var(--m);text-decoration:none;font-size:.88rem;transition:all .2s;border-left:3px solid transparent}
.na:hover{color:var(--neon);background:rgba(57,255,20,.05)}
.na.act{color:var(--neon);background:rgba(57,255,20,.08);border-left-color:var(--neon)}
.na i{width:16px;text-align:center}
.sb-foot{padding:.9rem 1.4rem;border-top:1px solid var(--bdr)}
/* Main */
.main{margin-left:var(--sw);flex:1;display:flex;flex-direction:column;min-height:100vh}
.topbar{background:var(--c2);border-bottom:1px solid var(--bdr);padding:0 1.5rem;height:58px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
.tb-title{font-family:'Rajdhani',sans-serif;font-size:1.25rem;color:#fff}
.pg{padding:1.5rem;flex:1}
/* Buttons */
.btn{display:inline-flex;align-items:center;gap:.45rem;padding:.5rem 1.1rem;border-radius:4px;font-family:'Rajdhani',sans-serif;font-weight:600;font-size:.92rem;letter-spacing:.5px;cursor:pointer;border:none;text-decoration:none;transition:all .2s}
.btn-primary{background:var(--neon);color:#000}.btn-primary:hover{background:var(--nd)}
.btn-outline{background:transparent;color:var(--neon);border:2px solid var(--neon)}.btn-outline:hover{background:var(--neon);color:#000}
.btn-danger{background:var(--red);color:#fff}.btn-danger:hover{opacity:.9}
.btn-amber{background:var(--amb);color:#000}.btn-amber:hover{opacity:.9}
.btn-ghost{background:rgba(255,255,255,.05);color:var(--txt);border:1px solid var(--bdr)}.btn-ghost:hover{border-color:var(--neon);color:var(--neon)}
.btn-sm{padding:.28rem .7rem;font-size:.8rem}
/* Cards */
.card{background:var(--card);border:1px solid var(--bdr);border-radius:8px;overflow:hidden}
.card-header{padding:.85rem 1.2rem;border-bottom:1px solid var(--bdr);display:flex;align-items:center;justify-content:space-between}
.card-body{padding:1.2rem}
.stat-card{background:var(--card);border:1px solid var(--bdr);border-radius:8px;padding:1.2rem 1.4rem}
.stat-val{font-family:'Rajdhani',sans-serif;font-size:2.2rem;font-weight:700;line-height:1}
.stat-label{color:var(--m);font-size:.82rem;margin-top:.25rem}
/* Forms */
.form-group{margin-bottom:1rem}
.form-label{display:block;margin-bottom:.32rem;font-weight:500;font-size:.85rem}
.form-control{width:100%;padding:.58rem .9rem;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.15);border-radius:4px;color:#fff;font-size:.88rem;transition:border-color .2s}
.form-control:focus{outline:none;border-color:var(--neon);box-shadow:0 0 0 3px rgba(57,255,20,.1)}
.form-control::placeholder{color:var(--m)}
select.form-control option{background:var(--c1);color:#fff}
textarea.form-control{resize:vertical;min-height:75px}
/* Alerts */
.alert{padding:.75rem 1rem;border-radius:6px;margin-bottom:1rem;display:flex;align-items:center;gap:.6rem;font-size:.88rem}
.alert-success{background:rgba(57,255,20,.1);border:1px solid rgba(57,255,20,.3);color:var(--neon)}
.alert-danger{background:rgba(255,71,87,.1);border:1px solid rgba(255,71,87,.3);color:var(--red)}
.alert-warning{background:rgba(255,165,2,.1);border:1px solid rgba(255,165,2,.3);color:var(--amb)}
/* Badges */
.badge{padding:.2rem .6rem;border-radius:20px;font-size:.7rem;font-weight:600;letter-spacing:.5px}
.badge-pending{background:rgba(255,165,2,.15);color:var(--amb);border:1px solid rgba(255,165,2,.3)}
.badge-confirmed{background:rgba(57,255,20,.1);color:var(--neon);border:1px solid rgba(57,255,20,.3)}
.badge-cancelled{background:rgba(255,71,87,.1);color:var(--red);border:1px solid rgba(255,71,87,.3)}
/* Table */
table{width:100%;border-collapse:collapse}
th{padding:.65rem .9rem;text-align:left;font-size:.75rem;letter-spacing:.5px;color:var(--m);border-bottom:1px solid var(--bdr);font-weight:500;text-transform:uppercase}
td{padding:.75rem .9rem;border-bottom:1px solid rgba(255,255,255,.05);font-size:.86rem;vertical-align:middle}
tr:last-child td{border-bottom:none}
tr:hover td{background:rgba(255,255,255,.02)}
/* Responsive */
@media(max-width:900px){.sb{transform:translateX(-100%)}.sb.open{transform:none}.main{margin-left:0}.mb{display:flex!important}}
</style>
@stack('styles')
</head>
<body>
<aside class="sb" id="sb">
    <div class="sb-brand">
        <a href="{{ route('admin.dashboard') }}">Indoor<span>Cricket</span></a>
        <small>CMS Dashboard</small>
    </div>
    <nav class="sb-nav">
        <div class="ns">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="na {{ request()->routeIs('admin.dashboard') ? 'act' : '' }}"><i class="fas fa-chart-pie"></i> Dashboard</a>
        <div class="ns">Bookings</div>
        <a href="{{ route('admin.bookings.index') }}" class="na {{ request()->routeIs('admin.bookings.*') && !request()->filled('status') ? 'act' : '' }}"><i class="fas fa-list"></i> All Bookings</a>
        <a href="{{ route('admin.bookings.index', ['status'=>'pending']) }}" class="na {{ request()->get('status')=='pending' ? 'act' : '' }}">
            <i class="fas fa-hourglass-half"></i> Pending
            @php $pc = \App\Models\Booking::pending()->count() @endphp
            @if($pc > 0)<span style="background:var(--amb);color:#000;border-radius:10px;padding:.1rem .45rem;font-size:.7rem;margin-left:auto">{{ $pc }}</span>@endif
        </a>
        <a href="{{ route('admin.bookings.index', ['status'=>'confirmed']) }}" class="na {{ request()->get('status')=='confirmed' ? 'act' : '' }}"><i class="fas fa-check-circle"></i> Confirmed</a>
        <div class="ns">Config</div>
        <a href="{{ route('admin.settings') }}" class="na {{ request()->routeIs('admin.settings*') ? 'act' : '' }}"><i class="fas fa-sliders-h"></i> Site Settings</a>
        <div class="ns">Website</div>
        <a href="{{ route('home') }}" class="na" target="_blank"><i class="fas fa-globe"></i> View Site</a>
    </nav>
    <div class="sb-foot">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" style="background:none;border:none;cursor:pointer;color:var(--red);font-size:.85rem;display:flex;align-items:center;gap:.45rem;font-family:'Inter',sans-serif">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <div style="display:flex;align-items:center;gap:1rem">
            <button onclick="document.getElementById('sb').classList.toggle('open')" class="mb" style="display:none;background:none;border:none;color:var(--txt);cursor:pointer;font-size:1.1rem"><i class="fas fa-bars"></i></button>
            <span class="tb-title">@yield('page_title','Dashboard')</span>
        </div>
        <span style="font-size:.85rem;color:var(--m)"><i class="fas fa-user-shield" style="color:var(--neon)"></i> {{ auth()->user()->name }}</span>
    </div>
    <div class="pg">
        @if(session('success'))<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
        @yield('content')
    </div>
</div>
@stack('scripts')
</body>
</html>
