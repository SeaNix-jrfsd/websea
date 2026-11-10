@extends('layouts.app')
@section('title', 'Settings · WEBSEA')
@section('content')
<style>
.settings-account{margin-top:30px;padding:18px;border:1px solid var(--mist);border-radius:16px;background:#fff}
.settings-account h2{color:var(--deep);font-size:17px}
.settings-account p{margin:6px 0 15px;color:var(--mute);font-size:13px;line-height:1.5}
.settings-account form{margin:0}
.settings-signout{min-height:42px;padding:10px 15px;border:1px solid #e6c6c2;border-radius:10px;background:#fff;color:#9b3f36;font:inherit;font-size:13px;font-weight:600;cursor:pointer}
.settings-signout:hover{background:#fff7f6}
</style>
<h1 class="page">Settings</h1>
<p class="sub">Daily thoughts arrive each morning and evening.</p>

<button id="notify-toggle" class="btn" hidden>Enable daily thoughts</button>
<p id="notify-status" class="note" hidden></p>
<p class="note">Choosing your own times and topics is planned, not available yet.</p>
<p class="note"><a href="{{ route('diagnostics') }}" style="color:var(--blue)">Notification diagnostics</a></p>

<section class="settings-account" aria-labelledby="account-heading">
    <h2 id="account-heading">Account</h2>
    <p>Sign out of your WEBSEA account on this device.</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="settings-signout">Sign out</button>
    </form>
</section>
@endsection
@push('scripts')
<script>
const btn = document.getElementById('notify-toggle');
const statusEl = document.getElementById('notify-status');
const vapid = document.querySelector('meta[name="vapid-public-key"]').content;
const NOT_SUPPORTED = 'Push notifications are not supported in this browser tab. Please ensure the app is installed to the Home Screen.';

function say(m){ statusEl.textContent = m; statusEl.hidden = false; }
function withTimeout(p, ms, msg){
  return Promise.race([p, new Promise((_, rej) => setTimeout(() => rej(new Error(msg)), ms))]);
}
function supported(){
  return typeof window.Notification !== 'undefined'
    && typeof window.Notification.requestPermission === 'function'
    && 'serviceWorker' in navigator
    && 'PushManager' in window;
}
function b64(s){
  const p = '='.repeat((4 - s.length % 4) % 4);
  const raw = atob((s + p).replace(/-/g, '+').replace(/_/g, '/'));
  return Uint8Array.from(raw, c => c.charCodeAt(0));
}
function askPermission(){
  // Older Safari uses a callback instead of a promise.
  return new Promise(resolve => {
    const r = window.Notification.requestPermission(resolve);
    if (r && typeof r.then === 'function') r.then(resolve);
  });
}

async function check(){
  if(!supported()){ btn.hidden = true; say(NOT_SUPPORTED); return; }
  const standalone = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
  if(!standalone){ say('For daily thoughts, open WEBSEA from your Home Screen.'); return; }
  if(window.Notification.permission === 'denied'){ say('Notifications are blocked. Enable them in iOS Settings → WEBSEA.'); return; }
  if(window.Notification.permission === 'granted'){
    try{
      const reg = await withTimeout(navigator.serviceWorker.ready, 8000, 'The service worker is not ready. Open diagnostics below.');
      if(await reg.pushManager.getSubscription()){ say('Daily thoughts are on.'); return; }
      btn.textContent = 'Subscribe to daily thoughts';
    }catch(e){ say(e.message); return; }
  }
  btn.hidden = false;
}

async function subscribe(){
  if(!supported()){ say(NOT_SUPPORTED); return; }
  try{
    btn.textContent = 'Enabling…'; btn.disabled = true;

    // 1. Permission first, straight from the tap.
    const permission = await askPermission();
    if(permission !== 'granted'){
      say('Permission not granted.'); btn.textContent = 'Enable daily thoughts'; btn.disabled = false; return;
    }

    // 2. Service worker (with a timeout so this can never hang forever).
    const reg = await withTimeout(navigator.serviceWorker.ready, 10000,
      'The service worker did not become ready. Open diagnostics below and reset it.');

    // 3. Subscribe with the browser.
    const sub = await withTimeout(
      reg.pushManager.subscribe({userVisibleOnly: true, applicationServerKey: b64(vapid)}),
      15000, 'The browser did not return a push subscription in time.');

    // 4. Save on the server.
    const enc = k => btoa(String.fromCharCode.apply(null, new Uint8Array(sub.getKey(k))));
    const res = await fetch('/push/subscribe', {
      method: 'POST',
      headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'},
      body: JSON.stringify({endpoint: sub.endpoint, keys: {p256dh: enc('p256dh'), auth: enc('auth')}, contentEncoding: 'aes128gcm', deviceLabel: 'iPhone'})
    });
    if(!res.ok) throw new Error('Server rejected the subscription (' + res.status + ').');

    btn.hidden = true; say('Daily thoughts are on.');
  }catch(e){
    console.error(e);
    say('Could not enable: ' + e.message);
    btn.textContent = 'Enable daily thoughts'; btn.disabled = false;
  }
}

btn.addEventListener('click', subscribe);
window.addEventListener('load', check);
</script>
@endpush
