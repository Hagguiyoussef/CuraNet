<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — {{ Auth::user()->clinic?->displayName() ?? config('app.name', 'Hannibal') }}</title>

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
            --cn-blue:         #0057C8;
            --cn-blue-dark:    #0046A3;
            --cn-blue-light:   #EAF7FF;
            --cn-teal:         #00C8B8;
            --cn-teal-dark:    #008F86;
            --cn-teal-light:   #E8FAF8;
            --cn-brand-blue:   var(--cn-blue);
            --cn-brand-teal:   var(--cn-teal);
            --cn-brand-blue-soft: rgba(0,87,200,.1);
            --cn-brand-teal-soft: rgba(0,200,184,.12);
            --cn-purple:       var(--cn-blue);
            --cn-purple-dark:  var(--cn-blue-dark);
            --cn-purple-light: var(--cn-blue-light);
            --cn-purple-mid:   #42C8D5;
            --cn-sidebar-bg:   #FFFFFF;
            --cn-sidebar-dark: #F7FCFD;
            --cn-bg:           #F3FAFC;
            --cn-white:        #FFFFFF;
            --cn-text:         #123044;
            --cn-muted:        #6C8392;
            --cn-border:       #DDECF2;
            --cn-success:      var(--cn-teal-dark);
            --cn-warning:      #0F8FB3;
            --cn-danger:       #C75353;
            --cn-error:        var(--cn-danger);
            --cn-info:         #0C75D6;
            --cn-sidebar-w:    240px;
        }

        html[data-theme="dark"] {
            --cn-blue:         #4BA3FF;
            --cn-blue-dark:    #2D7FCE;
            --cn-blue-light:   rgba(75,163,255,.14);
            --cn-teal:         #20D7C7;
            --cn-teal-dark:    #20D7C7;
            --cn-teal-light:   rgba(32,215,199,.12);
            --cn-brand-blue:   var(--cn-blue);
            --cn-brand-teal:   var(--cn-teal);
            --cn-brand-blue-soft: rgba(75,163,255,.14);
            --cn-brand-teal-soft: rgba(32,215,199,.14);
            --cn-purple:       var(--cn-blue);
            --cn-purple-dark:  var(--cn-blue-dark);
            --cn-purple-light: var(--cn-blue-light);
            --cn-purple-mid:   #65D8E1;
            --cn-sidebar-bg:   #0D1F2B;
            --cn-sidebar-dark: #122B3A;
            --cn-bg:           #081721;
            --cn-white:        #102431;
            --cn-text:         #EAF7FB;
            --cn-muted:        #9FB7C3;
            --cn-border:       rgba(142,190,210,.18);
            --cn-success:      var(--cn-teal);
            --cn-warning:      #67D7F5;
            --cn-danger:       #FF8F8F;
            --cn-error:        var(--cn-danger);
            --cn-info:         var(--cn-blue);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cn-bg);
            color: var(--cn-text);
            min-height: 100vh;
            display: flex;
            font-size: 14px;
        }

        body, .cn-sidebar, .cn-topbar, .cn-card, .cn-stat-card, .cn-table-card, .cn-filters, .cn-input, .cn-sel, .cn-search, .cn-select {
            transition: background-color .2s, color .2s, border-color .2s, box-shadow .2s;
        }

        /* ── Sidebar ── */
        .cn-sidebar {
            width: var(--cn-sidebar-w);
            min-height: 100vh;
            background: var(--cn-sidebar-bg);
            border-right: 1px solid var(--cn-border);
            box-shadow: 8px 0 30px rgba(18,48,68,.05);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        /* Brand */
        .cn-brand {
            padding: 1.5rem 1.25rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid var(--cn-border);
        }

        .cn-brand-logo {
            width: 36px; height: 36px;
            border-radius: 10px;
            overflow: hidden;
            flex-shrink: 0;
            background: var(--cn-purple-light);
        }

        .cn-brand-logo img { width: 100%; height: 100%; object-fit: contain; }

        .cn-brand-name {
            font-size: .95rem;
            font-weight: 700;
            color: var(--cn-purple);
            letter-spacing: -.01em;
        }

        .cn-brand-sub {
            font-size: .65rem;
            color: var(--cn-purple-mid);
            margin-top: 1px;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        /* Role badge */
        .cn-role-badge {
            margin: .875rem 1rem .5rem;
            background: var(--cn-purple-light);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: .68rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--cn-purple);
            text-align: center;
        }

        /* Nav */
        .cn-nav { flex: 1; padding: .5rem 0; overflow-y: auto; }

        .cn-nav-section {
            padding: .75rem 1.25rem .3rem;
            font-size: .62rem;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: #91AAB7;
            font-weight: 500;
        }

        .cn-nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 1.25rem;
            margin: 1px .625rem;
            border-radius: 10px;
            font-size: .83rem;
            font-weight: 400;
            color: var(--cn-purple);
            text-decoration: none;
            transition: background .15s, color .15s;
        }

        .cn-nav-item:hover {
            background: var(--cn-sidebar-dark);
            color: var(--cn-purple);
        }

        .cn-nav-item.active {
            background: var(--cn-purple-light);
            color: var(--cn-purple);
            font-weight: 500;
            box-shadow: inset 3px 0 0 var(--cn-purple);
        }

        .cn-nav-icon {
            width: 18px; height: 18px;
            flex-shrink: 0;
            opacity: .7;
        }

        .cn-nav-item.active .cn-nav-icon,
        .cn-nav-item:hover .cn-nav-icon { opacity: 1; }

        .cn-nav-badge {
            margin-left: auto;
            background: var(--cn-danger);
            color: #fff;
            font-size: .6rem;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 20px;
        }

        /* Sidebar footer */
        .cn-sidebar-footer {
            border-top: 1px solid var(--cn-border);
            padding: 1rem 1.25rem;
        }

        .cn-user-row {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .cn-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--cn-purple);
            display: flex; align-items: center; justify-content: center;
            font-size: .75rem;
            font-weight: 600;
            color: #fff;
            flex-shrink: 0;
        }

        .cn-user-name {
            font-size: .82rem;
            font-weight: 500;
            color: var(--cn-purple);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cn-user-role {
            font-size: .68rem;
            color: var(--cn-muted);
        }

        .cn-logout {
            margin-left: auto;
            color: var(--cn-muted);
            cursor: pointer;
            background: none;
            border: none;
            padding: 4px;
            border-radius: 6px;
            transition: color .15s;
            flex-shrink: 0;
        }

        .cn-logout:hover { color: var(--cn-danger); }

        /* ── Main ── */
        .cn-main {
            margin-left: var(--cn-sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Topbar */
        .cn-topbar {
            height: 60px;
            background: var(--cn-white);
            border-bottom: 1px solid var(--cn-border);
            display: flex;
            align-items: center;
            padding: 0 1.75rem;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .cn-topbar-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--cn-text);
            flex: 1;
        }

        .cn-topbar-date {
            font-size: .78rem;
            color: var(--cn-muted);
        }

        .cn-topbar-btn {
            width: 34px; height: 34px;
            border-radius: 9px;
            background: var(--cn-bg);
            border: 1px solid var(--cn-border);
            display: flex; align-items: center; justify-content: center;
            color: var(--cn-muted);
            cursor: pointer;
            transition: background .15s, color .15s;
            text-decoration: none;
        }

        .cn-topbar-btn:hover {
            background: var(--cn-purple-light);
            color: var(--cn-purple);
        }

        .cn-theme-toggle .cn-sun { display: none; }
        html[data-theme="dark"] .cn-theme-toggle .cn-sun { display: block; }
        html[data-theme="dark"] .cn-theme-toggle .cn-moon { display: none; }

        /* Page content */
        .cn-content { padding: 1.75rem; flex: 1; }

        /* Mobile */
        .cn-menu-toggle {
            display: none;
            width: 34px; height: 34px;
            border-radius: 9px;
            background: var(--cn-bg);
            border: 1px solid var(--cn-border);
            align-items: center; justify-content: center;
            color: var(--cn-muted);
            cursor: pointer;
        }

        @media (max-width: 1023px) {
            .cn-sidebar { transform: translateX(-100%); }
            .cn-sidebar.open { transform: translateX(0); }
            .cn-main { margin-left: 0; }
            .cn-menu-toggle { display: flex; }
            .cn-content { padding: 1.25rem; }
        }

        .cn-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 99;
        }
        .cn-overlay.open { display: block; }

        /* ── Global UI tokens ── */
        .cn-btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 16px; border-radius: 9px;
            font-family: 'Inter', sans-serif; font-size: .83rem; font-weight: 500;
            cursor: pointer; text-decoration: none; transition: all .15s; border: none;
        }

        .cn-btn-primary {
            background: var(--cn-purple); color: #fff;
            box-shadow: 0 4px 12px rgba(0,87,200,.22);
        }
        .cn-btn-primary:hover { background: var(--cn-purple-dark); transform: translateY(-1px); }

        .cn-btn-ghost {
            background: var(--cn-white); border: 1px solid var(--cn-border); color: var(--cn-muted);
        }
        .cn-btn-ghost:hover { background: var(--cn-purple-light); color: var(--cn-purple); border-color: var(--cn-purple-mid); }

        .cn-btn-danger {
            background: rgba(199,83,83,.08); border: 1px solid rgba(199,83,83,.25); color: var(--cn-danger);
        }
        .cn-btn-danger:hover { background: rgba(199,83,83,.15); }

        .cn-btn-success {
            background: rgba(0,200,184,.08); border: 1px solid rgba(0,200,184,.25); color: var(--cn-success);
        }

        .cn-btn-sm { padding: 5px 11px; font-size: .76rem; }

        /* Cards */
        .cn-card {
            background: var(--cn-white);
            border: 1px solid var(--cn-border);
            border-radius: 14px;
            overflow: hidden;
        }

        .cn-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--cn-border);
            font-size: .88rem;
            font-weight: 600;
            color: var(--cn-text);
            display: flex; align-items: center; justify-content: space-between;
        }

        /* Stat cards */
        .cn-stat-card {
            background: var(--cn-white);
            border: 1px solid var(--cn-border);
            border-radius: 14px;
            padding: 1.25rem;
            display: flex; align-items: flex-start; gap: 1rem;
        }

        .cn-stat-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .cn-stat-icon svg { width: 20px; height: 20px; }
        .cn-stat-icon.purple { background: var(--cn-purple-light); color: var(--cn-purple); }
        .cn-stat-icon.green  { background: rgba(0,200,184,.12);     color: var(--cn-teal-dark); }
        .cn-stat-icon.amber  { background: rgba(0,87,200,.08);      color: var(--cn-blue); }
        .cn-stat-icon.blue   { background: rgba(0,87,200,.1);       color: var(--cn-blue); }
        .cn-stat-icon.red    { background: rgba(199,83,83,.1);      color: var(--cn-danger); }

        .cn-stat-val {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--cn-text);
            line-height: 1;
        }

        .cn-stat-lbl {
            font-size: .75rem;
            color: var(--cn-muted);
            margin-top: 4px;
        }

        .cn-stat-trend {
            font-size: .72rem;
            margin-top: 3px;
        }

        .cn-stat-trend.up   { color: var(--cn-success); }
        .cn-stat-trend.down { color: var(--cn-danger); }

        /* Tables */
        .cn-table { width: 100%; border-collapse: collapse; }

        .cn-table th {
            padding: .75rem 1.25rem;
            font-size: .72rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--cn-muted);
            text-align: left;
            border-bottom: 1px solid var(--cn-border);
            font-weight: 500;
            background: #F7FCFD;
        }

        .cn-table td {
            padding: .9rem 1.25rem;
            font-size: .83rem;
            color: var(--cn-text);
            border-bottom: 1px solid var(--cn-border);
            vertical-align: middle;
        }

        .cn-table tr:last-child td { border-bottom: none; }
        .cn-table tbody tr:hover td { background: #F7FCFD; }

        /* Badges */
        .cn-badge {
            display: inline-flex; align-items: center;
            padding: 3px 9px; border-radius: 20px;
            font-size: .72rem; font-weight: 500;
        }

        .cn-badge.pending   { background: rgba(0,87,200,.08); color: var(--cn-blue); }
        .cn-badge.confirmed { background: rgba(0,87,200,.1); color: var(--cn-blue); }
        .cn-badge.completed { background: rgba(0,200,184,.13);  color: var(--cn-teal-dark); }
        .cn-badge.cancelled { background: rgba(199,83,83,.1); color: var(--cn-danger); }
        .cn-badge.paid      { background: rgba(0,200,184,.13);  color: var(--cn-teal-dark); }
        .cn-badge.unpaid    { background: rgba(0,87,200,.08); color: var(--cn-blue); }
        .cn-badge.low       { background: rgba(0,87,200,.08); color: var(--cn-blue); }
        .cn-badge.out       { background: rgba(199,83,83,.1); color: var(--cn-danger); }
        .cn-badge.ok        { background: rgba(0,200,184,.13);  color: var(--cn-teal-dark); }
        .cn-badge.admin        { background: rgba(0,87,200,.08); color: var(--cn-blue); }
        .cn-badge.doctor       { background: rgba(0,87,200,.1); color: var(--cn-blue); }
        .cn-badge.receptionist { background: rgba(0,200,184,.13); color: var(--cn-teal-dark); }
        .cn-badge.pharmacist   { background: rgba(0,200,184,.13); color: var(--cn-teal-dark); }
        .cn-badge.brouillon    { background: #EEF6F8; color: var(--cn-muted); }
        .cn-badge.soumis       { background: rgba(0,87,200,.1); color: var(--cn-blue); }
        .cn-badge.accepté      { background: rgba(0,200,184,.13);  color: var(--cn-teal-dark); }
        .cn-badge.rejeté       { background: rgba(199,83,83,.1); color: var(--cn-danger); }

        /* Forms */
        .cn-field { display: flex; flex-direction: column; gap: 6px; }

        .cn-label {
            font-size: .75rem;
            font-weight: 500;
            color: var(--cn-muted);
            letter-spacing: .04em;
        }

        .cn-input, .cn-sel {
            background: var(--cn-white);
            border: 1px solid var(--cn-border);
            border-radius: 9px;
            padding: 9px 12px;
            font-family: 'Inter', sans-serif;
            font-size: .83rem;
            color: var(--cn-text);
            outline: none;
            transition: border-color .15s, box-shadow .15s;
            width: 100%;
        }

        .cn-input::placeholder { color: #9AB0BC; }
        .cn-input:focus, .cn-sel:focus {
            border-color: var(--cn-purple);
            box-shadow: 0 0 0 3px rgba(0,200,184,.12);
        }

        .cn-input.err, .cn-sel.err { border-color: var(--cn-danger); }
        .cn-err { font-size: .73rem; color: var(--cn-danger); }

        /* Filters bar */
        .cn-filters {
            background: var(--cn-white);
            border: 1px solid var(--cn-border);
            border-radius: 12px;
            padding: .875rem 1.125rem;
            margin-bottom: 1.25rem;
            display: flex;
            gap: .75rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .cn-search-wrap { position: relative; flex: 1; min-width: 200px; }
        .cn-search-icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--cn-muted); pointer-events: none; }
        .cn-search {
            width: 100%; background: var(--cn-bg);
            border: 1px solid var(--cn-border); border-radius: 9px;
            padding: 8px 12px 8px 34px;
            font-family: 'Inter', sans-serif; font-size: .83rem; color: var(--cn-text); outline: none;
        }
        .cn-search:focus { border-color: var(--cn-teal); box-shadow: 0 0 0 3px rgba(0,200,184,.1); }
        .cn-select {
            background: var(--cn-bg); border: 1px solid var(--cn-border); border-radius: 9px;
            padding: 8px 12px; font-family: 'Inter', sans-serif; font-size: .83rem; color: var(--cn-text); outline: none;
        }
        .cn-select:focus { border-color: var(--cn-purple); }

        /* Flash */
        .cn-flash {
            padding: 11px 14px; border-radius: 10px; font-size: .83rem;
            margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px;
        }
        .cn-flash.success { background: rgba(0,200,184,.08); border: 1px solid rgba(0,200,184,.2); color: var(--cn-teal-dark); }
        .cn-flash.error   { background: rgba(199,83,83,.08); border: 1px solid rgba(199,83,83,.2); color: var(--cn-danger); }

        /* Page header */
        .cn-page-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap;
        }
        .cn-page-title { font-size: 1.15rem; font-weight: 700; color: var(--cn-text); }
        .cn-page-sub { font-size: .78rem; color: var(--cn-muted); margin-top: 2px; }

        /* Empty */
        .cn-empty { padding: 3rem; text-align: center; color: var(--cn-muted); font-size: .83rem; }

        /* Loading */
        .loading { opacity: .4; pointer-events: none; }

        /* Pagination */
        .cn-pagination {
            display: flex; align-items: center; justify-content: space-between;
            padding: .875rem 1.25rem; border-top: 1px solid var(--cn-border);
            font-size: .78rem; color: var(--cn-muted);
        }

        /* Actions */
        .cn-actions { display: flex; gap: 5px; align-items: center; }

        /* Section title */
        .cn-section-title {
            font-size: .88rem; font-weight: 600; color: var(--cn-text);
            margin-bottom: .875rem; display: flex; align-items: center; gap: 8px;
        }
        .cn-section-title::after { content: ''; flex: 1; height: 1px; background: var(--cn-border); }

        /* Two col */
        .cn-two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        @media (max-width: 900px) { .cn-two-col { grid-template-columns: 1fr; } }

        /* Bar chart */
        .cn-bar-chart { display: flex; align-items: flex-end; gap: 6px; height: 80px; }
        .cn-bar-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; height: 100%; justify-content: flex-end; }
        .cn-bar { width: 100%; background: linear-gradient(to top, var(--cn-blue), var(--cn-teal)); border-radius: 4px 4px 0 0; min-height: 4px; opacity: .7; transition: opacity .2s; }
        .cn-bar:hover { opacity: 1; }
        .cn-bar-label { font-size: .62rem; color: var(--cn-muted); }

        @keyframes spin { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
    </style>
</head>
<body>

<div class="cn-overlay" id="cn-overlay" onclick="closeSidebar()"></div>

<!-- ── Sidebar ── -->
<aside class="cn-sidebar" id="cn-sidebar">

    <div class="cn-brand">
        <div class="cn-brand-logo">
            <img src="{{ asset('images/curanet-logo.png') }}" alt="{{ Auth::user()->clinic?->displayName() ?? config('app.name', 'Hannibal') }}">
        </div>
        <div>
            <div class="cn-brand-name">{{ Auth::user()->clinic?->displayName() ?? config('app.name', 'Hannibal') }}</div>
            <div class="cn-brand-sub">Clinic ERP</div>
        </div>
    </div>

    <div class="cn-role-badge">{{ Auth::user()->roles->first()?->name ?? 'user' }}</div>

    <nav class="cn-nav">

        <div class="cn-nav-section">Main</div>

        <a href="{{ route('dashboard') }}" class="cn-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>

        @hasrole('admin|receptionist')
        <div class="cn-nav-section">Clinic</div>

        <a href="{{ route('patients.index') }}" class="cn-nav-item {{ request()->routeIs('patients.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Patients
        </a>

        <a href="{{ route('appointments.index') }}" class="cn-nav-item {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Appointments
        </a>
        @endhasrole

        @hasrole('admin|doctor')
        <a href="{{ route('doctors.index') }}" class="cn-nav-item {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            Doctors
        </a>

        <a href="{{ route('medical-records.index') }}" class="cn-nav-item {{ request()->routeIs('medical-records.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Medical Records
        </a>
        @endhasrole

        @hasrole('admin|pharmacist')
        <div class="cn-nav-section">Pharmacy</div>

        <a href="{{ route('medicines.index') }}" class="cn-nav-item {{ request()->routeIs('medicines.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
            Medicines
        </a>
        @endhasrole

        @hasrole('admin|receptionist')
        <div class="cn-nav-section">Finance</div>

        <a href="{{ route('invoices.index') }}" class="cn-nav-item {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 2.5 2 2.5-2 3.5 2z"/></svg>
            Invoices
        </a>

        <a href="{{ route('cnam.index') }}" class="cn-nav-item {{ request()->routeIs('cnam.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 2.5 2 2.5-2 3.5 2z"/></svg>
            CNAM
        </a>
        @endhasrole

        @hasrole('super_admin')
        <div class="cn-nav-section">Platform</div>

        <a href="{{ route('platform.clinics.index') }}" class="cn-nav-item {{ request()->routeIs('platform.clinics.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 9h.01M15 9h.01"/></svg>
            All Clinics
        </a>
        @endhasrole

        @hasrole('admin')
        <div class="cn-nav-section">Administration</div>

        <a href="{{ route('admin.users.index') }}" class="cn-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Users & Roles
        </a>

        <a href="{{ route('admin.clinic.edit') }}" class="cn-nav-item {{ request()->routeIs('admin.clinic.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M4 21V8l8-5 8 5v13M9 21v-6h6v6"/></svg>
            Clinic Settings
        </a>

        <a href="{{ route('admin.reports.index') }}" class="cn-nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <svg class="cn-nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Reports
        </a>
        @endhasrole

    </nav>

    <div class="cn-sidebar-footer">
        <div class="cn-user-row">
            <div class="cn-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
            <div style="overflow:hidden;">
                <div class="cn-user-name">{{ Auth::user()->name }}</div>
                <div class="cn-user-role">{{ Auth::user()->roles->first()?->name ?? 'user' }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="cn-logout" title="Logout">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </div>

</aside>

<!-- ── Main ── -->
<div class="cn-main">

    <header class="cn-topbar">
        <button class="cn-menu-toggle" onclick="toggleSidebar()">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <div class="cn-topbar-title">{{ $title ?? 'Dashboard' }}</div>

        <div class="cn-topbar-date" id="cn-date"></div>

        <button type="button" class="cn-topbar-btn cn-theme-toggle" id="cn-theme-toggle" title="Toggle dark mode" aria-label="Toggle dark mode">
            <svg class="cn-moon" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
            <svg class="cn-sun" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.36 6.36-.7-.7M6.34 6.34l-.7-.7m12.72 0-.7.7M6.34 17.66l-.7.7M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
        </button>

        <a href="{{ route('profile.edit') }}" class="cn-topbar-btn" title="Profile">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </a>
    </header>

    <main class="cn-content">
        {{ $slot }}
    </main>

    <style>
        html[data-theme="dark"] {
            --cn-blue:         #4BA3FF;
            --cn-blue-dark:    #2D7FCE;
            --cn-blue-light:   rgba(75,163,255,.14);
            --cn-teal:         #20D7C7;
            --cn-teal-dark:    #20D7C7;
            --cn-teal-light:   rgba(32,215,199,.12);
            --cn-brand-blue:   var(--cn-blue);
            --cn-brand-teal:   var(--cn-teal);
            --cn-brand-blue-soft: rgba(75,163,255,.14);
            --cn-brand-teal-soft: rgba(32,215,199,.14);
            --cn-purple:       var(--cn-blue);
            --cn-purple-dark:  var(--cn-blue-dark);
            --cn-purple-light: var(--cn-blue-light);
            --cn-purple-mid:   #65D8E1;
            --cn-sidebar-bg:   #0D1F2B;
            --cn-sidebar-dark: #122B3A;
            --cn-bg:           #081721;
            --cn-white:        #102431;
            --cn-text:         #EAF7FB;
            --cn-muted:        #9FB7C3;
            --cn-border:       rgba(142,190,210,.18);
            --cn-success:      var(--cn-teal);
            --cn-warning:      #67D7F5;
            --cn-danger:       #FF8F8F;
            --cn-error:        var(--cn-danger);
            --cn-info:         var(--cn-blue);
        }

        .cn-page-title,
        .cn-stat-val,
        .cn-card-head,
        .cn-card-header,
        .cn-form-title,
        .cn-modal-title,
        .cn-doctor-name,
        .cn-profile-name,
        .cn-patient-name,
        .cn-record-diagnosis,
        .cn-inv-name,
        .cn-inv-num-val,
        .cn-inv-info-name,
        .cn-info-val,
        .cn-name,
        .cn-sec-title,
        .cn-title,
        .cn-doctor-name,
        .cn-doctor-name a,
        .cn-content [style*="color:#fff"],
        .cn-content [style*="color: #fff"],
        .cn-table td [style*="color:#fff"],
        .cn-table td [style*="color: #fff"],
        .cn-table td[style*="color:#fff"],
        .cn-table td[style*="color: #fff"] {
            color: var(--cn-text) !important;
        }

        .cn-btn-primary,
        .cn-btn-primary *,
        .cn-avatar,
        .cn-avatar *,
        .cn-doctor-avatar,
        .cn-doctor-avatar *,
        .cn-patient-avatar,
        .cn-patient-avatar * {
            color: #fff !important;
        }

        .cn-table th,
        .cn-table td {
            border-color: var(--cn-border) !important;
        }

        .cn-table th,
        .cn-table tbody tr:hover td {
            background: color-mix(in srgb, var(--cn-white) 82%, var(--cn-bg)) !important;
        }

        .cn-card,
        .cn-table-card,
        .cn-stat-card,
        .cn-filters,
        .cn-form-card,
        .cn-modal,
        .cn-invoice,
        .cn-presc-card,
        .cn-record-card,
        .cn-doctor-card {
            background: var(--cn-white) !important;
            border-color: var(--cn-border) !important;
        }

        .cn-input,
        .cn-sel,
        .cn-search,
        .cn-select,
        .cn-modal-input {
            background: var(--cn-bg) !important;
            color: var(--cn-text) !important;
            border-color: var(--cn-border) !important;
        }

        .cn-input:focus,
        .cn-sel:focus,
        .cn-search:focus,
        .cn-select:focus,
        .cn-modal-input:focus {
            border-color: var(--cn-teal) !important;
            box-shadow: 0 0 0 3px rgba(0,200,184,.12) !important;
        }

        html[data-theme="dark"] .cn-welcome {
            background: linear-gradient(135deg, #102431 0%, #102B39 58%, #0E3441 100%) !important;
        }
    </style>

</div>

<script>
    function updateDate() {
        const el = document.getElementById('cn-date');
        if (el) el.textContent = new Date().toLocaleDateString('en-GB', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
    }
    updateDate();
    function syncThemeToggleLabel() {
        const btn = document.getElementById('cn-theme-toggle');
        if (!btn) return;
        const isDark = document.documentElement.dataset.theme === 'dark';
        btn.title = isDark ? 'Switch to light mode' : 'Switch to dark mode';
        btn.setAttribute('aria-label', btn.title);
    }
    syncThemeToggleLabel();
    document.getElementById('cn-theme-toggle')?.addEventListener('click', function () {
        const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = nextTheme;
        localStorage.setItem('cn-theme', nextTheme);
        syncThemeToggleLabel();
    });
    function toggleSidebar() {
        document.getElementById('cn-sidebar').classList.toggle('open');
        document.getElementById('cn-overlay').classList.toggle('open');
    }
    function closeSidebar() {
        document.getElementById('cn-sidebar').classList.remove('open');
        document.getElementById('cn-overlay').classList.remove('open');
    }
</script>

</body>
</html>
