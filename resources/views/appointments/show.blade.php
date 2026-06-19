<x-app-layout>
<x-slot name="title">Appointment #{{ str_pad($appointment->id,4,'0',STR_PAD_LEFT) }}</x-slot>
<style>
.cn-back{display:inline-flex;align-items:center;gap:6px;color:var(--cn-muted);font-size:.85rem;text-decoration:none;margin-bottom:1.5rem;transition:color .15s}
.cn-back:hover{color:var(--cn-teal)}
.cn-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem}
@media(max-width:800px){.cn-grid{grid-template-columns:1fr}}
.cn-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:16px;overflow:hidden}
.cn-card-head{padding:1.25rem 1.5rem;border-bottom:1px solid var(--cn-border);font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:space-between}
.cn-info-list{padding:1.25rem 1.5rem}
.cn-info-row{display:flex;justify-content:space-between;padding:.65rem 0;border-bottom:1px solid rgba(0,210,200,.05);font-size:.875rem}
.cn-info-row:last-child{border-bottom:none}
.cn-info-label{color:var(--cn-muted)}
.cn-info-val{color:var(--cn-text);font-weight:500}
.cn-badge{display:inline-flex;padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:600}
.cn-badge.pending{background:rgba(245,158,11,.15);color:#f59e0b}
.cn-badge.confirmed{background:rgba(26,143,255,.15);color:var(--cn-blue)}
.cn-badge.completed{background:rgba(16,185,129,.15);color:#10b981}
.cn-badge.cancelled{background:rgba(255,94,122,.15);color:var(--cn-error)}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.85rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
.cn-btn-danger{background:rgba(255,94,122,.1);border:1px solid rgba(255,94,122,.2);color:var(--cn-error)}
.cn-actions{padding:1rem 1.5rem;border-top:1px solid var(--cn-border);display:flex;gap:8px;flex-wrap:wrap}
.cn-notes{padding:1.25rem 1.5rem;font-size:.875rem;color:var(--cn-muted);line-height:1.65}
</style>

<a href="{{ route('appointments.index') }}" class="cn-back">
    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Back to Appointments
</a>

<div class="cn-grid">
    <div class="cn-card">
        <div class="cn-card-head">
            Appointment Details
            <span class="cn-badge {{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span>
        </div>
        <div class="cn-info-list">
            <div class="cn-info-row"><span class="cn-info-label">ID</span><span class="cn-info-val">#{{ str_pad($appointment->id,4,'0',STR_PAD_LEFT) }}</span></div>
            <div class="cn-info-row"><span class="cn-info-label">Date & Time</span><span class="cn-info-val">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('d M Y, H:i') }}</span></div>
            <div class="cn-info-row"><span class="cn-info-label">Created</span><span class="cn-info-val">{{ $appointment->created_at->format('d M Y') }}</span></div>
        </div>
        @if($appointment->notes)
        <div class="cn-notes">{{ $appointment->notes }}</div>
        @endif
        @hasrole('admin|receptionist')
        <div class="cn-actions">
            <a href="{{ route('appointments.edit', $appointment) }}" class="cn-btn cn-btn-ghost">Edit</a>
            <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" onsubmit="return confirm('Delete?')">
                @csrf @method('DELETE')
                <button class="cn-btn cn-btn-danger">Delete</button>
            </form>
        </div>
        @endhasrole
    </div>

    <div style="display:flex;flex-direction:column;gap:1rem;">
        <div class="cn-card">
            <div class="cn-card-head">Patient</div>
            <div class="cn-info-list">
                <div class="cn-info-row"><span class="cn-info-label">Name</span><span class="cn-info-val">{{ $appointment->patient->full_name ?? '—' }}</span></div>
                <div class="cn-info-row"><span class="cn-info-label">Phone</span><span class="cn-info-val">{{ $appointment->patient->phone ?? '—' }}</span></div>
                <div class="cn-info-row"><span class="cn-info-label">Blood Type</span><span class="cn-info-val">{{ $appointment->patient->blood_type ?? '—' }}</span></div>
            </div>
            <div class="cn-actions">
                <a href="{{ route('patients.show', $appointment->patient_id) }}" class="cn-btn cn-btn-ghost">View Patient</a>
            </div>
        </div>

        <div class="cn-card">
            <div class="cn-card-head">Doctor</div>
            <div class="cn-info-list">
                <div class="cn-info-row"><span class="cn-info-label">Name</span><span class="cn-info-val">{{ $appointment->doctor->full_name ?? '—' }}</span></div>
                <div class="cn-info-row"><span class="cn-info-label">Specialty</span><span class="cn-info-val" style="color:var(--cn-teal);">{{ $appointment->doctor->specialty->name ?? '—' }}</span></div>
                <div class="cn-info-row"><span class="cn-info-label">Phone</span><span class="cn-info-val">{{ $appointment->doctor->phone ?? '—' }}</span></div>
            </div>
            <div class="cn-actions">
                <a href="{{ route('doctors.show', $appointment->doctor_id) }}" class="cn-btn cn-btn-ghost">View Doctor</a>
            </div>
        </div>
    </div>
</div>
</x-app-layout>