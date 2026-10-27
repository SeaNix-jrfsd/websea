@extends('layouts.app')
@section('title', 'Settings · WEBSEA')
@section('content')
<h1 class="page">Settings</h1>
<p class="sub">Daily thoughts arrive each morning and evening.</p>

<button id="notify-toggle" class="btn" hidden>Enable daily thoughts</button>
<p id="notify-status" class="note" hidden></p>
<p class="note">Choosing your own times and topics is planned, not available yet.</p>
@endsection
@push('scripts')
<script>
const btn = document.getElementById('notify-toggle');
const statusEl = document.getElementById('notify-status');
const vapid = document.querySelector('meta[name="vapid-public-key"]').content;

function say(m){ statusEl.textContent = m; statusEl.hidden = false; }
function b64(s){
  const p = '='.repeat((4 - s.length % 4) % 4);
  const raw = atob((s + p).replace(/-/g, '+').replace(/_/g, '/'));
  return Uint8Array.from(raw, c => c.charCodeAt(0));
}

async function check(){
  if(!('Notification' in window) || !('serviceWorker' in navigator)){ say('This browser does not support notifications.'); return; }
  const standalone = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
  if(!standalone){ say('For daily thoughts, open WEBSEA from your Home Screen.'); return; }
  if(window.Notification.permission === 'denied'){ say('Notifications are blocked. Enable them in iOS Settings → WEBSEA.'); return; }
  if(window.Notification.permission === 'granted'){
    const reg = await navigator.serviceWorker.ready;
    if(await reg.pushManager.getSubscription()){ say('Daily thoughts are on.'); return; }
    btn.textContent = 'Subscribe to daily thoughts';
  }
  btn.hidden = false;
}

async function subscribe(){
  try{
    btn.textContent = 'Enabling…'; btn.disabled = true;

    // 1. Ask for permission FIRST
    const permission = await window.Notification.requestPermission();
    if(permission !== 'granted'){
      say('Permission not granted.'); btn.textContent = 'Enable daily thoughts'; btn.disabled = false; return;
    }

    // 2. Wait for Service Worker to be ready
    const reg = await navigator.serviceWorker.ready;

    // 3. Subscribe
    const sub = await reg.pushManager.subscribe({userVisibleOnly: true, applicationServerKey: b64(vapid)});
    const enc = k => btoa(String.fromCharCode.apply(null, new Uint8Array(sub.getKey(k))));
    const res = await fetch('/push/subscribe', {
      method: 'POST',
      headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json'},
      body: JSON.stringify({endpoint: sub.endpoint, keys: {p256dh: enc('p256dh'), auth: enc('auth')}, contentEncoding: 'aes128gcm', deviceLabel: 'iPhone'})
    });
    if(!res.ok) throw new Error('Server rejected subscription: ' + res.status);
    btn.hidden = true; say('Daily thoughts are on.');
  }catch(e){
    console.error(e); say('Could not enable: ' + e.message);
    btn.textContent = 'Enable daily thoughts'; btn.disabled = false;
  }
}

btn.addEventListener('click', subscribe);
window.addEventListener('load', check);
</script>
@endpush
