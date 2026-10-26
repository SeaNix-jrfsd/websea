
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

    <title>WEBSEA</title>
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" href="/brand/websea-logo.jpg">
    <link rel="apple-touch-icon" href="/brand/websea-logo.jpg">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <style>
        :root {
            --websea-deep:    #1E3A8A;
            --websea-blue:    #2563EB;
            --websea-sky:     #3B82F6;
            --websea-gold:    #F59E0B;
            --websea-amber:   #EA8C1F;
            --websea-yellow:  #FBBF24;
            --websea-ink:     #0F172A;
            --websea-cloud:   #F8FAFC;
            --websea-mist:    #E2E8F0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            color: var(--websea-ink);
            background: var(--websea-cloud);
            -webkit-font-smoothing: antialiased;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: env(safe-area-inset-top) env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left);
        }

        header {
            padding: 24px 20px 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        header img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(30, 58, 138, 0.15);
        }

        header .wordmark {
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.08em;
            color: var(--websea-deep);
        }

        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 20px 40px;
        }

        .thought {
            max-width: 560px;
            width: 100%;
            text-align: left;
        }

        .thought .label {
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--websea-gold);
            margin-bottom: 20px;
        }

        .thought .body {
            font-size: clamp(22px, 5vw, 30px);
            line-height: 1.4;
            font-weight: 400;
            color: var(--websea-deep);
            letter-spacing: -0.01em;
        }

        .thought .body::before {
            content: "\201C";
            color: var(--websea-gold);
            font-size: 1.2em;
            line-height: 0;
            vertical-align: -0.2em;
            margin-right: 4px;
        }

        .thought .body::after {
            content: "\201D";
            color: var(--websea-gold);
            font-size: 1.2em;
            line-height: 0;
            vertical-align: -0.2em;
            margin-left: 4px;
        }

        .thought .attribution {
            margin-top: 24px;
            font-size: 14px;
            color: #64748B;
            letter-spacing: 0.02em;
        }

        .thought .attribution .dash {
            color: var(--websea-gold);
            margin-right: 6px;
        }

        footer {
            padding: 20px 20px 28px;
            text-align: center;
        }

        footer .tagline {
            font-size: 12px;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--websea-deep);
            opacity: 0.55;
        }

        footer .notify-link {
            display: inline-block;
            margin-top: 18px;
            font-size: 13px;
            color: var(--websea-blue);
            text-decoration: none;
            border-bottom: 1px solid rgba(37, 99, 235, 0.25);
            padding-bottom: 1px;
            cursor: pointer;
            background: none;
            border-top: none;
            border-left: none;
            border-right: none;
            font-family: inherit;
        }

        footer .notify-link:hover {
            border-bottom-color: var(--websea-blue);
        }

        footer .notify-link.hidden {
            display: none;
        }

        footer .notify-status {
            margin-top: 18px;
            font-size: 12px;
            color: #94A3B8;
            letter-spacing: 0.02em;
        }

        footer .notify-status.hidden {
            display: none;
        }

        .gradient-line {
            height: 3px;
            background: linear-gradient(90deg,
                var(--websea-deep) 0%,
                var(--websea-blue) 35%,
                var(--websea-gold) 75%,
                var(--websea-yellow) 100%);
            border-radius: 2px;
            max-width: 60px;
            margin: 20px 0 0;
        }
    </style>
</head>
<body>
    <header>
        <img src="/brand/websea-logo.jpg" alt="WEBSEA">
        <span class="wordmark">WEBSEA</span>
    </header>

    <main>
        <div class="thought">
            <div class="label">Today</div>

            <div class="body">You don't need to understand the entire journey before taking the next step.</div>

            <div class="attribution">
                <span class="dash">—</span> WEBSEA Original
            </div>

            <div class="gradient-line"></div>
        </div>
    </main>

    <footer>
        <div class="tagline">Feed Your Mind. Find Your Direction.</div>

        <button id="notify-toggle" class="notify-link hidden">
            Enable daily thoughts
        </button>

        <p id="notify-status" class="notify-status hidden"></p>
    </footer>

    <script>
        // ---------- Service Worker registration ----------
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/service-worker.js')
                    .then((reg) => console.log('WEBSEA SW registered:', reg.scope))
                    .catch((err) => console.error('SW failed:', err));
            });
        }

        // ---------- Push notification setup ----------
        const notifyBtn = document.getElementById('notify-toggle');
        const statusEl = document.getElementById('notify-status');
        const vapidPublicKey = document.querySelector('meta[name="vapid-public-key"]').content;

        function showStatus(message) {
            statusEl.textContent = message;
            statusEl.classList.remove('hidden');
        }

        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding)
                .replace(/\-/g, '+')
                .replace(/_/g, '/');
            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);
            for (let i = 0; i < rawData.length; ++i) {
                outputArray[i] = rawData.charCodeAt(i);
            }
            return outputArray;
        }

        async function checkNotificationState() {
            // If browser doesn't support notifications, hide everything
            if (!('Notification' in window) || !('serviceWorker' in navigator)) {
                return;
            }

            // iOS PWA check: if we're not in standalone mode (installed app), don't show button.
            // On iOS, notification permission only works from an installed PWA.
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches
                                 || window.navigator.standalone === true;

            if (!isStandalone) {
                showStatus('For daily thoughts, open WEBSEA from your Home Screen.');
                return;
            }

            const permission = Notification.permission;

            if (permission === 'denied') {
                showStatus('Notifications are blocked. Enable them in iOS Settings → WEBSEA.');
                return;
            }

            if (permission === 'granted') {
                // Already granted. Check if there's an active subscription.
                const reg = await navigator.serviceWorker.ready;
                const existing = await reg.pushManager.getSubscription();

                if (existing) {
                    showStatus('Daily thoughts are on.');
                    return;
                }

                // Permission granted but no subscription — let them subscribe
                notifyBtn.textContent = 'Subscribe to daily thoughts';
                notifyBtn.classList.remove('hidden');
                return;
            }

            // permission === 'default' — show the button
            notifyBtn.classList.remove('hidden');
        }

        async function subscribeToPush() {
            try {
                notifyBtn.textContent = 'Enabling…';
                notifyBtn.disabled = true;

                const permission = await Notification.requestPermission();
                if (permission !== 'granted') {
                    showStatus('Permission not granted.');
                    notifyBtn.textContent = 'Enable daily thoughts';
                    notifyBtn.disabled = false;
                    return;
                }

                const reg = await navigator.serviceWorker.ready;

                const subscription = await reg.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(vapidPublicKey),
                });

                const payload = {
                    endpoint: subscription.endpoint,
                    keys: {
                        p256dh: btoa(String.fromCharCode.apply(null,
                            new Uint8Array(subscription.getKey('p256dh')))),
                        auth: btoa(String.fromCharCode.apply(null,
                            new Uint8Array(subscription.getKey('auth')))),
                    },
                    contentEncoding: 'aes128gcm',
                    deviceLabel: 'iPhone',
                };

                const response = await fetch('/push/subscribe', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                if (!response.ok) {
                    throw new Error('Server rejected subscription: ' + response.status);
                }

                notifyBtn.classList.add('hidden');
                showStatus('Daily thoughts are on.');
            } catch (err) {
                console.error('Subscribe failed:', err);
                showStatus('Could not enable: ' + err.message);
                notifyBtn.textContent = 'Enable daily thoughts';
                notifyBtn.disabled = false;
            }
        }

        notifyBtn.addEventListener('click', subscribeToPush);

        // Run the state check once the page is loaded
        window.addEventListener('load', checkNotificationState);
    </script>
</body>
</html>
