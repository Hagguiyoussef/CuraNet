<x-app-layout>
<x-slot name="title">{{ isset($appointment) ? 'Edit Appointment' : 'Book Appointment' }}</x-slot>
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
</style>

@if($errors->any())
<div style="background:rgba(255,94,122,.08);border:1px solid rgba(255,94,122,.25);border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;color:var(--cn-error);font-size:.85rem;">
    <strong>Please fix:</strong>
    <ul style="margin-top:.5rem;padding-left:1.25rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div class="cn-form-card">
    <div class="cn-form-header">
        <div class="cn-form-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <div class="cn-form-title">{{ isset($appointment) ? 'Edit Appointment' : 'Book New Appointment' }}</div>
            <div class="cn-form-sub">{{ isset($appointment) ? 'Update appointment details' : 'Schedule a new patient appointment' }}</div>
        </div>
    </div>

    <form method="POST" action="{{ isset($appointment) ? route('appointments.update',$appointment) : route('appointments.store') }}">
        @csrf
        @if(isset($appointment)) @method('PATCH') @endif
        <div class="cn-body">
            <div class="cn-grid">
                <div class="cn-field">
                    <label class="cn-label">Patient <span class="cn-req">*</span></label>
                    <select name="patient_id" class="cn-sel {{ $errors->has('patient_id')?'err':'' }}" required>
                        <option value="">Select patient</option>
                        @foreach($patients as $p)
                        <option value="{{ $p->id }}" {{ old('patient_id',$appointment->patient_id??'')==$p->id?'selected':'' }}>{{ $p->full_name }}</option>
                        @endforeach
                    </select>
                    @error('patient_id')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Doctor <span class="cn-req">*</span></label>
                    <select name="doctor_id" class="cn-sel {{ $errors->has('doctor_id')?'err':'' }}" required>
                        <option value="">Select doctor</option>
                        @foreach($doctors as $d)
                        <option value="{{ $d->id }}" {{ old('doctor_id',$appointment->doctor_id??'')==$d->id?'selected':'' }}>{{ $d->full_name }} — {{ $d->specialty->name ?? '' }}</option>
                        @endforeach
                    </select>
                    @error('doctor_id')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Date & Time <span class="cn-req">*</span></label>
                    <input type="datetime-local" name="scheduled_at" class="cn-input {{ $errors->has('scheduled_at')?'err':'' }}"
                        value="{{ old('scheduled_at', isset($appointment) ? \Carbon\Carbon::parse($appointment->scheduled_at)->format('Y-m-d\TH:i') : '') }}" required>
                    @error('scheduled_at')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                @if(isset($appointment))
                <div class="cn-field">
                    <label class="cn-label">Status</label>
                    <select name="status" class="cn-sel">
                        @foreach(['pending','confirmed','completed','cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status',$appointment->status)===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="cn-field cn-full">
                    <label class="cn-label">Notes</label>
                    <textarea name="notes" class="cn-input" rows="3" placeholder="Optional notes...">{{ old('notes',$appointment->notes??'') }}</textarea>
                </div>
            </div>
        </div>
        <div class="cn-footer">
            <a href="{{ route('appointments.index') }}" class="cn-btn cn-btn-ghost">Cancel</a>
            <button type="submit" class="cn-btn cn-btn-primary">{{ isset($appointment) ? 'Save Changes' : 'Book Appointment' }}</button>
        </div>
    </form>
</div>
</x-app-layout>