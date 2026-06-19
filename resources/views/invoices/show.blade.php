<x-app-layout>
<x-slot name="title">Invoice #{{ str_pad($invoice->id,4,'0',STR_PAD_LEFT) }}</x-slot>
<style>
.cn-back{display:inline-flex;align-items:center;gap:6px;color:var(--cn-muted);font-size:.85rem;text-decoration:none;margin-bottom:1.5rem;transition:color .15s}
.cn-back:hover{color:var(--cn-teal)}
.cn-top-actions{display:flex;gap:8px;margin-bottom:1.5rem;justify-content:flex-end}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
.cn-btn-danger{background:rgba(255,94,122,.1);border:1px solid rgba(255,94,122,.2);color:var(--cn-error)}
.cn-btn-success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);color:#10b981}
.cn-btn-success:hover{background:rgba(16,185,129,.2)}
/* Invoice card */
.cn-invoice{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:18px;max-width:720px;overflow:hidden}
.cn-inv-header{padding:2rem;border-bottom:1px solid var(--cn-border);display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem}
.cn-inv-brand{display:flex;align-items:center;gap:10px}
.cn-inv-logo{width:42px;height:42px;border-radius:10px;overflow:hidden}
.cn-inv-logo img{width:100%;height:100%;object-fit:contain}
.cn-inv-name{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:#fff}
.cn-inv-tag{font-size:.65rem;letter-spacing:.2em;text-transform:uppercase;color:var(--cn-teal)}
.cn-inv-num{text-align:right}
.cn-inv-num-label{font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted)}
.cn-inv-num-val{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;color:#fff;margin-top:2px}
.cn-badge{display:inline-flex;padding:4px 14px;border-radius:20px;font-size:.8rem;font-weight:500}
.cn-badge.paid{background:rgba(16,185,129,.15);color:#10b981}
.cn-badge.unpaid{background:rgba(245,158,11,.15);color:#f59e0b}
.cn-badge.cancelled{background:rgba(255,94,122,.15);color:var(--cn-error)}
.cn-inv-body{padding:2rem}
.cn-inv-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:2rem}
@media(max-width:600px){.cn-inv-grid{grid-template-columns:1fr}}
.cn-inv-section-title{font-size:.7rem;letter-spacing:.15em;text-transform:uppercase;color:var(--cn-muted);margin-bottom:.75rem;font-weight:500}
.cn-inv-info-box{background:rgba(5,15,28,.5);border:1px solid var(--cn-border);border-radius:12px;padding:1.25rem}
.cn-inv-info-name{font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;color:#fff}
.cn-inv-info-detail{font-size:.82rem;color:var(--cn-muted);margin-top:5px;line-height:1.6}
.cn-inv-total{background:linear-gradient(135deg,rgba(0,210,200,.1),rgba(26,143,255,.06));border:1px solid rgba(0,210,200,.2);border-radius:14px;padding:1.5rem;text-align:center;margin-bottom:2rem}
.cn-inv-total-label{font-size:.75rem;letter-spacing:.15em;text-transform:uppercase;color:var(--cn-muted);margin-bottom:8px}
.cn-inv-total-amount{font-family:'Syne',sans-serif;font-size:2.5rem;font-weight:800;color:var(--cn-teal)}
.cn-inv-total-currency{font-size:1rem;color:var(--cn-muted);margin-left:6px}
.cn-inv-appt{background:rgba(5,15,28,.5);border:1px solid var(--cn-border);border-radius:12px;padding:1.25rem}
.cn-inv-appt-row{display:flex;justify-content:space-between;font-size:.85rem;padding:.4rem 0;border-bottom:1px solid rgba(0,210,200,.05)}
.cn-inv-appt-row:last-child{border-bottom:none}
.cn-inv-appt-label{color:var(--cn-muted)}
.cn-inv-appt-val{color:var(--cn-text);font-weight:500}
.cn-inv-footer{padding:1.25rem 2rem;border-top:1px solid var(--cn-border);display:flex;justify-content:flex-end;gap:8px}

/* Print styles */
@media print {
    body { background: #fff !important; color: #000 !important; }
    .cn-sidebar, .cn-topbar, .cn-back, .cn-top-actions, .cn-inv-footer, .no-print { display: none !important; }
    .cn-main { margin-left: 0 !important; }
    .cn-invoice { border: 1px solid #ddd !important; background: #fff !important; max-width: 100% !important; }
    .cn-inv-header, .cn-inv-body { background: #fff !important; color: #000 !important; }
    .cn-inv-name, .cn-inv-num-val, .cn-inv-info-name, .cn-inv-total-amount { color: #000 !important; }
    .cn-inv-info-detail, .cn-inv-appt-label, .cn-inv-total-label, .cn-inv-section-title { color: #555 !important; }
    .cn-inv-total { background: #f0fffe !important; border-color: #00d2c8 !important; }
    .cn-inv-info-box, .cn-inv-appt { background: #f9f9f9 !important; border-color: #ddd !important; }
}
</style>

<a href="{{ route('invoices.index') }}" class="cn-back no-print">
    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Back to Invoices
</a>

<div class="cn-top-actions no-print">
    <button onclick="window.print()" class="cn-btn cn-btn-ghost">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
        Print
    </button>
    @if($invoice->status === 'unpaid')
    @hasrole('admin|receptionist')
    <button onclick="markPaid()" class="cn-btn cn-btn-success">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        Mark as Paid
    </button>
    @endhasrole
    @endif
    @hasrole('admin|receptionist')
    <a href="{{ route('invoices.edit',$invoice) }}" class="cn-btn cn-btn-ghost">Edit</a>
    @endhasrole
</div>

<div class="cn-invoice">
    <div class="cn-inv-header">
        <div class="cn-inv-brand">
            <div class="cn-inv-logo">
                <img src="{{ asset('images/curanet-logo.png') }}" alt="{{ $invoice->clinic?->displayName() ?? 'Clinic' }}">
            </div>
            <div>
                <div class="cn-inv-name">{{ $invoice->clinic?->displayName() ?? 'Clinic' }}</div>
                <div class="cn-inv-tag">Clinic ERP</div>
            </div>
        </div>
        <div class="cn-inv-num">
            <div class="cn-inv-num-label">Invoice</div>
            <div class="cn-inv-num-val">#{{ str_pad($invoice->id,4,'0',STR_PAD_LEFT) }}</div>
            <span class="cn-badge {{ $invoice->status }}" style="margin-top:8px">{{ ucfirst($invoice->status) }}</span>
        </div>
    </div>

    <div class="cn-inv-body">
        <div class="cn-inv-grid">
            <div>
                <div class="cn-inv-section-title">Billed To</div>
                <div class="cn-inv-info-box">
                    <div class="cn-inv-info-name">{{ $invoice->patient->full_name ?? '—' }}</div>
                    <div class="cn-inv-info-detail">
                        {{ $invoice->patient->phone ?? '' }}<br>
                        {{ $invoice->patient->address ?? '' }}<br>
                        Blood type: {{ $invoice->patient->blood_type ?? 'Unknown' }}
                    </div>
                </div>
            </div>
            <div>
                <div class="cn-inv-section-title">Invoice Details</div>
                <div class="cn-inv-info-box">
                    <div class="cn-inv-info-detail" style="line-height:2">
                        <span style="color:var(--cn-muted)">Issue Date:</span> <span style="color:#fff;font-weight:500">{{ \Carbon\Carbon::parse($invoice->issued_at)->format('d M Y') }}</span><br>
                        <span style="color:var(--cn-muted)">Issued by:</span> <span style="color:#fff;font-weight:500">{{ $invoice->user->name ?? 'System' }}</span><br>
                        <span style="color:var(--cn-muted)">Doctor:</span> <span style="color:#fff;font-weight:500">{{ $invoice->appointment->doctor->full_name ?? '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="cn-inv-total">
            <div class="cn-inv-total-label">Total Amount Due</div>
            <div>
                <span class="cn-inv-total-amount">{{ number_format($invoice->amount, 2) }}</span>
                <span class="cn-inv-total-currency">DT</span>
            </div>
        </div>

        @if($invoice->appointment)
        <div class="cn-inv-section-title">Appointment Details</div>
        <div class="cn-inv-appt">
            <div class="cn-inv-appt-row">
                <span class="cn-inv-appt-label">Appointment #</span>
                <span class="cn-inv-appt-val">#{{ str_pad($invoice->appointment->id,4,'0',STR_PAD_LEFT) }}</span>
            </div>
            <div class="cn-inv-appt-row">
                <span class="cn-inv-appt-label">Date</span>
                <span class="cn-inv-appt-val">{{ \Carbon\Carbon::parse($invoice->appointment->scheduled_at)->format('d M Y, H:i') }}</span>
            </div>
            <div class="cn-inv-appt-row">
                <span class="cn-inv-appt-label">Doctor</span>
                <span class="cn-inv-appt-val">{{ $invoice->appointment->doctor->full_name ?? '—' }}</span>
            </div>
            <div class="cn-inv-appt-row">
                <span class="cn-inv-appt-label">Specialty</span>
                <span class="cn-inv-appt-val">{{ $invoice->appointment->doctor->specialty->name ?? '—' }}</span>
            </div>
        </div>
        @endif
    </div>

    <div class="cn-inv-footer no-print">
        @hasrole('admin|receptionist')
        <form method="POST" action="{{ route('invoices.destroy',$invoice) }}" onsubmit="return confirm('Delete this invoice?')">
            @csrf @method('DELETE')
            <button class="cn-btn cn-btn-danger">Delete</button>
        </form>
        @endhasrole
    </div>
</div>

<script>
function markPaid() {
    fetch('{{ route("invoices.paid", $invoice) }}', {
        method:'PATCH',
        headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json'}
    }).then(r=>r.json()).then(d=>{ if(d.success) location.reload(); });
}
</script>
</x-app-layout>
