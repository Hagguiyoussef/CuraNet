<x-app-layout>
<x-slot name="title">{{ isset($doctor) ? 'Edit Doctor' : 'Add Doctor' }}</x-slot>
<style>
.cn-form-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:18px;max-width:680px;overflow:hidden}
.cn-form-header{padding:1.5rem 2rem;border-bottom:1px solid var(--cn-border);display:flex;align-items:center;gap:12px}
.cn-form-header-icon{width:40px;height:40px;border-radius:10px;background:rgba(0,210,200,.1);display:flex;align-items:center;justify-content:center;color:var(--cn-teal)}
.cn-form-title{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:#fff}
.cn-form-sub{font-size:.78rem;color:var(--cn-muted);margin-top:2px}
.cn-form-body{padding:2rem}
.cn-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem}
@media(max-width:600px){.cn-form-grid{grid-template-columns:1fr}}
.cn-full{grid-column:1/-1}
.cn-field{display:flex;flex-direction:column;gap:7px}
.cn-label{font-size:.75rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:#7a9ab8}
.cn-label .req{color:var(--cn-error)}
.cn-input,.cn-sel{background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:11px 14px;font-family:'DM Sans',sans-serif;font-size:.9rem;color:var(--cn-text);outline:none;transition:border-color .2s;width:100%}
.cn-input:focus,.cn-sel:focus{border-color:var(--cn-teal);box-shadow:0 0 0 3px rgba(0,210,200,.1)}
.cn-input.err,.cn-sel.err{border-color:var(--cn-error)}
.cn-err{font-size:.75rem;color:var(--cn-error)}
.cn-divider{padding:0 2rem;border-bottom:1px solid var(--cn-border);padding-bottom:1.5rem;margin-bottom:1.5rem}
.cn-section-label{font-family:'Syne',sans-serif;font-size:.8rem;font-weight:600;color:var(--cn-teal);letter-spacing:.1em;text-transform:uppercase;margin-bottom:1rem}
.cn-form-footer{padding:1.25rem 2rem;border-top:1px solid var(--cn-border);display:flex;justify-content:flex-end;gap:10px}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff;box-shadow:0 6px 20px rgba(0,210,200,.25)}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
</style>

@if($errors->any())
<div style="background:rgba(255,94,122,.08);border:1px solid rgba(255,94,122,.25);border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;color:var(--cn-error);font-size:.85rem;">
    <strong>Please fix:</strong>
    <ul style="margin-top:.5rem;padding-left:1.25rem;">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

<div class="cn-form-card">
    <div class="cn-form-header">
        <div class="cn-form-header-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <div>
            <div class="cn-form-title">{{ isset($doctor) ? 'Edit Doctor' : 'Add New Doctor' }}</div>
            <div class="cn-form-sub">{{ isset($doctor) ? 'Update doctor profile' : 'Register a new doctor in the system' }}</div>
        </div>
    </div>

    <form method="POST" action="{{ isset($doctor) ? route('doctors.update', $doctor) : route('doctors.store') }}">
        @csrf
        @if(isset($doctor)) @method('PATCH') @endif

        <div class="cn-form-body">

            <div class="cn-section-label">Profile Information</div>
            <div class="cn-form-grid">
                <div class="cn-field cn-full">
                    <label class="cn-label">Full Name <span class="req">*</span></label>
                    <input type="text" name="full_name" class="cn-input {{ $errors->has('full_name') ? 'err' : '' }}"
                        value="{{ old('full_name', $doctor->full_name ?? '') }}" placeholder="Dr. First Last" required>
                    @error('full_name')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Specialty <span class="req">*</span></label>
                    <select name="specialty_id" class="cn-sel {{ $errors->has('specialty_id') ? 'err' : '' }}" required>
                        <option value="">Select specialty</option>
                        @foreach($specialties as $s)
                            <option value="{{ $s->id }}" {{ old('specialty_id', $doctor->specialty_id ?? '') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                    @error('specialty_id')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Phone</label>
                    <input type="text" name="phone" class="cn-input"
                        value="{{ old('phone', $doctor->phone ?? '') }}" placeholder="+216 XX XXX XXX">
                </div>

                <div class="cn-field cn-full">
                    <label class="cn-label">Bio</label>
                    <textarea name="bio" class="cn-input" rows="3"
                        placeholder="Short description about the doctor...">{{ old('bio', $doctor->bio ?? '') }}</textarea>
                </div>

                {{-- CNAM --}}
                <div class="cn-full" style="border-top:1px solid var(--cn-border);padding-top:1.25rem;margin-top:.25rem">
                    <div style="font-family:'Syne',sans-serif;font-size:.8rem;font-weight:600;color:var(--cn-teal);letter-spacing:.1em;text-transform:uppercase;margin-bottom:1rem">CNAM</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem">
                        <div class="cn-field">
                            <label class="cn-label">Code Conventionnel</label>
                            <input type="text" name="code_conventionnel" class="cn-input"
                                value="{{ old('code_conventionnel', $doctor->code_conventionnel ?? '') }}"
                                placeholder="ex: 12345678">
                        </div>
                        <div class="cn-field">
                            <label class="cn-label">Spécialité CNAM</label>
                            <input type="text" name="specialite_cnam" class="cn-input"
                                value="{{ old('specialite_cnam', $doctor->specialite_cnam ?? '') }}"
                                placeholder="ex: MG, SP, PED...">
                        </div>
                    </div>
                </div>
            </div>

            @if(!isset($doctor))
            <div style="border-top:1px solid var(--cn-border);margin:1.5rem 0;"></div>
            <div class="cn-section-label">Account Credentials</div>
            <div class="cn-form-grid">
                <div class="cn-field cn-full">
                    <label class="cn-label">Email <span class="req">*</span></label>
                    <input type="email" name="email" class="cn-input {{ $errors->has('email') ? 'err' : '' }}"
                        value="{{ old('email') }}" placeholder="doctor@clinic.com" required>
                    @error('email')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Password <span class="req">*</span></label>
                    <input type="password" name="password" class="cn-input {{ $errors->has('password') ? 'err' : '' }}"
                        placeholder="Min. 8 characters" required>
                    @error('password')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Confirm Password <span class="req">*</span></label>
                    <input type="password" name="password_confirmation" class="cn-input" placeholder="Repeat password" required>
                </div>
            </div>
            @endif

        </div>

        <div class="cn-form-footer">
            <a href="{{ route('doctors.index') }}" class="cn-btn cn-btn-ghost">Cancel</a>
            <button type="submit" class="cn-btn cn-btn-primary">
                {{ isset($doctor) ? 'Save Changes' : 'Add Doctor' }}
            </button>
        </div>
    </form>
</div>
</x-app-layout>
