<x-app-layout>
<x-slot name="title">{{ isset($medicalRecord) ? 'Edit Record' : 'New Medical Record' }}</x-slot>
<style>
.cn-form-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:18px;max-width:760px;overflow:hidden}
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
.cn-input.err{border-color:var(--cn-error)}
.cn-err{font-size:.75rem;color:var(--cn-error)}
.cn-section{font-family:'Syne',sans-serif;font-size:.8rem;font-weight:600;color:var(--cn-teal);letter-spacing:.1em;text-transform:uppercase;margin:1.5rem 0 1rem;display:flex;align-items:center;gap:8px}
.cn-section::after{content:'';flex:1;height:1px;background:var(--cn-border)}
.cn-presc-row{background:rgba(5,15,28,.6);border:1px solid var(--cn-border);border-radius:12px;padding:1rem;margin-bottom:.75rem;display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:.75rem;align-items:end}
@media(max-width:700px){.cn-presc-row{grid-template-columns:1fr 1fr}}
.cn-remove-btn{background:rgba(255,94,122,.1);border:1px solid rgba(255,94,122,.2);color:var(--cn-error);border-radius:8px;padding:10px 12px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .15s}
.cn-remove-btn:hover{background:rgba(255,94,122,.2)}
.cn-add-btn{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:10px;background:rgba(0,210,200,.07);border:1px dashed rgba(0,210,200,.3);color:var(--cn-teal);font-size:.85rem;cursor:pointer;transition:all .15s;font-family:'DM Sans',sans-serif}
.cn-add-btn:hover{background:rgba(0,210,200,.12)}
.cn-footer{padding:1.25rem 2rem;border-top:1px solid var(--cn-border);display:flex;justify-content:flex-end;gap:10px}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff;box-shadow:0 6px 20px rgba(0,210,200,.25)}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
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
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
            <div class="cn-form-title">{{ isset($medicalRecord) ? 'Edit Medical Record' : 'New Medical Record' }}</div>
            <div class="cn-form-sub">{{ isset($medicalRecord) ? 'Update diagnosis and notes' : 'Record diagnosis and prescriptions' }}</div>
        </div>
    </div>

    <form method="POST" action="{{ isset($medicalRecord) ? route('medical-records.update', $medicalRecord) : route('medical-records.store') }}">
        @csrf
        @if(isset($medicalRecord)) @method('PATCH') @endif

        <div class="cn-body">
            <div class="cn-section">Patient & Doctor</div>
            <div class="cn-grid">
                <div class="cn-field">
                    <label class="cn-label">Patient <span class="cn-req">*</span></label>
                    <select name="patient_id" class="cn-sel {{ $errors->has('patient_id')?'err':'' }}" required>
                        <option value="">Select patient</option>
                        @foreach($patients as $p)
                        <option value="{{ $p->id }}" {{ old('patient_id', $appointment->patient_id ?? $medicalRecord->patient_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->full_name }}</option>
                        @endforeach
                    </select>
                    @error('patient_id')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Doctor <span class="cn-req">*</span></label>
                    <select name="doctor_id" class="cn-sel {{ $errors->has('doctor_id')?'err':'' }}" required>
                        <option value="">Select doctor</option>
                        @foreach($doctors as $d)
                        <option value="{{ $d->id }}" {{ old('doctor_id', $appointment->doctor_id ?? $medicalRecord->doctor_id ?? '') == $d->id ? 'selected' : '' }}>{{ $d->full_name }}</option>
                        @endforeach
                    </select>
                    @error('doctor_id')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Visit Date <span class="cn-req">*</span></label>
                    <input type="date" name="visit_date" class="cn-input {{ $errors->has('visit_date')?'err':'' }}"
                        value="{{ old('visit_date', isset($medicalRecord) ? \Carbon\Carbon::parse($medicalRecord->visit_date)->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                    @error('visit_date')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field cn-full">
                    <label class="cn-label">Diagnosis <span class="cn-req">*</span></label>
                    <textarea name="diagnosis" class="cn-input {{ $errors->has('diagnosis')?'err':'' }}" rows="2"
                        placeholder="e.g. Acute pharyngitis, Hypertension stage 1..." required>{{ old('diagnosis', $medicalRecord->diagnosis ?? '') }}</textarea>
                    @error('diagnosis')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field cn-full">
                    <label class="cn-label">Notes</label>
                    <textarea name="notes" class="cn-input" rows="3"
                        placeholder="Additional observations, instructions...">{{ old('notes', $medicalRecord->notes ?? '') }}</textarea>
                </div>
            </div>

            @if(!isset($medicalRecord))
            <div class="cn-section">Prescriptions</div>
            <div id="prescriptions-list"></div>
            <button type="button" class="cn-add-btn" onclick="addPrescription()">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Medicine
            </button>
            @endif
        </div>

        <div class="cn-footer">
            <a href="{{ route('medical-records.index') }}" class="cn-btn cn-btn-ghost">Cancel</a>
            <button type="submit" class="cn-btn cn-btn-primary">
                {{ isset($medicalRecord) ? 'Save Changes' : 'Create Record' }}
            </button>
        </div>
    </form>
</div>

<script>
const medicines = @json($medicines->map(fn($m) => ['id' => $m->id, 'name' => $m->name, 'quantity' => $m->quantity]));
let idx = 0;

function addPrescription() {
    const list = document.getElementById('prescriptions-list');
    const i = idx++;
    const opts = medicines.map(m =>
        `<option value="${m.id}">${m.name} (stock: ${m.quantity})</option>`
    ).join('');
    const row = document.createElement('div');
    row.className = 'cn-presc-row';
    row.id = 'presc-' + i;
    row.innerHTML = `
        <div class="cn-field">
            <label class="cn-label">Medicine</label>
            <select name="medicines[${i}][id]" class="cn-sel" required>
                <option value="">Select</option>${opts}
            </select>
        </div>
        <div class="cn-field">
            <label class="cn-label">Dosage</label>
            <input type="text" name="medicines[${i}][dosage]" class="cn-input" placeholder="e.g. 500mg x2/day" required>
        </div>
        <div class="cn-field">
            <label class="cn-label">Duration</label>
            <input type="text" name="medicines[${i}][duration]" class="cn-input" placeholder="e.g. 7 days" required>
        </div>
        <button type="button" class="cn-remove-btn" onclick="document.getElementById('presc-${i}').remove()">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    `;
    list.appendChild(row);
}
</script>
</x-app-layout>