<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login – Indoor Cricket</title>
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--neon:#39ff14;--c1:#1a1a2e;--c2:#16213e;--card:#1e1e2e;--border:rgba(57,255,20,.2);--muted:#9099a2;--red:#ff4757}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',sans-serif;background:var(--c1);color:#e0e0e0;min-height:100vh;display:flex;align-items:center;justify-content:center;background-image:radial-gradient(ellipse at 20% 50%,rgba(57,255,20,.04),transparent 60%)}
.wrap{width:100%;max-width:420px;padding:1.5rem}
.logo{text-align:center;margin-bottom:2rem}
.logo h1{font-family:'Rajdhani',sans-serif;font-size:2.2rem;color:#fff}
.logo h1 span{color:var(--neon)}
.logo p{color:var(--muted);font-size:.85rem;margin-top:.3rem}
.box{background:var(--card);border:1px solid var(--border);border-radius:10px;padding:2rem}
.box h2{font-family:'Rajdhani',sans-serif;font-size:1.5rem;color:#fff;text-align:center;margin-bottom:1.5rem}
.fg{margin-bottom:1.2rem}
.lbl{display:block;margin-bottom:.4rem;font-weight:500;font-size:.9rem}
.inp{width:100%;padding:.65rem 1rem;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.15);border-radius:4px;color:#fff;font-size:.95rem;transition:border-color .2s}
.inp:focus{outline:none;border-color:var(--neon);box-shadow:0 0 0 3px rgba(57,255,20,.1)}
.inp::placeholder{color:var(--muted)}
.btn{width:100%;padding:.75rem;background:var(--neon);color:#000;border:none;border-radius:4px;font-family:'Rajdhani',sans-serif;font-size:1.1rem;font-weight:700;letter-spacing:1px;cursor:pointer;transition:all .2s;margin-top:.25rem;display:flex;align-items:center;justify-content:center;gap:.5rem}
.btn:hover{background:#2bc40f;transform:translateY(-1px)}
.err{padding:.75rem 1rem;border-radius:6px;margin-bottom:1rem;font-size:.88rem;background:rgba(255,71,87,.1);border:1px solid rgba(255,71,87,.3);color:var(--red);display:flex;align-items:center;gap:.5rem}
.back-link{text-align:center;margin-top:1.5rem;color:var(--muted);font-size:.85rem}
.back-link a{color:var(--neon);text-decoration:none}
.back-link a:hover{text-decoration:underline}
</style>
</head>
<body>
<div class="wrap">
    <div class="logo">
        <h1>Indoor<span>Cricket</span></h1>
        <p>Admin Portal</p>
    </div>
    <div class="box">
        <h2>Sign In</h2>
        @if($errors->any())
        <div class="err"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
        @endif
        @if(session('error'))
        <div class="err"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="fg">
                <label class="lbl">Email Address</label>
                <input type="email" name="email" class="inp" value="{{ old('email') }}" placeholder="admin@indoorcricket.com" required autofocus>
            </div>
            <div class="fg">
                <label class="lbl">Password</label>
                <input type="password" name="password" class="inp" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn"><i class="fas fa-sign-in-alt"></i> Login to Dashboard</button>
        </form>
    </div>
    <div class="back-link"><a href="{{ route('home') }}"><i class="fas fa-arrow-left"></i> Back to Website</a></div>
</div>
</body>
</html>
