<x-app-layout>
<x-slot name="title">{{ $doctor->full_name }}</x-slot>
<style>
.cn-back{display:inline-flex;align-items:center;gap:6px;color:var(--cn-muted);font-size:.85rem;text-decoration:none;margin-bottom:1.5rem;transition:color .15s}
.cn-back:hover{color:var(--cn-teal)}
.cn-grid{display:grid;grid-template-columns:280px 1fr;gap:1.5rem}
@media(max-width:900px){.cn-grid{grid-template-columns:1fr}}
.cn-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:18px;overflow:hidden;height:fit-content}
.cn-hero{background:linear-gradient(135deg,rgba(0,210,200,.12),rgba(26,143,255,.08));padding:2rem 1.5rem;text-align:center;border-bottom:1px solid var(--cn-border)}
.cn-avatar{width:72px;height:72px;border-radius:18px;background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:700;color:#fff;margin:0 auto 1rem;box-shadow:0 0 0 4px rgba(0,210,200,.15)}
.cn-name{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:#fff}
.cn-spec{font-size:.8rem;color:var(--cn-teal);margin-top:4px}
.cn-info{padding:1.25rem 1.5rem}
.cn-row{display:flex;justify-content:space-between;align-items:flex-start;padding:.6rem 0;border-bottom:1px solid rgba(0,210,200,.05);font-size:.85rem}
.cn-row:last-child{border-bottom:none}
.cn-lbl{color:var(--cn-muted)}
.cn-val{color:var(--cn-text);font-weight:500;text-align:right;max-width:60%}
.cn-actions{padding:1rem 1.5rem;border-top:1px solid var(--cn-border);display:flex;flex-direction:column;gap:8px}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 16px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.85rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none;justify-content:center}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
.cn-btn-danger{background:rgba(255,94,122,.1);border:1px solid rgba(255,94,122,.2);color:var(--cn-error)}
.cn-sec-title{font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;color:#fff;margin-bottom:1rem}
.cn-table-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:14px;overflow:hidden;margin-bottom:1.25rem}
.cn-table{width:100%;border-collapse:collapse}
.cn-table th{padding:.75rem 1.25rem;font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);text-align:left;border-bottom:1px solid var(--cn-border);font-weight:500}
.cn-table td{padding:.85rem 1.25rem;font-size:.85rem;color:var(--cn-text);border-bottom:1px solid rgba(0,210,200,.05)}
.cn-table tr:last-child td{border-bottom:none}
.cn-table tbody tr:hover td{background:rgba(0,210,200,.03)}
.cn-badge{display:inline-flex;padding:3px 9px;border-radius:20px;font-size:.72rem;font-weight:500}
.cn-badge.pending{background:rgba(245,158,11,.15);color:#f59e0b}
.cn-badge.confirmed{background:rgba(26,143,255,.15);color:var(--cn-blue)}
.cn-badge.completed{background:rgba(16,185,129,.15);color:#10b981}
.cn-badge.cancelled{background:rgba(255,94,122,.15);color:var(--cn-error)}
.cn-empty{padding:2rem;text-align:center;color:var(--cn-muted);font-size:.85rem}
.cn-schedule-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:.75rem;margin-bottom:1.25rem}
.cn-schedule-pill{background:rgba(0,210,200,.06);border:1px solid var(--cn-border);border-radius:10px;padding:.75rem;text-align:center}
.cn-day{font-family:'Syne',sans-serif;font-size:.78rem;font-weight:600;color:var(--cn-teal);text-transform:uppercase;letter-spacing:.08em}
.cn-time{font-size:.8rem;color:var(--cn-muted);margin-top:4px}
</style>

<a href="{{ route('doctors.index') }}" class="cn-back">
    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Back to Doctors
</a>

<div class="cn-grid">
    <div>
        <div class="cn-card">
            <div class="cn-hero">
                <div class="cn-avatar">{{ strtoupper(substr($doctor->full_name,0,2)) }}</div>
                <div class="cn-name">{{ $doctor->full_name }}</div>
                <div class="cn-spec">{{ $doctor->specialty->name ?? '—' }}</div>
            </div>
            <div class="cn-info">
                <div class="cn-row"><span class="cn-lbl">Phone</span><span class="cn-val">{{ $doctor->phone ?? '—' }}</span></div>
                <div class="cn-row"><span class="cn-lbl">Email</span><span class="cn-val" style="font-size:.78rem">{{ $doctor->user->email ?? '—' }}</span></div>
                <div class="cn-row"><span class="cn-lbl">Patients</span><span class="cn-val">{{ $doctor->appointments->unique('patient_id')->count() }}</span></div>
                <div class="cn-row"><span class="cn-lbl">Appointments</span><span class="cn-val">{{ $doctor->appointments->count() }}</span></div>
                @if($doctor->bio)
                <div style="padding:.75rem 0;font-size:.82rem;color:var(--cn-muted);line-height:1.6;border-top:1px solid rgba(0,210,200,.05);margin-top:.25rem">{{ $doctor->bio }}</div>
                @endif
            </div>
            @hasrole('admin')
            <div class="cn-actions">
                <a href="{{ route('doctors.edit',$doctor) }}" class="cn-btn cn-btn-primary">Edit Doctor</a>
                <form method="POST" action="{{ route('doctors.destroy',$doctor) }}" onsubmit="return confirm('Delete this doctor?')">
                    @csrf @method('DELETE')
                    <button class="cn-btn cn-btn-danger" style="width:100%">Delete Doctor</button>
                </form>
            </div>
            @endhasrole
        </div>
    </div>

    <div>
        {{-- Schedule --}}
        <div class="cn-sec-title">Weekly Schedule</div>
        @if($doctor->schedules->count())
        <div class="cn-schedule-grid">
            @foreach($doctor->schedules as $s)
            <div class="cn-schedule-pill">
                <div class="cn-day">{{ ucfirst($s->day_of_week) }}</div>
                <div class="cn-time">{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}</div>
            </div>
            @endforeach
        </div>
        @else
        <div class="cn-table-card"><div class="cn-empty">No schedule set.</div></div>
        @endif

        {{-- Upcoming appointments --}}
        <div class="cn-sec-title" style="margin-top:1.5rem">Recent Appointments</div>
        <div class="cn-table-card">
            <table class="cn-table">
                <thead><tr><th>Patient</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($doctor->appointments->sortByDesc('scheduled_at')->take(6) as $a)
                    <tr>
                        <td>{{ $a->patient->full_name ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::parse($a->scheduled_at)->format('d M Y, H:i') }}</td>
                        <td><span class="cn-badge {{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="cn-empty">No appointments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-app-layout>