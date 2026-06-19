<x-app-layout>
<x-slot name="title">Reports & Analytics</x-slot>
<style>
.cn-page-title{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:700;color:#fff;margin-bottom:1.75rem}
.cn-stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.75rem}
@media(max-width:900px){.cn-stats-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:500px){.cn-stats-grid{grid-template-columns:1fr}}
.cn-stat{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:14px;padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1rem;transition:border-color .2s}
.cn-stat:hover{border-color:rgba(0,210,200,.3)}
.cn-stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.cn-stat-icon svg{width:22px;height:22px}
.cn-stat-icon.teal{background:rgba(0,210,200,.12);color:var(--cn-teal)}
.cn-stat-icon.blue{background:rgba(26,143,255,.12);color:var(--cn-blue)}
.cn-stat-icon.green{background:rgba(16,185,129,.12);color:#10b981}
.cn-stat-icon.amber{background:rgba(245,158,11,.12);color:#f59e0b}
.cn-stat-icon.red{background:rgba(255,94,122,.12);color:var(--cn-error)}
.cn-stat-val{font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:700;color:#fff;line-height:1}
.cn-stat-lbl{font-size:.72rem;color:var(--cn-muted);margin-top:3px}
.cn-stat-sub{font-size:.72rem;color:var(--cn-teal);margin-top:2px}
.cn-two-col{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem}
@media(max-width:800px){.cn-two-col{grid-template-columns:1fr}}
.cn-three-col{display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.5rem;margin-bottom:1.5rem}
@media(max-width:900px){.cn-three-col{grid-template-columns:1fr}}
.cn-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:16px;overflow:hidden}
.cn-card-header{padding:1.25rem 1.5rem;border-bottom:1px solid var(--cn-border);font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:space-between}
.cn-card-body{padding:1.5rem}
/* Bar chart */
.cn-chart{display:flex;align-items:flex-end;gap:4px;height:120px;padding:0 0 8px}
.cn-bar-col{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;height:100%;justify-content:flex-end}
.cn-bar{width:100%;background:linear-gradient(to top,var(--cn-teal),var(--cn-blue));border-radius:4px 4px 0 0;min-height:4px;opacity:.85;transition:opacity .2s;cursor:default}
.cn-bar:hover{opacity:1}
.cn-bar-lbl{font-size:.6rem;color:var(--cn-muted);white-space:nowrap}
.cn-bar-val{font-size:.65rem;color:var(--cn-teal);font-family:'Syne',sans-serif;font-weight:600}
/* Donut chart */
.cn-donut-wrap{display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap}
.cn-donut-legend{display:flex;flex-direction:column;gap:8px}
.cn-legend-item{display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--cn-text)}
.cn-legend-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
/* Table */
.cn-table{width:100%;border-collapse:collapse}
.cn-table th{padding:.65rem 1rem;font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);text-align:left;border-bottom:1px solid var(--cn-border);font-weight:500}
.cn-table td{padding:.8rem 1rem;font-size:.85rem;color:var(--cn-text);border-bottom:1px solid rgba(0,210,200,.05)}
.cn-table tr:last-child td{border-bottom:none}
.cn-table tbody tr:hover td{background:rgba(0,210,200,.03)}
/* Export */
.cn-export-row{display:flex;gap:.75rem;flex-wrap:wrap}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.82rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-ghost{background:rgba(0,210,200,.07);border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.12);color:var(--cn-teal)}
</style>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;flex-wrap:wrap;gap:1rem">
    <div class="cn-page-title" style="margin-bottom:0">Reports & Analytics</div>
    <div class="cn-export-row">
        <a href="{{ route('admin.reports.export', ['type'=>'patients']) }}" class="cn-btn cn-btn-ghost">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Patients CSV
        </a>
        <a href="{{ route('admin.reports.export', ['type'=>'appointments']) }}" class="cn-btn cn-btn-ghost">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Appointments CSV
        </a>
        <a href="{{ route('admin.reports.export', ['type'=>'invoices']) }}" class="cn-btn cn-btn-ghost">
            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Invoices CSV
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="cn-stats-grid">
    <div class="cn-stat">
        <div class="cn-stat-icon teal"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
        <div>
            <div class="cn-stat-val">{{ $stats['total_patients'] }}</div>
            <div class="cn-stat-lbl">Total Patients</div>
            <div class="cn-stat-sub">+{{ $stats['new_patients_month'] }} this month</div>
        </div>
    </div>
    <div class="cn-stat">
        <div class="cn-stat-icon blue"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
        <div>
            <div class="cn-stat-val">{{ $stats['total_appointments'] }}</div>
            <div class="cn-stat-lbl">Total Appointments</div>
            <div class="cn-stat-sub">{{ $stats['appointments_month'] }} this month</div>
        </div>
    </div>
    <div class="cn-stat">
        <div class="cn-stat-icon green"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div>
            <div class="cn-stat-val">{{ number_format($stats['total_revenue'],0) }}</div>
            <div class="cn-stat-lbl">Total Revenue (DT)</div>
            <div class="cn-stat-sub">{{ number_format($stats['revenue_month'],0) }} DT this month</div>
        </div>
    </div>
    <div class="cn-stat">
        <div class="cn-stat-icon amber"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
        <div>
            <div class="cn-stat-val">{{ $stats['total_doctors'] }}</div>
            <div class="cn-stat-lbl">Doctors</div>
            <div class="cn-stat-sub" style="color:{{ $stats['low_stock_count'] > 0 ? 'var(--cn-error)' : 'var(--cn-teal)' }}">{{ $stats['low_stock_count'] }} low stock</div>
        </div>
    </div>
</div>

<div class="cn-two-col">
    {{-- Revenue chart --}}
    <div class="cn-card">
        <div class="cn-card-header">Revenue — Last 6 Months (DT)</div>
        <div class="cn-card-body">
            @php $maxRev = max(array_column($revenueChart,'amount') ?: [0]); $maxRev = $maxRev > 0 ? $maxRev : 1; @endphp
            <div class="cn-chart">
                @foreach($revenueChart as $r)
                <div class="cn-bar-col">
                    <div class="cn-bar-val">{{ number_format($r['amount'],0) }}</div>
                    <div class="cn-bar" style="height:{{ max(($r['amount']/$maxRev)*100,4) }}px" title="{{ $r['label'] }}: {{ number_format($r['amount'],2) }} DT"></div>
                    <div class="cn-bar-lbl">{{ $r['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Appointments by status donut --}}
    <div class="cn-card">
        <div class="cn-card-header">Appointments by Status</div>
        <div class="cn-card-body">
            @php
                $total = $apptByStatus->sum();
                $colors = ['pending'=>'#f59e0b','confirmed'=>'#1a8fff','completed'=>'#10b981','cancelled'=>'#ff5e7a'];
                $offset = 0; $r = 60; $cx = 80; $cy = 80; $circumference = 2 * M_PI * $r;
            @endphp
            <div class="cn-donut-wrap">
                <svg width="160" height="160" viewBox="0 0 160 160">
                    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $r }}" fill="none" stroke="rgba(0,210,200,0.08)" stroke-width="22"/>
                    @foreach($apptByStatus as $status => $count)
                    @php
                        $pct = $total > 0 ? ($count / $total) : 0;
                        $dash = $pct * $circumference;
                        $gap  = $circumference - $dash;
                    @endphp
                    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $r }}" fill="none"
                        stroke="{{ $colors[$status] ?? '#627a95' }}" stroke-width="22"
                        stroke-dasharray="{{ $dash }} {{ $gap }}"
                        stroke-dashoffset="{{ -$offset }}"
                        transform="rotate(-90 {{ $cx }} {{ $cy }})"/>
                    @php $offset += $dash @endphp
                    @endforeach
                    <text x="{{ $cx }}" y="{{ $cy }}" text-anchor="middle" dy="6" fill="#fff" font-family="Syne,sans-serif" font-size="18" font-weight="700">{{ $total }}</text>
                    <text x="{{ $cx }}" y="{{ $cy + 18 }}" text-anchor="middle" fill="#627a95" font-size="10">total</text>
                </svg>
                <div class="cn-donut-legend">
                    @foreach($apptByStatus as $status => $count)
                    <div class="cn-legend-item">
                        <div class="cn-legend-dot" style="background:{{ $colors[$status] ?? '#627a95' }}"></div>
                        <span>{{ ucfirst($status) }}</span>
                        <span style="margin-left:auto;color:var(--cn-muted);padding-left:12px">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="cn-two-col">
    {{-- Top doctors --}}
    <div class="cn-card">
        <div class="cn-card-header">Top Doctors by Appointments</div>
        <table class="cn-table">
            <thead><tr><th>#</th><th>Doctor</th><th>Specialty</th><th>Appointments</th></tr></thead>
            <tbody>
                @foreach($topDoctors as $i => $d)
                <tr>
                    <td style="color:var(--cn-muted)">{{ $i+1 }}</td>
                    <td style="font-weight:500">{{ $d->full_name }}</td>
                    <td style="color:var(--cn-muted);font-size:.8rem">{{ $d->specialty->name ?? '—' }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="flex:1;height:4px;background:rgba(0,210,200,.1);border-radius:99px;overflow:hidden">
                                <div style="height:100%;background:var(--cn-teal);width:{{ $topDoctors->first()->appointments_count > 0 ? ($d->appointments_count/$topDoctors->first()->appointments_count*100) : 0 }}%"></div>
                            </div>
                            <span style="font-family:'Syne',sans-serif;font-weight:600;color:var(--cn-teal);min-width:20px">{{ $d->appointments_count }}</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Invoice breakdown --}}
    <div class="cn-card">
        <div class="cn-card-header">Invoice Breakdown</div>
        <table class="cn-table">
            <thead><tr><th>Status</th><th>Count</th><th>Amount (DT)</th></tr></thead>
            <tbody>
                @foreach($invoiceStats as $inv)
                <tr>
                    <td>
                        @php $c = ['paid'=>'#10b981','unpaid'=>'#f59e0b','cancelled'=>'#ff5e7a'][$inv->status] ?? '#627a95' @endphp
                        <span style="background:{{ $c }}22;color:{{ $c }};padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:500">{{ ucfirst($inv->status) }}</span>
                    </td>
                    <td style="font-family:'Syne',sans-serif;font-weight:600">{{ $inv->count }}</td>
                    <td style="color:var(--cn-teal);font-family:'Syne',sans-serif;font-weight:600">{{ number_format($inv->total,2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Gender breakdown --}}
        <div style="padding:1rem 1.25rem;border-top:1px solid var(--cn-border)">
            <div style="font-size:.72rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);margin-bottom:.75rem">Patient Gender</div>
            <div style="display:flex;gap:1rem">
                @php $totalPatients = $genderStats->sum() ?: 1 @endphp
                @foreach($genderStats as $gender => $count)
                <div style="flex:1;background:rgba(0,210,200,.06);border:1px solid var(--cn-border);border-radius:10px;padding:.75rem;text-align:center">
                    <div style="font-family:'Syne',sans-serif;font-size:1.2rem;font-weight:700;color:{{ $gender==='male'?'var(--cn-blue)':'var(--cn-teal)' }}">{{ $count }}</div>
                    <div style="font-size:.72rem;color:var(--cn-muted);margin-top:2px">{{ ucfirst($gender) }} ({{ round($count/$totalPatients*100) }}%)</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Top diagnoses --}}
<div class="cn-card">
    <div class="cn-card-header">Top 5 Diagnoses</div>
    <table class="cn-table">
        <thead><tr><th>#</th><th>Diagnosis</th><th>Occurrences</th><th>Share</th></tr></thead>
        <tbody>
            @php $maxDiag = $topDiagnoses->first()?->total ?: 1 @endphp
            @foreach($topDiagnoses as $i => $d)
            <tr>
                <td style="color:var(--cn-muted)">{{ $i+1 }}</td>
                <td style="font-weight:500">{{ Str::limit($d->diagnosis,60) }}</td>
                <td style="font-family:'Syne',sans-serif;font-weight:600;color:var(--cn-teal)">{{ $d->total }}</td>
                <td style="width:200px">
                    <div style="height:6px;background:rgba(0,210,200,.1);border-radius:99px;overflow:hidden">
                        <div style="height:100%;background:linear-gradient(90deg,var(--cn-teal),var(--cn-blue));width:{{ ($d->total/$maxDiag)*100 }}%"></div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</x-app-layout>