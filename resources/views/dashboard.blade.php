<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <style>
        :root {
            --cn-purple: #0057C8;
            --cn-purple-dark: #0046A3;
            --cn-purple-light: #EAF7FF;
            --cn-purple-mid: #42C8D5;
            --cn-bg: #F3FAFC;
            --cn-text: #123044;
            --cn-muted: #6C8392;
            --cn-border: #DDECF2;
            --cn-success: #00AFA7;
            --cn-warning: #0F8FB3;
            --cn-danger: #C75353;
            --cn-error: var(--cn-danger);
            --cn-info: #0C75D6;
            --cn-brand-blue: #0057C8;
            --cn-brand-teal: #00C8B8;
            --cn-brand-blue-soft: rgba(0,87,200,.1);
            --cn-brand-teal-soft: rgba(0,200,184,.12);
        }

        .cn-stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.75rem; }
        .cn-stat-card { background: var(--cn-white); border: 1px solid var(--cn-border); border-radius: 16px; padding: 1.25rem 1.5rem; display: flex; align-items: center; gap: 1rem; transition: border-color .2s, transform .2s, box-shadow .2s; }
        .cn-stat-card:hover { border-color: rgba(0,200,184,.35); transform: translateY(-2px); box-shadow: 0 12px 30px rgba(18,48,68,.08); }
        .cn-stat-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .cn-stat-icon svg { width: 22px; height: 22px; }
        .cn-stat-icon.teal, .cn-stat-icon.green, .cn-stat-icon.amber { background: var(--cn-brand-teal-soft); color: #008F86; }
        .cn-stat-icon.purple, .cn-stat-icon.blue, .cn-stat-icon.red { background: var(--cn-brand-blue-soft); color: var(--cn-brand-blue); }
        .cn-stat-val { font-size: 1.75rem; font-weight: 800; color: var(--cn-text); line-height: 1; }
        .cn-stat-lbl { font-size: .78rem; color: var(--cn-muted); margin-top: 4px; }
        .cn-section-title { font-size: .95rem; font-weight: 700; color: var(--cn-purple); margin-bottom: 1rem; display: flex; align-items: center; gap: 8px; }
        .cn-section-title::after { content: ''; flex: 1; height: 1px; background: var(--cn-border); }
        .cn-table-card { background: var(--cn-white); border: 1px solid var(--cn-border); border-radius: 16px; overflow: hidden; margin-bottom: 1.75rem; box-shadow: 0 10px 30px rgba(18,48,68,.04); }
        .cn-table-head { padding: 1rem 1.5rem; border-bottom: 1px solid var(--cn-border); font-size: .9rem; font-weight: 700; color: var(--cn-text); }
        .cn-table { width: 100%; border-collapse: collapse; }
        .cn-table th { padding: .75rem 1.5rem; font-size: .7rem; letter-spacing: .08em; text-transform: uppercase; color: var(--cn-muted); text-align: left; border-bottom: 1px solid var(--cn-border); font-weight: 600; background: #F7FCFD; }
        .cn-table td { padding: .85rem 1.5rem; font-size: .875rem; color: var(--cn-text); border-bottom: 1px solid var(--cn-border); }
        .cn-table tr:last-child td { border-bottom: none; }
        .cn-table tr:hover td { background: #F7FCFD; }
        .cn-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
        .cn-badge.pending, .cn-badge.unpaid, .cn-badge.low { background: rgba(0,87,200,.08); color: var(--cn-brand-blue); }
        .cn-badge.confirmed { background: rgba(0,87,200,.1); color: var(--cn-brand-blue); }
        .cn-badge.completed, .cn-badge.paid { background: rgba(0,200,184,.13); color: #008F86; }
        .cn-badge.cancelled, .cn-badge.out { background: rgba(199,83,83,.1); color: var(--cn-danger); }
        .cn-two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.75rem; }
        @media (max-width: 900px) { .cn-two-col { grid-template-columns: 1fr; } }
        .cn-welcome { background: linear-gradient(135deg, #fff 0%, #F1FBFC 55%, #EAF7FF 100%); border: 1px solid var(--cn-border); border-radius: 16px; padding: 1.5rem 2rem; margin-bottom: 1.75rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; box-shadow: 0 12px 35px rgba(18,48,68,.05); }
        .cn-welcome-title { font-size: 1.25rem; font-weight: 800; color: var(--cn-text); }
        .cn-welcome-sub { font-size: .85rem; color: var(--cn-muted); margin-top: 4px; }
        .cn-welcome-time { font-size: 2rem; font-weight: 800; color: var(--cn-purple); white-space: nowrap; }
        .cn-alert-box { background: rgba(0,200,184,.08); border: 1px solid rgba(0,200,184,.22); border-radius: 12px; padding: .75rem 1.25rem; font-size: .85rem; color: #007C76; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 8px; }
        .cn-empty { padding: 2rem; text-align: center; color: var(--cn-muted); font-size: .875rem; }
        .cn-bar-chart { display: flex; align-items: flex-end; gap: 6px; height: 80px; padding: 0 1.5rem 1rem; }
        .cn-bar-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; height: 100%; justify-content: flex-end; }
        .cn-bar { width: 100%; background: linear-gradient(to top, var(--cn-brand-blue), var(--cn-brand-teal)); border-radius: 4px 4px 0 0; min-height: 4px; opacity: .78; transition: opacity .2s; }
        .cn-bar:hover { opacity: 1; }
        .cn-bar-label { font-size: .65rem; color: var(--cn-muted); }
    </style>

    {{-- ── Welcome banner ── --}}
    <div class="cn-welcome">
        <div>
            <div class="cn-welcome-title">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', Auth::user()->name)[0] }} 👋</div>
            <div class="cn-welcome-sub">
                @if($role === 'super_admin') Platform owner overview - manage every clinic dashboard
                @elseif($role === 'admin') Full system overview - {{ $clinic?->displayName() ?? 'Clinic' }} ERP
                @elseif($role === 'doctor') Here are your appointments and records for today
                @elseif($role === 'receptionist') Manage today's appointments and patient flow
                @else Pharmacy stock and prescriptions overview
                @endif
            </div>
        </div>
        <div class="cn-welcome-time" id="cn-live-time"></div>
    </div>

    {{-- ════════════════════════════════════════
         ADMIN DASHBOARD
    ════════════════════════════════════════ --}}
    @if($role === 'super_admin')

        <div class="cn-platform-actions" style="display:flex;gap:.75rem;flex-wrap:wrap;margin-bottom:1.25rem;">
            <a href="{{ route('platform.clinics.create') }}" class="cn-btn cn-btn-primary">Create Clinic Dashboard</a>
            <a href="{{ route('platform.clinics.index') }}" class="cn-btn cn-btn-ghost">Manage Clinics</a>
        </div>

        <div class="cn-stat-grid">
            <div class="cn-stat-card">
                <div class="cn-stat-icon teal">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 9h.01M15 9h.01"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $platform_summary['clinics'] ?? 0 }}</div>
                    <div class="cn-stat-lbl">Total Clinics</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon green">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $platform_summary['active'] ?? 0 }}</div>
                    <div class="cn-stat-lbl">Active Clinics</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon amber">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $platform_summary['trialing'] ?? 0 }}</div>
                    <div class="cn-stat-lbl">Trialing</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon red">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $platform_summary['past_due'] ?? 0 }}</div>
                    <div class="cn-stat-lbl">Past Due</div>
                </div>
            </div>
        </div>

        <div class="cn-section-title">Latest Clinics</div>
        <div class="cn-table-card">
            <table class="cn-table">
                <thead>
                    <tr>
                        <th>Clinic</th>
                        <th>Brand</th>
                        <th>Mail Domain</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Users</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($platform_clinics ?? []) as $clinicRow)
                        <tr>
                            <td>
                                <strong>{{ $clinicRow->name }}</strong>
                                <div style="font-size:.75rem;color:var(--cn-muted)">{{ $clinicRow->slug }}</div>
                            </td>
                            <td>{{ $clinicRow->brand_name ?: $clinicRow->name }}</td>
                            <td>{{ $clinicRow->mail_domain ?: ($clinicRow->slug . '.com') }}</td>
                            <td><span class="cn-badge pending">{{ $clinicRow->plan }}</span></td>
                            <td><span class="cn-badge {{ $clinicRow->billing_status }}">{{ str_replace('_', ' ', $clinicRow->billing_status) }}</span></td>
                            <td>{{ $clinicRow->users_count }}</td>
                            <td><a href="{{ route('platform.clinics.show', $clinicRow) }}" class="cn-btn cn-btn-ghost cn-btn-sm">Open</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="cn-empty">No clinics yet. Create the first clinic dashboard.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    @elseif($role === 'admin')

        {{-- Low stock alert --}}
        @if($low_stock_count ?? 0 > 0)
            <div class="cn-alert-box">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                ⚠ {{ $low_stock_count }} medicine(s) are at or below minimum stock level.
            </div>
        @endif

        {{-- Stat cards --}}
        <div class="cn-stat-grid">
            <div class="cn-stat-card">
                <div class="cn-stat-icon teal">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $total_patients }}</div>
                    <div class="cn-stat-lbl">Total Patients</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon blue">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $total_doctors }}</div>
                    <div class="cn-stat-lbl">Doctors</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon green">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $appointments_today }}</div>
                    <div class="cn-stat-lbl">Appointments Today</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon amber">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ number_format($revenue_today, 0) }} DT</div>
                    <div class="cn-stat-lbl">Revenue Today</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon teal">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 2.5 2 2.5-2 3.5 2z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $unpaid_invoices }}</div>
                    <div class="cn-stat-lbl">Unpaid Invoices</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon red">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $low_stock_medicines }}</div>
                    <div class="cn-stat-lbl">Low Stock Medicines</div>
                </div>
            </div>
        </div>

        <div class="cn-two-col">
            {{-- Appointments chart --}}
            <div class="cn-table-card">
                <div class="cn-table-head">Appointments — Last 7 Days</div>
                @php $maxCount = max(1, collect($appointments_week)->max('count')); @endphp
                <div class="cn-bar-chart">
                    @foreach($appointments_week as $day)
                        <div class="cn-bar-wrap">
                            <div class="cn-bar" style="height: {{ max(($day['count'] / $maxCount) * 60, 4) }}px" title="{{ $day['count'] }} appointments"></div>
                            <div class="cn-bar-label">{{ $day['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Monthly revenue --}}
            <div class="cn-table-card">
                <div class="cn-table-head">Revenue This Month</div>
                <div style="padding: 1.5rem; text-align:center;">
                    <div style="font-family:'Syne',sans-serif; font-size:2.5rem; font-weight:800; color:var(--cn-purple);">{{ number_format($revenue_month, 2) }}</div>
                    <div style="font-size:0.85rem; color:var(--cn-muted); margin-top:4px;">Tunisian Dinar (DT) — paid invoices only</div>
                    <div style="margin-top:1rem; padding-top:1rem; border-top:1px solid var(--cn-border); display:flex; justify-content:space-around;">
                        <div style="text-align:center;">
                            <div style="font-family:'Syne',sans-serif; font-size:1.2rem; font-weight:700; color:var(--cn-text);">{{ $pending_appointments }}</div>
                            <div style="font-size:0.72rem; color:var(--cn-muted);">Pending</div>
                        </div>
                        <div style="text-align:center;">
                            <div style="font-family:'Syne',sans-serif; font-size:1.2rem; font-weight:700; color:var(--cn-text);">{{ $unpaid_invoices }}</div>
                            <div style="font-size:0.72rem; color:var(--cn-muted);">Unpaid</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent appointments --}}
        <div class="cn-section-title">Recent Appointments</div>
        <div class="cn-table-card">
            <table class="cn-table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_appointments as $appt)
                        <tr>
                            <td>{{ $appt->patient->full_name ?? '—' }}</td>
                            <td>{{ $appt->doctor->full_name ?? '—' }}</td>
                            <td>{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('d M Y, H:i') }}</td>
                            <td><span class="cn-badge {{ $appt->status }}">{{ ucfirst($appt->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="cn-empty">No appointments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Low stock --}}
        @if($low_stock_list->count())
            <div class="cn-section-title">Low Stock Alert</div>
            <div class="cn-table-card">
                <table class="cn-table">
                    <thead>
                        <tr>
                            <th>Medicine</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Min Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($low_stock_list as $med)
                            <tr>
                                <td>{{ $med->name }}</td>
                                <td>{{ $med->category }}</td>
                                <td style="color: {{ $med->quantity == 0 ? 'var(--cn-error)' : 'var(--cn-warning)' }}; font-weight:600;">{{ $med->quantity }}</td>
                                <td>{{ $med->min_stock }}</td>
                                <td><span class="cn-badge {{ $med->quantity == 0 ? 'out' : 'low' }}">{{ $med->quantity == 0 ? 'Out of stock' : 'Low stock' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    {{-- ════════════════════════════════════════
         DOCTOR DASHBOARD
    ════════════════════════════════════════ --}}
    @elseif($role === 'doctor')

        @if(isset($no_doctor_profile))
            <div class="cn-alert-box">Your doctor profile is not set up yet. Please contact an administrator.</div>
        @else

            <div class="cn-stat-grid">
                <div class="cn-stat-card">
                    <div class="cn-stat-icon teal">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <div class="cn-stat-val">{{ $appointments_today_count }}</div>
                        <div class="cn-stat-lbl">Appointments Today</div>
                    </div>
                </div>
                <div class="cn-stat-card">
                    <div class="cn-stat-icon blue">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <div class="cn-stat-val">{{ $total_patients }}</div>
                        <div class="cn-stat-lbl">My Patients</div>
                    </div>
                </div>
                <div class="cn-stat-card">
                    <div class="cn-stat-icon amber">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="cn-stat-val">{{ $pending_count }}</div>
                        <div class="cn-stat-lbl">Pending Confirmations</div>
                    </div>
                </div>
            </div>

            <div class="cn-section-title">Today's Appointments</div>
            <div class="cn-table-card">
                <table class="cn-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments_today as $appt)
                            <tr>
                                <td>{{ $appt->patient->full_name ?? '—' }}</td>
                                <td>{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('H:i') }}</td>
                                <td><span class="cn-badge {{ $appt->status }}">{{ ucfirst($appt->status) }}</span></td>
                                <td style="color:var(--cn-muted);">{{ $appt->notes ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="cn-empty">No appointments scheduled for today.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="cn-section-title">Recent Medical Records</div>
            <div class="cn-table-card">
                <table class="cn-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Diagnosis</th>
                            <th>Visit Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_records as $record)
                            <tr>
                                <td>{{ $record->patient->full_name ?? '—' }}</td>
                                <td>{{ Str::limit($record->diagnosis, 50) }}</td>
                                <td>{{ \Carbon\Carbon::parse($record->visit_date)->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="cn-empty">No medical records yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

    {{-- ════════════════════════════════════════
         RECEPTIONIST DASHBOARD
    ════════════════════════════════════════ --}}
    @elseif($role === 'receptionist')

        <div class="cn-stat-grid">
            <div class="cn-stat-card">
                <div class="cn-stat-icon teal">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $appointments_count }}</div>
                    <div class="cn-stat-lbl">Appointments Today</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon amber">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $pending_count }}</div>
                    <div class="cn-stat-lbl">Pending</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon blue">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $total_patients }}</div>
                    <div class="cn-stat-lbl">Total Patients</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon green">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $new_patients_today }}</div>
                    <div class="cn-stat-lbl">New Patients Today</div>
                </div>
            </div>
        </div>

        <div class="cn-section-title">Today's Appointments</div>
        <div class="cn-table-card">
            <table class="cn-table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments_today as $appt)
                        <tr>
                            <td>{{ $appt->patient->full_name ?? '—' }}</td>
                            <td>{{ $appt->doctor->full_name ?? '—' }}</td>
                            <td>{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('H:i') }}</td>
                            <td><span class="cn-badge {{ $appt->status }}">{{ ucfirst($appt->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="cn-empty">No appointments for today.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($unpaid_invoices->count())
            <div class="cn-section-title">Unpaid Invoices</div>
            <div class="cn-table-card">
                <table class="cn-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Amount</th>
                            <th>Issued</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($unpaid_invoices as $inv)
                            <tr>
                                <td>{{ $inv->patient->full_name ?? '—' }}</td>
                                <td>{{ number_format($inv->amount, 2) }} DT</td>
                                <td>{{ \Carbon\Carbon::parse($inv->issued_at)->format('d M Y') }}</td>
                                <td><span class="cn-badge unpaid">Unpaid</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    {{-- ════════════════════════════════════════
         PHARMACIST DASHBOARD
    ════════════════════════════════════════ --}}
    @elseif($role === 'pharmacist')

        <div class="cn-stat-grid">
            <div class="cn-stat-card">
                <div class="cn-stat-icon teal">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $total_medicines }}</div>
                    <div class="cn-stat-lbl">Total Medicines</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon amber">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $low_stock_count }}</div>
                    <div class="cn-stat-lbl">Low Stock</div>
                </div>
            </div>
            <div class="cn-stat-card">
                <div class="cn-stat-icon red">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <div>
                    <div class="cn-stat-val">{{ $out_of_stock }}</div>
                    <div class="cn-stat-lbl">Out of Stock</div>
                </div>
            </div>
        </div>

        <div class="cn-two-col">
            <div>
                <div class="cn-section-title">Low Stock Medicines</div>
                <div class="cn-table-card">
                    <table class="cn-table">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Qty</th>
                                <th>Min</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($low_stock as $med)
                                <tr>
                                    <td>{{ $med->name }}</td>
                                    <td style="color: {{ $med->quantity == 0 ? 'var(--cn-error)' : 'var(--cn-warning)' }}; font-weight:600;">{{ $med->quantity }}</td>
                                    <td>{{ $med->min_stock }}</td>
                                    <td><span class="cn-badge {{ $med->quantity == 0 ? 'out' : 'low' }}">{{ $med->quantity == 0 ? 'Out' : 'Low' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="cn-empty">All medicines are well stocked ✓</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <div class="cn-section-title">Recent Prescriptions</div>
                <div class="cn-table-card">
                    <table class="cn-table">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Medicine</th>
                                <th>Dosage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_prescriptions as $presc)
                                <tr>
                                    <td>{{ $presc->record->patient->full_name ?? '—' }}</td>
                                    <td>{{ $presc->medicine->name ?? '—' }}</td>
                                    <td style="color:var(--cn-muted);">{{ $presc->dosage }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="cn-empty">No recent prescriptions.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    @endif

    <script>
        function updateTime() {
            const el = document.getElementById('cn-live-time');
            if (el) el.textContent = new Date().toLocaleTimeString('en-GB', { hour:'2-digit', minute:'2-digit' });
        }
        updateTime();
        setInterval(updateTime, 1000);
    </script>

</x-app-layout>
