<x-app-layout>
<x-slot name="title">{{ isset($invoice) ? 'Edit Invoice' : 'New Invoice' }}</x-slot>
<style>
.cn-form-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:18px;max-width:620px;overflow:hidden}
.cn-form-header{padding:1.5rem 2rem;border-bottom:1px solid var(--cn-border);display:flex;align-items:center;gap:12px}
.cn-form-icon{width:40px;height:40px;border-radius:10px;background:rgba(0,210,200,.1);display:flex;align-items:center;justify-content:center;color:var(--cn-teal)}
.cn-form-title{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:#fff}
.cn-form-sub{font-size:.78rem;color:var(--cn-muted);margin-top:2px}
.cn-body{padding:2rem}
.cn-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem}
@media(max-width:600px){.cn-grid{grid-template-columns:1fr}}
.cn-full{grid-column:1/-1}
.cn-field{display:flex;flex-direction:column;gap:7px}
.cn-label{font-size:.75rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:#7a9ab8}
.cn-req{color:var(--cn-error)}
.cn-input,.cn-sel{background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:11px 14px;font-family:'DM Sans',sans-serif;font-size:.9rem;color:var(--cn-text);outline:none;transition:border-color .2s;width:100%}
.cn-input:focus,.cn-sel:focus{border-color:var(--cn-teal);box-shadow:0 0 0 3px rgba(0,210,200,.1)}
.cn-input.err,.cn-sel.err{border-color:var(--cn-error)}
.cn-err{font-size:.75rem;color:var(--cn-error)}
.cn-footer{padding:1.25rem 2rem;border-top:1px solid var(--cn-border);display:flex;justify-content:flex-end;gap:10px}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff;box-shadow:0 6px 20px rgba(0,210,200,.25)}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
.cn-appt-info{background:rgba(0,210,200,.05);border:1px solid rgba(0,210,200,.15);border-radius:10px;padding:.85rem 1rem;font-size:.82rem;color:var(--cn-teal);margin-top:.5rem;display:none}
</style>

@if($errors->any())
<div style="background:rgba(255,94,122,.08);border:1px solid rgba(255,94,122,.25);border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;color:var(--cn-error);font-size:.85rem">
    <strong>Please fix:</strong>
    <ul style="margin-top:.5rem;padding-left:1.25rem">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div class="cn-form-card">
    <div class="cn-form-header">
        <div class="cn-form-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 2.5 2 2.5-2 3.5 2z"/></svg>
        </div>
        <div>
            <div class="cn-form-title">{{ isset($invoice) ? 'Edit Invoice' : 'New Invoice' }}</div>
            <div class="cn-form-sub">{{ isset($invoice) ? 'Update invoice details' : 'Generate invoice for a completed appointment' }}</div>
        </div>
    </div>

    <form method="POST" action="{{ isset($invoice) ? route('invoices.update',$invoice) : route('invoices.store') }}">
        @csrf
        @if(isset($invoice)) @method('PATCH') @endif
        <div class="cn-body">
            <div class="cn-grid">

                @if(!isset($invoice))
                <div class="cn-field cn-full">
                    <label class="cn-label">Appointment <span class="cn-req">*</span></label>
                    <select name="appointment_id" id="appt-sel" class="cn-sel {{ $errors->has('appointment_id')?'err':'' }}" required onchange="fillPatient(this)">
                        <option value="">Select completed appointment</option>
                        @foreach($appointments as $a)
                        <option value="{{ $a->id }}"
                            data-patient="{{ $a->patient_id }}"
                            data-label="{{ $a->patient->full_name }} — {{ $a->doctor->full_name }} ({{ \Carbon\Carbon::parse($a->scheduled_at)->format('d M Y') }})"
                            {{ isset($selected) && $selected->id === $a->id ? 'selected' : '' }}>
                            {{ $a->patient->full_name }} — {{ $a->doctor->full_name }} ({{ \Carbon\Carbon::parse($a->scheduled_at)->format('d M Y') }})
                        </option>
                        @endforeach
                    </select>
                    @error('appointment_id')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field cn-full">
                    <label class="cn-label">Patient <span class="cn-req">*</span></label>
                    <select name="patient_id" id="patient-sel" class="cn-sel {{ $errors->has('patient_id')?'err':'' }}" required>
                        <option value="">Auto-filled from appointment</option>
                        @foreach($patients as $p)
                        <option value="{{ $p->id }}" {{ isset($selected) && $selected->patient_id == $p->id ? 'selected' : '' }}>{{ $p->full_name }}</option>
                        @endforeach
                    </select>
                    @error('patient_id')<span class="cn-err">{{ $message }}</span>@enderror
                </div>
                @endif

                <div class="cn-field">
                    <label class="cn-label">Amount (DT) <span class="cn-req">*</span></label>
                    <input type="number" name="amount" step="0.01" min="0" class="cn-input {{ $errors->has('amount')?'err':'' }}"
                        value="{{ old('amount', $invoice->amount ?? '') }}" placeholder="0.00" required>
                    @error('amount')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Issue Date <span class="cn-req">*</span></label>
                    <input type="date" name="issued_at" class="cn-input {{ $errors->has('issued_at')?'err':'' }}"
                        value="{{ old('issued_at', isset($invoice) ? \Carbon\Carbon::parse($invoice->issued_at)->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                    @error('issued_at')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field cn-full">
                    <label class="cn-label">Status <span class="cn-req">*</span></label>
                    <select name="status" class="cn-sel" required>
                        @foreach(['unpaid','paid','cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status', $invoice->status ?? 'unpaid') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- CNAM Section --}}
                <div class="cn-full" style="border-top:1px solid var(--cn-border);padding-top:1.25rem;margin-top:.25rem">
                    <div style="font-family:'Syne',sans-serif;font-size:.8rem;font-weight:600;color:var(--cn-teal);letter-spacing:.1em;text-transform:uppercase;margin-bottom:1rem">CNAM — Tiers Payant</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem">
                        <div class="cn-field">
                            <label class="cn-label">Tiers Payant</label>
                            <select name="is_tiers_payant" class="cn-sel" id="tiers-payant-sel" onchange="toggleCnam(this)">
                                <option value="0" {{ old('is_tiers_payant', $invoice->is_tiers_payant ?? 0) == 0 ? 'selected' : '' }}>Non</option>
                                <option value="1" {{ old('is_tiers_payant', $invoice->is_tiers_payant ?? 0) == 1 ? 'selected' : '' }}>Oui</option>
                            </select>
                        </div>
                        <div class="cn-field">
                            <label class="cn-label">Code Acte CNAM</label>
                            <input type="text" name="code_acte" class="cn-sel"
                                value="{{ old('code_acte', $invoice->code_acte ?? '') }}"
                                placeholder="ex: C, CS..." id="code-acte-input"
                                onblur="fetchActe(this.value)">
                        </div>
                        <div class="cn-field">
                            <label class="cn-label">Timbre Fiscal (DT)</label>
                            <input type="number" name="timbre_fiscal" step="0.001" class="cn-sel"
                                value="{{ old('timbre_fiscal', $invoice->timbre_fiscal ?? 1.000) }}">
                        </div>
                        <div class="cn-field" id="cnam-fields" style="{{ old('is_tiers_payant', $invoice->is_tiers_payant ?? 0) == 1 ? '' : 'display:none' }}">
                            <label class="cn-label">Part CNAM (DT)</label>
                            <input type="number" name="montant_cnam" step="0.001" class="cn-sel" id="montant-cnam"
                                value="{{ old('montant_cnam', $invoice->montant_cnam ?? '') }}" placeholder="0.000">
                        </div>
                        <div class="cn-field" id="patient-fields" style="{{ old('is_tiers_payant', $invoice->is_tiers_payant ?? 0) == 1 ? '' : 'display:none' }}">
                            <label class="cn-label">Part Patient (DT)</label>
                            <input type="number" name="montant_patient" step="0.001" class="cn-sel" id="montant-patient"
                                value="{{ old('montant_patient', $invoice->montant_patient ?? '') }}" placeholder="0.000">
                        </div>
                        <div class="cn-field">
                            <label class="cn-label">Retenue Source (3%)</label>
                            <input type="number" name="retenue_source" step="0.001" class="cn-sel"
                                value="{{ old('retenue_source', $invoice->retenue_source ?? 0) }}" placeholder="0.000">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cn-footer">
            <a href="{{ route('invoices.index') }}" class="cn-btn cn-btn-ghost">Cancel</a>
            <button type="submit" class="cn-btn cn-btn-primary">{{ isset($invoice) ? 'Save Changes' : 'Create Invoice' }}</button>
        </div>
    </form>
</div>

<script>
function toggleCnam(sel) {
    const show = sel.value === '1';
    document.getElementById('cnam-fields').style.display   = show ? '' : 'none';
    document.getElementById('patient-fields').style.display = show ? '' : 'none';
}

function fetchActe(code) {
    if (!code) return;
    fetch(`/cnam/acte?code=${code}`)
    .then(r => r.json())
    .then(acte => {
        if (acte) {
            document.getElementById('montant-cnam').value    = acte.tarif_cnam;
            document.getElementById('montant-patient').value = acte.tarif_patient;
        }
    });
}
</script>
</x-app-layout>