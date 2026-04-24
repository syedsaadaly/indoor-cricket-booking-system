<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Indoor Cricket')</title>
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ── Design System ── */
:root{--neon:#39ff14;--neon-d:#2bc40f;--c1:#1a1a2e;--c2:#16213e;--c3:#0f3460;--card:#1e1e2e;--border:rgba(57,255,20,.2);--txt:#e0e0e0;--muted:#9099a2;--red:#ff4757;--amber:#ffa502}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Inter',sans-serif;background:var(--c1);color:var(--txt);min-height:100vh}
h1,h2,h3,h4,h5{font-family:'Rajdhani',sans-serif;font-weight:700}
a{color:inherit}

/* ── Navbar ── */
.navbar{position:fixed;top:0;left:0;right:0;z-index:1000;background:rgba(26,26,46,.97);backdrop-filter:blur(10px);border-bottom:1px solid var(--border);padding:0 2rem;display:flex;align-items:center;justify-content:space-between;height:64px}
.navbar-brand{font-family:'Rajdhani',sans-serif;font-size:1.6rem;font-weight:700;color:#fff;text-decoration:none}
.navbar-brand span{color:var(--neon)}
.nav-links{display:flex;gap:1.5rem;list-style:none;align-items:center}
.nav-links a{color:var(--txt);text-decoration:none;font-weight:500;font-size:.9rem;transition:color .2s}
.nav-links a:hover{color:var(--neon)}
.btn-nav{background:var(--neon)!important;color:#000!important;padding:.45rem 1.2rem!important;border-radius:4px;font-weight:700!important;font-family:'Rajdhani',sans-serif;font-size:1rem!important;transition:all .2s!important}
.btn-nav:hover{background:var(--neon-d)!important}
.hamburger{display:none;cursor:pointer;flex-direction:column;gap:5px}
.hamburger span{display:block;width:24px;height:2px;background:var(--txt)}

/* ── Buttons ── */
.btn{display:inline-flex;align-items:center;gap:.5rem;padding:.65rem 1.6rem;border-radius:4px;font-family:'Rajdhani',sans-serif;font-weight:600;font-size:1rem;letter-spacing:1px;cursor:pointer;border:none;text-decoration:none;transition:all .2s}
.btn-primary{background:var(--neon);color:#000}.btn-primary:hover{background:var(--neon-d);transform:translateY(-2px);box-shadow:0 8px 20px rgba(57,255,20,.3)}
.btn-outline{background:transparent;color:var(--neon);border:2px solid var(--neon)}.btn-outline:hover{background:var(--neon);color:#000}
.btn-danger{background:var(--red);color:#fff}.btn-danger:hover{background:#e84057}
.btn-amber{background:var(--amber);color:#000}.btn-amber:hover{background:#e89500}
.btn-sm{padding:.35rem .9rem;font-size:.85rem}

/* ── Cards ── */
.card{background:var(--card);border:1px solid var(--border);border-radius:8px;overflow:hidden}
.card-header{padding:1rem 1.5rem;border-bottom:1px solid var(--border)}
.card-body{padding:1.5rem}

/* ── Forms ── */
.form-group{margin-bottom:1.2rem}
.form-label{display:block;margin-bottom:.4rem;font-weight:500;font-size:.9rem}
.form-control{width:100%;padding:.65rem 1rem;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.15);border-radius:4px;color:#fff;font-size:.95rem;transition:border-color .2s}
.form-control:focus{outline:none;border-color:var(--neon);box-shadow:0 0 0 3px rgba(57,255,20,.1)}
.form-control::placeholder{color:var(--muted)}
.form-control.is-invalid{border-color:var(--red)}
.invalid-feedback{color:var(--red);font-size:.8rem;margin-top:.3rem;display:block}
select.form-control option{background:var(--c1);color:#fff}

/* ── Alerts ── */
.alert{padding:1rem 1.2rem;border-radius:6px;margin-bottom:1rem;display:flex;align-items:center;gap:.75rem}
.alert-success{background:rgba(57,255,20,.1);border:1px solid rgba(57,255,20,.3);color:var(--neon)}
.alert-danger{background:rgba(255,71,87,.1);border:1px solid rgba(255,71,87,.3);color:var(--red)}
.alert-warning{background:rgba(255,165,2,.1);border:1px solid rgba(255,165,2,.3);color:var(--amber)}
.alert-info{background:rgba(15,52,96,.5);border:1px solid var(--border);color:var(--txt)}

/* ── Layout ── */
.section{padding:5rem 0}
.container{max-width:1200px;margin:0 auto;padding:0 1.5rem}
.section-title{font-size:2.5rem;color:#fff;margin-bottom:1rem}
.section-title span{color:var(--neon)}
.section-subtitle{color:var(--muted);font-size:1.05rem}
.divider{width:60px;height:3px;background:var(--neon);margin:1rem 0 2rem}

/* ── Badges ── */
.badge{padding:.25rem .7rem;border-radius:20px;font-size:.75rem;font-weight:600;letter-spacing:.5px}
.badge-pending{background:rgba(255,165,2,.15);color:var(--amber);border:1px solid rgba(255,165,2,.3)}
.badge-confirmed{background:rgba(57,255,20,.1);color:var(--neon);border:1px solid rgba(57,255,20,.3)}
.badge-cancelled{background:rgba(255,71,87,.1);color:var(--red);border:1px solid rgba(255,71,87,.3)}

/* ── Footer ── */
footer{background:var(--c2);border-top:1px solid var(--border);padding:3rem 0 1.5rem}
.footer-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:2rem;margin-bottom:2rem}
.footer-title{font-size:1.1rem;color:var(--neon);margin-bottom:1rem}
.footer-links{list-style:none}
.footer-links li{margin-bottom:.5rem}
.footer-links a{color:var(--muted);text-decoration:none;font-size:.9rem;transition:color .2s}
.footer-links a:hover{color:var(--neon)}
.footer-bottom{border-top:1px solid var(--border);padding-top:1.5rem;text-align:center;color:var(--muted);font-size:.85rem}

/* ── Floating Social ── */
.social-float{position:fixed;right:1.2rem;bottom:5rem;z-index:999;display:flex;flex-direction:column;gap:.6rem}
.social-float a{width:48px;height:48px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.2rem;text-decoration:none;transition:all .3s;box-shadow:0 4px 15px rgba(0,0,0,.3)}
.social-float .wa{background:#25d366;color:#fff}
.social-float .ig{background:linear-gradient(135deg,#405de6,#5851db,#833ab4,#c13584,#e1306c,#fd1d1d);color:#fff}
.social-float .fb{background:#1877f2;color:#fff}
.social-float a:hover{transform:scale(1.15)}

/* ── Responsive ── */
@media(max-width:768px){
.nav-links{display:none;position:fixed;top:64px;left:0;right:0;background:var(--c2);flex-direction:column;padding:1rem;border-bottom:1px solid var(--border);gap:.5rem}
.nav-links.open{display:flex}
.hamburger{display:flex}
.section{padding:3rem 0}
.section-title{font-size:1.8rem}
}
</style>
@stack('styles')
</head>
<body>
<nav class="navbar">
    <a href="{{ route('home') }}" class="navbar-brand">Indoor<span>Cricket</span></a>
    <ul class="nav-links" id="navMenu">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('home') }}#about">About</a></li>
        <li><a href="{{ route('home') }}#how-it-works">How it Works</a></li>
        <li><a href="{{ route('contact') }}">Contact</a></li>
        <li><a href="{{ route('booking.index') }}" class="btn-nav">Book Now</a></li>
    </ul>
    <div class="hamburger" onclick="document.getElementById('navMenu').classList.toggle('open')">
        <span></span><span></span><span></span>
    </div>
</nav>

<main style="margin-top:64px">@yield('content')</main>

<footer>
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-title">Indoor Cricket</div>
                <p style="color:var(--muted);font-size:.9rem;line-height:1.6">{{ \App\Models\Setting::get('tagline','Book Your Slot. Play Your Game.') }}</p>
            </div>
            <div>
                <div class="footer-title">Quick Links</div>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('booking.index') }}">Book a Slot</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-title">Contact</div>
                <ul class="footer-links">
                    <li><a href="tel:{{ \App\Models\Setting::get('phone') }}">{{ \App\Models\Setting::get('phone','+92 300 0000000') }}</a></li>
                    <li><a href="mailto:{{ \App\Models\Setting::get('email') }}">{{ \App\Models\Setting::get('email','info@indoorcricket.com') }}</a></li>
                    <li style="color:var(--muted);font-size:.85rem">{{ \App\Models\Setting::get('address') }}</li>
                </ul>
            </div>
            <div>
                <div class="footer-title">Follow Us</div>
                <div style="display:flex;gap:.75rem;margin-top:.5rem">
                    @if(\App\Models\Setting::get('whatsapp'))<a href="{{ \App\Models\Setting::get('whatsapp') }}" target="_blank" rel="noopener" style="color:#25d366;font-size:1.5rem"><i class="fab fa-whatsapp"></i></a>@endif
                    @if(\App\Models\Setting::get('instagram'))<a href="{{ \App\Models\Setting::get('instagram') }}" target="_blank" rel="noopener" style="color:#e1306c;font-size:1.5rem"><i class="fab fa-instagram"></i></a>@endif
                    @if(\App\Models\Setting::get('facebook'))<a href="{{ \App\Models\Setting::get('facebook') }}" target="_blank" rel="noopener" style="color:#1877f2;font-size:1.5rem"><i class="fab fa-facebook"></i></a>@endif
                </div>
                <p style="color:var(--muted);font-size:.85rem;margin-top:.75rem"><i class="fas fa-clock" style="color:var(--neon)"></i> {{ \App\Models\Setting::get('working_hours','9:00 AM – 11:00 PM') }}</p>
            </div>
        </div>
        <div class="footer-bottom">&copy; {{ date('Y') }} Indoor Cricket. All rights reserved.</div>
    </div>
</footer>

<div class="social-float">
    @if(\App\Models\Setting::get('whatsapp'))<a href="{{ \App\Models\Setting::get('whatsapp') }}" target="_blank" rel="noopener" class="wa" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>@endif
    @if(\App\Models\Setting::get('instagram'))<a href="{{ \App\Models\Setting::get('instagram') }}" target="_blank" rel="noopener" class="ig" title="Instagram"><i class="fab fa-instagram"></i></a>@endif
    @if(\App\Models\Setting::get('facebook'))<a href="{{ \App\Models\Setting::get('facebook') }}" target="_blank" rel="noopener" class="fb" title="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
</div>
@stack('scripts')
</body>
</html>
