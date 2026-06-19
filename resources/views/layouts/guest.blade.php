<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Hannibal') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        (function () {
            const stored = localStorage.getItem('cn-theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.dataset.theme = stored || (prefersDark ? 'dark' : 'light');
        })();
    </script>

    <style>
        :root {
            --cn-blue:        #0057C8;
            --cn-blue-dark:   #0046A3;
            --cn-blue-light:  #EAF7FF;
            --cn-teal:        #00C8B8;
            --cn-teal-dark:   #008F86;
            --cn-teal-light:  #E8FAF8;
            --cn-purple:      var(--cn-blue);
            --cn-purple-dark: var(--cn-blue-dark);
            --cn-purple-mid:  #42C8D5;
            --cn-purple-light:var(--cn-blue-light);
            --cn-sidebar-bg:  #123044;
            --cn-bg:          #F3FAFC;
            --cn-white:       #FFFFFF;
            --cn-text:        #123044;
            --cn-muted:       #6C8392;
            --cn-border:      #DDECF2;
            --cn-success:     var(--cn-teal-dark);
            --cn-danger:      #C75353;
            --cn-error:       var(--cn-danger);
        }

        html[data-theme="dark"] {
            --cn-blue:        #4BA3FF;
            --cn-blue-dark:   #2D7FCE;
            --cn-blue-light:  rgba(75,163,255,.14);
            --cn-teal:        #20D7C7;
            --cn-teal-dark:   #20D7C7;
            --cn-teal-light:  rgba(32,215,199,.12);
            --cn-purple:      var(--cn-blue);
            --cn-purple-dark: var(--cn-blue-dark);
            --cn-purple-mid:  #65D8E1;
            --cn-purple-light:var(--cn-blue-light);
            --cn-sidebar-bg:  #0D1F2B;
            --cn-bg:          #081721;
            --cn-white:       #102431;
            --cn-text:        #EAF7FB;
            --cn-muted:       #9FB7C3;
            --cn-border:      rgba(142,190,210,.18);
            --cn-success:     var(--cn-teal);
            --cn-danger:      #FF8F8F;
            --cn-error:       var(--cn-danger);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cn-bg);
            color: var(--cn-text);
            min-height: 100vh;
            display: flex;
        }

        /* ── Left hero ── */
        .cn-hero {
            display: none;
            flex-direction: column;
            justify-content: center;
            padding: 4rem 3.5rem;
            width: 50%;
            flex-shrink: 0;
            background: var(--cn-white);
            border-right: 1px solid var(--cn-border);
            position: relative;
            overflow: hidden;
        }

        @media (min-width: 1024px) { .cn-hero { display: flex; } }

        .cn-hero::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: var(--cn-purple-light);
            top: -120px; right: -120px;
            opacity: .5;
        }

        .cn-hero::after {
            content: '';
            position: absolute;
            width: 250px; height: 250px;
            border-radius: 50%;
            background: var(--cn-purple-light);
            bottom: -60px; left: -60px;
            opacity: .4;
        }

        .cn-hero-inner { position: relative; z-index: 1; max-width: 440px; }

        .cn-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 3rem;
        }

        .cn-brand-logo {
            width: 200px; height: 200px;
            border-radius: 16px;
            overflow: hidden;
            background: rgba(255,255,255,.08);
        }

        .cn-brand-logo img { width: 100%; height: 100%; object-fit: contain; }

        .cn-brand-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--cn-text);
        }

        .cn-brand-sub {
            font-size: .68rem;
            color: var(--cn-purple);
            text-transform: uppercase;
            letter-spacing: .12em;
            margin-top: 2px;
        }

        .cn-hero-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--cn-text);
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .cn-hero-title span {
            color: var(--cn-purple);
        }

        .cn-hero-sub {
            font-size: .9rem;
            color: var(--cn-muted);
            line-height: 1.7;
            margin-bottom: 2.5rem;
            font-weight: 400;
        }

        .cn-stats {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 1px;
            background: var(--cn-border);
            border: 1px solid var(--cn-border);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 2.5rem;
        }

        .cn-stat {
            background: var(--cn-white);
            padding: 1.1rem .875rem;
            text-align: center;
        }

        .cn-stat-num {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--cn-purple);
            line-height: 1;
        }

        .cn-stat-lbl {
            font-size: .65rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--cn-muted);
            margin-top: 4px;
        }

        .cn-features { display: flex; flex-direction: column; gap: 12px; }

        .cn-feature {
            display: flex; align-items: center; gap: 10px;
            font-size: .83rem; color: var(--cn-muted);
        }

        .cn-feature-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--cn-purple);
            flex-shrink: 0;
        }

        /* ── Right form panel ── */
        .cn-form-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.5rem;
        }

        .cn-form-wrap { width: 100%; max-width: 400px; }

        .cn-mobile-brand {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 2rem; justify-content: center;
        }
        @media (min-width: 1024px) { .cn-mobile-brand { display: none; } }

        /* ── Card ── */
        .cn-card {
            background: var(--cn-white);
            border: 1px solid var(--cn-border);
            border-radius: 18px;
            padding: 2.25rem 2rem;
            box-shadow: 0 8px 40px rgba(18,48,68,.08);
            animation: cardIn .5s cubic-bezier(.22,1,.36,1) both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .cn-card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--cn-text);
            margin-bottom: 4px;
        }

        .cn-card-sub {
            font-size: .82rem;
            color: var(--cn-muted);
            margin-bottom: 1.75rem;
        }

        /* Fields */
        .cn-field { margin-bottom: 1.1rem; }

        .cn-label {
            display: block;
            font-size: .75rem;
            font-weight: 500;
            color: var(--cn-muted);
            margin-bottom: 6px;
        }

        .cn-input {
            width: 100%;
            background: var(--cn-bg);
            border: 1px solid var(--cn-border);
            border-radius: 9px;
            padding: 10px 13px;
            font-family: 'Inter', sans-serif;
            font-size: .875rem;
            color: var(--cn-text);
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .cn-input::placeholder { color: #9AB0BC; }
        .cn-input:focus {
            border-color: var(--cn-purple);
            box-shadow: 0 0 0 3px rgba(0,200,184,.12);
            background: var(--cn-white);
        }
        .cn-input.error { border-color: var(--cn-danger); }

        .cn-error-msg { font-size: .75rem; color: var(--cn-danger); margin-top: 4px; }

        /* Check row */
        .cn-check-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem; font-size: .82rem;
        }

        .cn-check-label { display: flex; align-items: center; gap: 7px; color: var(--cn-muted); cursor: pointer; }
        .cn-check-label input[type="checkbox"] { accent-color: var(--cn-purple); width: 14px; height: 14px; }

        .cn-forgot { color: var(--cn-purple); font-size: .82rem; text-decoration: none; }
        .cn-forgot:hover { text-decoration: underline; }

        /* Button */
        .cn-btn-primary {
            width: 100%; padding: 11px;
            background: var(--cn-purple); border: none; border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: .9rem; font-weight: 600;
            color: #fff; cursor: pointer; transition: all .15s;
            box-shadow: 0 4px 16px rgba(0,87,200,.24);
        }
        .cn-btn-primary:hover { background: var(--cn-purple-dark); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(0,87,200,.3); }

        .cn-btn-secondary {
            width: 100%; padding: 10px; margin-top: 10px;
            background: transparent; border: 1px solid var(--cn-border);
            border-radius: 10px; font-family: 'Inter', sans-serif; font-size: .83rem;
            color: var(--cn-muted); cursor: pointer; text-align: center;
            text-decoration: none; display: block; transition: all .15s;
        }
        .cn-btn-secondary:hover { border-color: var(--cn-purple-mid); color: var(--cn-purple); background: var(--cn-purple-light); }

        /* Alert */
        .cn-alert {
            background: rgba(0,200,184,.08); border: 1px solid rgba(0,200,184,.2);
            border-radius: 9px; padding: 9px 13px; font-size: .82rem;
            color: var(--cn-teal-dark); margin-bottom: 1.25rem;
        }

        /* Vertical divider */
        .cn-panel-divider {
            display: none;
            width: 1px;
            background: var(--cn-border);
            flex-shrink: 0;
        }
        @media (min-width: 1024px) { .cn-panel-divider { display: none; } }
    </style>
</head>
<body>

<div class="cn-shell" style="display:flex;min-height:100vh;width:100%">

    <!-- Left hero -->
    <aside class="cn-hero">
        <div class="cn-hero-inner">

            <div class="cn-brand">
                <div class="cn-brand-logo">
                    <img src="{{ asset('images/curanet-logo.png') }}" alt="Hannibal">
                </div>
            </div>

            <h1 class="cn-hero-title">
                Smart clinic.<br>
                <span>Unified</span> management.
            </h1>

            <p class="cn-hero-sub">
                One platform for doctors, receptionists, pharmacists and administrators.
                Manage everything in real time.
            </p>

            <div class="cn-stats">
                <div class="cn-stat"><div class="cn-stat-num">4</div><div class="cn-stat-lbl">Roles</div></div>
                <div class="cn-stat"><div class="cn-stat-num">8+</div><div class="cn-stat-lbl">Modules</div></div>
                <div class="cn-stat"><div class="cn-stat-num">CNAM</div><div class="cn-stat-lbl">Ready</div></div>
            </div>

            <div class="cn-features">
                <div class="cn-feature"><span class="cn-feature-dot"></span>Role-based secure access control</div>
                <div class="cn-feature"><span class="cn-feature-dot"></span>Smart appointment management</div>
                <div class="cn-feature"><span class="cn-feature-dot"></span>CNAM bordereau generation</div>
                <div class="cn-feature"><span class="cn-feature-dot"></span>Pharmacy stock with alerts</div>
            </div>

        </div>
    </aside>

    <!-- Right form -->
    <main class="cn-form-panel">
        <div class="cn-form-wrap">

            <!-- Mobile brand -->
            <div class="cn-mobile-brand">
                <div style="width:40px;height:40px;border-radius:10px;overflow:hidden;background:var(--cn-purple-light)">
                    <img src="{{ asset('images/curanet-logo.png') }}" alt="Hannibal" style="width:100%;height:100%;object-fit:contain">
                </div>
                <span style="font-size:1.1rem;font-weight:700;color:var(--cn-text)">Hannibal</span>
            </div>

            {{ $slot }}

        </div>
    </main>
</div>

</body>
</html>
