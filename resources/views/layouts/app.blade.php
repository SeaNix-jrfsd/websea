<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#1E3A8A">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="WEBSEA">
<meta name="vapid-public-key" content="{{ config('services.vapid.public_key') }}">
<meta name="vapid-public-key" content="{{ config('services.vapid.public_key') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'WEBSEA')</title>
<link rel="manifest" href="/manifest.json">
<link rel="icon" href="/brand/websea-logo.jpg">
<link rel="apple-touch-icon" href="/brand/websea-logo.jpg">
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
<style>
:root{--deep:#1E3A8A;--blue:#2563EB;--gold:#F59E0B;--yellow:#FBBF24;--ink:#0F172A;--cloud:#F8FAFC;--mist:#E2E8F0;--mute:#64748B}
*{box-sizing:border-box;margin:0;padding:0}
html,body{font-family:'Instrument Sans',ui-sans-serif,system-ui,-apple-system,sans-serif;color:var(--ink);background:var(--cloud);-webkit-font-smoothing:antialiased}
body{min-height:100vh;padding:env(safe-area-inset-top) env(safe-area-inset-right) calc(76px + env(safe-area-inset-bottom)) env(safe-area-inset-left)}
a{color:inherit;text-decoration:none}
.top{padding:22px 20px 0;display:flex;align-items:center;gap:12px}
.top img{width:36px;height:36px;border-radius:9px;object-fit:cover;box-shadow:0 2px 8px rgba(30,58,138,.15)}
.top span{font-size:15px;font-weight:600;letter-spacing:.08em;color:var(--deep)}
.signout-btn{background:none;border:0;color:var(--blue);font:inherit;font-size:13px;cursor:pointer;margin-left:auto}
.wrap{max-width:640px;margin:0 auto;padding:0 20px}
.eyebrow{font-size:12px;font-weight:500;letter-spacing:.14em;text-transform:uppercase;color:var(--gold);margin-bottom:14px}
h1.page{font-size:28px;letter-spacing:-.01em;color:var(--deep);margin:22px 0 6px}
.sub{color:var(--mute);font-size:14px;line-height:1.5;margin-bottom:18px}
.thought{padding:34px 0 28px}
.thought .q{font-size:clamp(22px,5vw,30px);line-height:1.4;color:var(--deep);letter-spacing:-.01em}
.thought .q::before{content:"\201C";color:var(--gold)}
.thought .q::after{content:"\201D";color:var(--gold)}
.thought .by{margin-top:18px;font-size:14px;color:var(--mute)}
.thought .by b{color:var(--gold);font-weight:400;margin-right:6px}
.line{height:3px;max-width:60px;margin-top:18px;border-radius:2px;background:linear-gradient(90deg,var(--deep),var(--blue) 35%,var(--gold) 75%,var(--yellow))}
.sec{display:flex;justify-content:space-between;align-items:baseline;margin:10px 0 12px}
.sec h2{font-size:18px;color:var(--deep)}
.sec a{font-size:13px;color:var(--blue)}
.card{display:block;background:#fff;border:1px solid var(--mist);border-radius:16px;padding:16px 16px 14px;margin-bottom:12px}
.card.feat{background:var(--deep);color:#fff;border-color:var(--deep);padding:22px 20px}
.card .meta{font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--gold);margin-bottom:8px}
.card h3{font-size:18px;line-height:1.3;letter-spacing:-.01em;color:var(--deep)}
.card.feat h3{color:#fff;font-size:23px}
.card p{margin-top:8px;font-size:14px;line-height:1.5;color:var(--mute)}
.card.feat p{color:#CBD5E1}
.chips{display:flex;gap:8px;overflow-x:auto;padding:2px 0 14px;-webkit-overflow-scrolling:touch}
.chip{flex:none;padding:10px 16px;border-radius:999px;border:1px solid var(--mist);background:#fff;font-size:14px;color:var(--ink);min-height:44px;display:flex;align-items:center}
.chip.on{background:var(--deep);border-color:var(--deep);color:#fff;font-weight:600}
.empty{color:var(--mute);font-size:14px;padding:20px 0}
nav.tabs{position:fixed;left:0;right:0;bottom:0;background:rgba(255,255,255,.96);border-top:1px solid var(--mist);display:flex;padding-bottom:env(safe-area-inset-bottom);z-index:20}
nav.tabs a{flex:1;text-align:center;padding:12px 0 10px;font-size:12px;color:var(--mute);min-height:56px}
nav.tabs a.on{color:var(--deep);font-weight:600;box-shadow:inset 0 3px 0 var(--gold)}
nav.tabs span{display:block;font-size:18px;line-height:1.2}
.btn{display:inline-block;border:0;border-radius:12px;background:var(--blue);color:#fff;font:inherit;font-size:15px;padding:13px 20px;min-height:48px;cursor:pointer}
.btn[disabled]{opacity:.6}
.note{font-size:13px;color:var(--mute);line-height:1.5;margin-top:12px}
</style>
@stack('head')
</head>
<body>
<div class="top">
    <img src="/brand/websea-logo.jpg" alt="WEBSEA">
    <span>WEBSEA</span>

    @auth
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="signout-btn">Sign out</button>
    </form>
    @endauth
</div>
<div class="wrap">@yield('content')</div>

@auth
<nav class="tabs" aria-label="Main">
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}"><span>◐</span>Home</a>
  <a href="{{ route('magazine') }}" class="{{ request()->routeIs('magazine*') ? 'on' : '' }}"><span>▤</span>Magazine</a>
  <a href="{{ route('tasks.index') }}" class="{{ request()->routeIs('tasks*') ? 'on' : '' }}"><span>✓</span>Tasks</a>
  <a href="{{ route('settings') }}" class="{{ request()->routeIs('settings') ? 'on' : '' }}"><span>⚙</span>Settings</a>
</nav>
@endauth

<script>
if('serviceWorker' in navigator){window.addEventListener('load',function(){navigator.serviceWorker.register('/service-worker.js').catch(function(e){console.error('SW failed:',e)})})}
</script>
@stack('scripts')
</body>
</html>
