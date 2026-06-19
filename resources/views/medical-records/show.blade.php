<x-app-layout>
<x-slot name="title">Medical Record</x-slot>
<style>
.cn-back{display:inline-flex;align-items:center;gap:6px;color:var(--cn-muted);font-size:.85rem;text-decoration:none;margin-bottom:1.5rem;transition:color .15s}
.cn-back:hover{color:var(--cn-teal)}
.cn-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:18px;max-width:720px;overflow:hidden}
.cn-header{padding:1.5rem 2rem;border-bottom:1px solid var(--cn-border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem}
.cn-title{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:#fff}
.cn-date{font-size:.82rem;color:var(--cn-teal)}
.cn-body{padding:2rem}
.cn-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem}
@media(max-width:600px){.cn-info-grid{grid-template-columns:1fr}}
.cn-info-box{background:rgba(5,15,28,.6);border:1px solid var(--cn-border);border-radius:12px;padding:1.25rem}
.cn-info-label{font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);margin-bottom:6px}
.cn-info-val{font-size:.95rem;color:#fff;font-weight:500}
.cn-info-sub{font-size:.78rem;color:var(--cn-teal);margin-top:3px}
.cn-block{margin-bottom:1.5rem}
.cn-block-title{font-family:'Syne',sans-serif;font-size:.85rem;font-weight:600;color:var(--cn-teal);text-transform:uppercase;letter-spacing:.1em;margin-bottom:.75rem}
.cn-diag{background:rgba(0,210,200,.05);border:1px solid rgba(0,210,200,.15);border-radius:12px;padding:1.25rem;font-size:.9rem;color:var(--cn-text);line-height:1.7}
.cn-notes{background:rgba(5,15,28,.6);border:1px solid var(--cn-border);border-radius:12px;padding:1.25rem;font-size:.875rem;color:var(--cn-muted);line-height:1.7}
.cn-presc-table{width:100%;border-collapse:collapse}
.cn-presc-table th{padding:.65rem 1rem;font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);text-align:left;border-bottom:1px solid var(--cn-border);font-weight:500}
.cn-presc-table td{padding:.85rem 1rem;font-size:.875rem;color:var(--cn-text);border-bottom:1px solid rgba(0,210,200,.05)}
.cn-presc-table tr:last-child td{border-bottom:none}
.cn-presc-wrap{background:rgba(5,15,28,.6);border:1px solid var(--cn-border);border-radius:12px;overflow:hidden}
.cn-footer{padding:1.25rem 2rem;border-top:1px solid var(--cn-border);display:flex;justify-content:flex-end;gap:8px}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.85rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
.cn-btn-danger{background:rgba(255,94,122,.1);border:1px solid rgba(255,94,122,.2);color:var(--cn-error)}
</style>

<a href="{{ route('medical-records.index') }}" class="cn-back">
    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Back to Records
</a>

<div class="cn-card">
    <div class="cn-header">
        <div class="cn-title">Medical Record #{{ str_pad($medicalRecord->id,4,'0',STR_PAD_LEFT) }}</div>
        <div class="cn-date">{{ \Carbon\Carbon::parse($medicalRecord->visit_date)->format('d M Y') }}</div>
    </div>
    <div class="cn-body">
        <div class="cn-info-grid">
            <div class="cn-info-box">
                <div class="cn-info-label">Patient</div>
                <div class="cn-info-val">{{ $medicalRecord->patient->full_name ?? '—' }}</div>
                <div class="cn-info-sub">{{ $medicalRecord->patient->blood_type ?? '' }} · {{ $medicalRecord->patient->phone ?? '' }}</div>
            </div>
            <div class="cn-info-box">
                <div class="cn-info-label">Doctor</div>
                <div class="cn-info-val">{{ $medicalRecord->doctor->full_name ?? '—' }}</div>
                <div class="cn-info-sub">{{ $medicalRecord->doctor->specialty->name ?? '' }}</div>
            </div>
        </div>

        <div class="cn-block">
            <div class="cn-block-title">Diagnosis</div>
            <div class="cn-diag">{{ $medicalRecord->diagnosis }}</div>
        </div>

        @if($medicalRecord->notes)
        <div class="cn-block">
            <div class="cn-block-title">Notes</div>
            <div class="cn-notes">{{ $medicalRecord->notes }}</div>
        </div>
        @endif

        <div class="cn-block">
            <div class="cn-block-title">Prescriptions ({{ $medicalRecord->prescriptions->count() }})</div>
            @if($medicalRecord->prescriptions->count())
            <div class="cn-presc-wrap">
                <table class="cn-presc-table">
                    <thead><tr><th>Medicine</th><th>Dosage</th><th>Duration</th></tr></thead>
                    <tbody>
                        @foreach($medicalRecord->prescriptions as $p)
                        <tr>
                            <td>{{ $p->medicine->name ?? '—' }}</td>
                            <td>{{ $p->dosage }}</td>
                            <td>{{ $p->duration }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div style="color:var(--cn-muted);font-size:.875rem">No prescriptions for this record.</div>
            @endif
        </div>
    </div>
    <div class="cn-footer">
        @hasrole('admin|doctor')
        <a href="{{ route('medical-records.edit', $medicalRecord) }}" class="cn-btn cn-btn-ghost">Edit</a>
        <form method="POST" action="{{ route('medical-records.destroy', $medicalRecord) }}" onsubmit="return confirm('Delete this record?')">
            @csrf @method('DELETE')
            <button class="cn-btn cn-btn-danger">Delete</button>
        </form>
        @endhasrole
    </div>
</div>
</x-app-layout>