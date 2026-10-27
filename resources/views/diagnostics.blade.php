@extends('layouts.app')
@section('title', 'Diagnostics · WEBSEA')
@push('head')
<style>
.dg{list-style:none;margin:8px 0 18px}
.dg li{display:flex;gap:10px;padding:10px 0;border-bottom:1px solid var(--mist);font-size:14px;line-height:1.4}
.dg .k{flex:1;color:var(--ink)}
.dg .v{flex:1;text-align:right;color:var(--mute);word-break:break-word}
.ok{color:#047857!important}.bad{color:#B91C1C!important}.warn{color:#B45309!important}
.btn.alt{background:#fff;color:var(--deep);border:1px solid var(--deep)}
.acts{display:flex;gap:10px;flex-wrap:wrap}
</style>
@endpush
@section('content')
<h1 class="page">Diagnostics</h1>
<p class="sub">Shows where notifications fail on this device. Open it from the Home Screen app on your iPhone.</p>

<ul class="dg" id="rows"></ul>

<div class="acts">
  <button class="btn" id="recheck">Run checks again</button>
  <button class="btn alt" id="test">Send test push</button>
  <button class="btn alt" id="reset">Reset service worker &amp; cache</button>
</div>
<p class="note" id="msg"></p>
@endsection
@push('scripts')
<script>
const rowsEl = document.getElementById('rows');
const msg = document.getElementById('msg');
const CSRF = '{{ csrf_token() }}';
let currentEndpoint = null;

function row(label, value, cls){
  const li = document.createElement('li');
  const k = document.createElement('span'); k.className = 'k'; k.textContent = label;
  const v = document.createElement('span'); v.className = 'v ' + (cls || ''); v.textContent = value;
  li.append(k, v); rowsEl.append(li);
}
const yn = (b) => b ? ['Yes', 'ok'] : ['No', 'bad'];
const timeout = (p, ms) => Promise.race([p, new Promise(r => setTimeout(() => r('__timeout'), ms))]);

async function run(){
  rowsEl.innerHTML = ''; msg.textContent = ''; currentEndpoint = null;

  row('Page address', location.origin);
  row('Secure (https)', ...yn(window.isSecureContext));

  const standalone = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
  row('Opened from Home Screen (standalone)', ...yn(standalone));
  if(!standalone) row('Hint', 'Open WEBSEA from its Home Screen icon, not from Safari or Chrome.', 'warn');

  const hasN = typeof window.Notification !== 'undefined';
  row('window.Notification available', ...yn(hasN));
  row('Notification permission', hasN ? window.Notification.permission : 'n/a',
      hasN && window.Notification.permission === 'granted' ? 'ok' : 'warn');
  row('Service workers supported', ...yn('serviceWorker' in navigator));
  row('PushManager available', ...yn('PushManager' in window));

  // Manifest: iOS only treats the page as an installable web app if this is valid.
  try{
    const r = await fetch('/manifest.json', {cache: 'no-store'});
    const j = await r.json();
    row('Manifest loads', r.ok ? 'Yes (' + r.status + ')' : 'No (' + r.status + ')', r.ok ? 'ok' : 'bad');
    row('Manifest display mode', j.display || 'missing', j.display === 'standalone' ? 'ok' : 'bad');
    row('Manifest start_url', j.start_url || 'missing');
    row('Manifest icons', (j.icons && j.icons.length) ? j.icons.length + ' found' : 'none', (j.icons && j.icons.length) ? 'ok' : 'bad');
  }catch(e){ row('Manifest', 'Could not load or parse: ' + e.message, 'bad'); }

  if('serviceWorker' in navigator){
    const regs = await navigator.serviceWorker.getRegistrations();
    row('Service worker registrations', String(regs.length), regs.length ? 'ok' : 'bad');
    regs.forEach(r => {
      const st = r.active ? 'active' : r.waiting ? 'waiting' : r.installing ? 'installing' : 'unknown';
      row('  scope ' + r.scope.replace(location.origin, ''), st, st === 'active' ? 'ok' : 'warn');
    });
    row('Page controlled by worker', ...yn(!!navigator.serviceWorker.controller));

    const ready = await timeout(navigator.serviceWorker.ready, 5000);
    if(ready === '__timeout'){
      row('Service worker ready', 'Never became ready (this is what freezes “Enabling…”)', 'bad');
    }else{
      row('Service worker ready', 'Yes', 'ok');
      const sub = await ready.pushManager.getSubscription();
      row('Browser has a push subscription', ...yn(!!sub));
      if(sub){
        currentEndpoint = sub.endpoint;
        row('Push service', new URL(sub.endpoint).host);
        try{
          const res = await fetch('/diagnostics/status', {method: 'POST',
            headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF},
            body: JSON.stringify({endpoint: sub.endpoint})});
          const j = await res.json();
          row('Stored on the server', ...yn(j.stored));
          row('Total subscriptions on server', String(j.total_subscriptions));
        }catch(e){ row('Server check', 'Failed: ' + e.message, 'bad'); }
      }
    }
  }
}

document.getElementById('recheck').addEventListener('click', run);

document.getElementById('test').addEventListener('click', async () => {
  if(!currentEndpoint){ msg.textContent = 'No subscription on this device yet. Enable daily thoughts in Settings first.'; return; }
  msg.textContent = 'Sending…';
  try{
    const res = await fetch('/diagnostics/test', {method: 'POST',
      headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF},
      body: JSON.stringify({endpoint: currentEndpoint})});
    const j = await res.json();
    msg.textContent = j.sent ? 'Sent. It should arrive in a few seconds.' : 'Not sent: ' + (j.reason || 'the push service rejected it. Check storage/logs/laravel.log.');
  }catch(e){ msg.textContent = 'Request failed: ' + e.message; }
});

document.getElementById('reset').addEventListener('click', async () => {
  if(!confirm('This removes the service worker and cached pages on this device. Continue?')) return;
  const regs = await navigator.serviceWorker.getRegistrations();
  for(const r of regs){
    const sub = await r.pushManager.getSubscription();
    if(sub) await sub.unsubscribe();
    await r.unregister();
  }
  for(const k of await caches.keys()) await caches.delete(k);
  msg.textContent = 'Reset done. Close the app fully, reopen it from the Home Screen, then enable daily thoughts in Settings.';
});

window.addEventListener('load', run);
</script>
@endpush
