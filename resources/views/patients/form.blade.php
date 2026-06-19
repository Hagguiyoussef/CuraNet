<x-app-layout>
    <x-slot name="title">{{ isset($patient) ? 'Edit Patient' : 'Add Patient' }}</x-slot>

    <style>
        .cn-form-card {
            background: var(--cn-surface2);
            border: 1px solid var(--cn-border);
            border-radius: 18px;
            max-width: 700px;
            overflow: hidden;
        }

        .cn-form-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--cn-border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .cn-form-header-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: rgba(0,210,200,0.1);
            display: flex; align-items: center; justify-content: center;
            color: var(--cn-teal);
        }

        .cn-form-title { font-family: 'Syne', sans-serif; font-size: 1.1rem; font-weight: 700; color: #fff; }
        .cn-form-sub   { font-size: 0.78rem; color: var(--cn-muted); margin-top: 2px; }
        .cn-form-body  { padding: 2rem; }

        .cn-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }

        @media (max-width: 600px) { .cn-form-grid { grid-template-columns: 1fr; } }
        .cn-full { grid-column: 1 / -1; }

        .cn-field { display: flex; flex-direction: column; gap: 7px; position: relative; }

        .cn-label {
            font-size: 0.75rem; font-weight: 500;
            letter-spacing: 0.08em; text-transform: uppercase;
            color: #7a9ab8;
            display: flex; align-items: center; gap: 5px;
        }

        .cn-label .required { color: var(--cn-error); }

        .cn-input-wrap { position: relative; }

        .cn-input, .cn-select-inp {
            background: rgba(5,15,28,0.8);
            border: 1px solid var(--cn-border);
            border-radius: 10px;
            padding: 11px 40px 11px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--cn-text);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            width: 100%;
        }

        .cn-select-inp { padding: 11px 14px; }

        .cn-input::placeholder { color: #3a5068; }

        .cn-input:focus, .cn-select-inp:focus {
            border-color: var(--cn-teal);
            box-shadow: 0 0 0 3px rgba(0,210,200,0.1);
        }

        .cn-input.is-valid   { border-color: #10b981; }
        .cn-input.is-invalid,
        .cn-select-inp.is-invalid { border-color: var(--cn-error); box-shadow: 0 0 0 3px rgba(255,94,122,0.1); }

        /* Validation icon inside input */
        .cn-field-icon {
            position: absolute;
            right: 12px; top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            display: none;
        }

        .cn-field-icon.valid   { display: flex; color: #10b981; }
        .cn-field-icon.invalid { display: flex; color: var(--cn-error); }

        /* Error / hint messages */
        .cn-error {
            font-size: 0.75rem; color: var(--cn-error);
            display: flex; align-items: center; gap: 5px;
            min-height: 18px;
        }

        .cn-hint {
            font-size: 0.72rem; color: var(--cn-muted);
        }

        /* Progress bar */
        .cn-progress-wrap {
            margin-bottom: 1.75rem;
            background: rgba(0,210,200,0.06);
            border: 1px solid var(--cn-border);
            border-radius: 12px;
            padding: 1rem 1.25rem;
        }

        .cn-progress-label {
            display: flex; justify-content: space-between;
            font-size: 0.78rem; color: var(--cn-muted);
            margin-bottom: 8px;
        }

        .cn-progress-bar-wrap {
            height: 6px; background: rgba(0,210,200,0.1);
            border-radius: 99px; overflow: hidden;
        }

        .cn-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--cn-teal), var(--cn-blue));
            border-radius: 99px;
            transition: width 0.4s ease;
            width: 0%;
        }

        .cn-form-footer {
            padding: 1.25rem 2rem;
            border-top: 1px solid var(--cn-border);
            display: flex; align-items: center; justify-content: flex-end; gap: 10px;
        }

        .cn-btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 10px 20px; border-radius: 10px;
            font-family: 'Syne', sans-serif; font-size: 0.875rem; font-weight: 600;
            cursor: pointer; text-decoration: none; transition: all 0.18s; border: none;
        }

        .cn-btn-primary {
            background: linear-gradient(135deg, var(--cn-teal), var(--cn-blue));
            color: #fff; box-shadow: 0 6px 20px rgba(0,210,200,0.25);
        }

        .cn-btn-primary:hover  { transform: translateY(-1px); }
        .cn-btn-primary:disabled {
            opacity: 0.45; cursor: not-allowed; transform: none;
            box-shadow: none;
        }

        .cn-btn-ghost {
            background: transparent; border: 1px solid var(--cn-border); color: var(--cn-muted);
        }
        .cn-btn-ghost:hover { background: rgba(0,210,200,0.07); color: var(--cn-text); }

        /* Server error from Laravel */
        .cn-server-errors {
            background: rgba(255,94,122,0.08);
            border: 1px solid rgba(255,94,122,0.25);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .cn-server-errors-title {
            font-size: 0.85rem; font-weight: 600; color: var(--cn-error);
            margin-bottom: 0.5rem;
            display: flex; align-items: center; gap: 7px;
        }

        .cn-server-errors ul { padding-left: 1.25rem; }
        .cn-server-errors li { font-size: 0.82rem; color: #ff8fa3; margin-top: 4px; }
    </style>

    {{-- Server-side validation errors --}}
    @if($errors->any())
        <div class="cn-server-errors">
            <div class="cn-server-errors-title">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 8v4M12 16h.01"/></svg>
                Please fix the following errors:
            </div>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cn-form-card">
        <div class="cn-form-header">
            <div class="cn-form-header-icon">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <div class="cn-form-title">{{ isset($patient) ? 'Edit Patient' : 'Add New Patient' }}</div>
                <div class="cn-form-sub">{{ isset($patient) ? 'Update patient information' : 'Register a new patient in the system' }}</div>
            </div>
        </div>

        <form id="patient-form" method="POST" action="{{ isset($patient) ? route('patients.update', $patient) : route('patients.store') }}" novalidate>
            @csrf
            @if(isset($patient)) @method('PATCH') @endif

            <div class="cn-form-body">

                {{-- Completion progress --}}
                <div class="cn-progress-wrap">
                    <div class="cn-progress-label">
                        <span>Form completion</span>
                        <span id="progress-pct">0%</span>
                    </div>
                    <div class="cn-progress-bar-wrap">
                        <div class="cn-progress-bar" id="progress-bar"></div>
                    </div>
                </div>

                <div class="cn-form-grid">

                    {{-- Full name --}}
                    <div class="cn-field cn-full">
                        <label class="cn-label" for="full_name">
                            Full Name <span class="required">*</span>
                        </label>
                        <div class="cn-input-wrap">
                            <input type="text" id="full_name" name="full_name"
                                class="cn-input {{ $errors->has('full_name') ? 'is-invalid' : '' }}"
                                placeholder="e.g. Mohamed Amine Trabelsi"
                                value="{{ old('full_name', $patient->full_name ?? '') }}"
                                autocomplete="off">
                            <span class="cn-field-icon" id="icon-full_name"></span>
                        </div>
                        <span class="cn-error" id="err-full_name">
                            @error('full_name') {{ $message }} @enderror
                        </span>
                        <span class="cn-hint">Minimum 3 characters, letters and spaces only.</span>
                    </div>

                    {{-- Date of birth --}}
                    <div class="cn-field">
                        <label class="cn-label" for="birth_date">
                            Date of Birth <span class="required">*</span>
                        </label>
                        <div class="cn-input-wrap">
                            <input type="date" id="birth_date" name="birth_date"
                                class="cn-input {{ $errors->has('birth_date') ? 'is-invalid' : '' }}"
                                value="{{ old('birth_date', isset($patient) ? \Carbon\Carbon::parse($patient->birth_date)->format('Y-m-d') : '') }}"
                                max="{{ now()->subDay()->format('Y-m-d') }}">
                            <span class="cn-field-icon" id="icon-birth_date"></span>
                        </div>
                        <span class="cn-error" id="err-birth_date">
                            @error('birth_date') {{ $message }} @enderror
                        </span>
                        <span class="cn-hint" id="age-display"></span>
                    </div>

                    {{-- Gender --}}
                    <div class="cn-field">
                        <label class="cn-label" for="gender">
                            Gender <span class="required">*</span>
                        </label>
                        <select id="gender" name="gender"
                            class="cn-select-inp {{ $errors->has('gender') ? 'is-invalid' : '' }}">
                            <option value="">Select gender</option>
                            <option value="male"   {{ old('gender', $patient->gender ?? '') === 'male'   ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $patient->gender ?? '') === 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                        <span class="cn-error" id="err-gender">
                            @error('gender') {{ $message }} @enderror
                        </span>
                    </div>

                    {{-- Phone --}}
                    <div class="cn-field">
                        <label class="cn-label" for="phone">Phone</label>
                        <div class="cn-input-wrap">
                            <input type="text" id="phone" name="phone"
                                class="cn-input {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                                placeholder="+216 XX XXX XXX"
                                value="{{ old('phone', $patient->phone ?? '') }}"
                                maxlength="20">
                            <span class="cn-field-icon" id="icon-phone"></span>
                        </div>
                        <span class="cn-error" id="err-phone">
                            @error('phone') {{ $message }} @enderror
                        </span>
                        <span class="cn-hint">Tunisian format: +216 XX XXX XXX or 8 digits.</span>
                    </div>

                    {{-- Blood type --}}
                    <div class="cn-field">
                        <label class="cn-label" for="blood_type">Blood Type</label>
                        <select id="blood_type" name="blood_type" class="cn-select-inp">
                            <option value="">Unknown</option>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                                <option value="{{ $bt }}" {{ old('blood_type', $patient->blood_type ?? '') === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                            @endforeach
                        </select>
                        <span class="cn-error" id="err-blood_type">
                            @error('blood_type') {{ $message }} @enderror
                        </span>
                    </div>

                    {{-- Address --}}
                    <div class="cn-field cn-full">
                        <label class="cn-label" for="address">Address</label>
                        <div class="cn-input-wrap">
                            <textarea id="address" name="address" rows="3"
                                class="cn-input {{ $errors->has('address') ? 'is-invalid' : '' }}"
                                placeholder="Street, City, Postal code...">{{ old('address', $patient->address ?? '') }}</textarea>
                        </div>
                        <span class="cn-error" id="err-address">
                            @error('address') {{ $message }} @enderror
                        </span>
                        <span class="cn-hint" id="address-count">0 / 500 characters</span>
                    </div>

                    {{-- CNAM Section --}}
                    <div class="cn-full" style="border-top:1px solid var(--cn-border);padding-top:1.25rem;margin-top:.25rem">
                        <div style="font-family:'Syne',sans-serif;font-size:.8rem;font-weight:600;color:var(--cn-teal);letter-spacing:.1em;text-transform:uppercase;margin-bottom:1rem;display:flex;align-items:center;gap:8px">
                            CNAM
                            <span style="flex:1;height:1px;background:var(--cn-border)"></span>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.25rem">
                            <div class="cn-field">
                                <label class="cn-label" for="is_cnam">Assuré CNAM</label>
                                <select id="is_cnam" name="is_cnam" class="cn-select-inp">
                                    <option value="0" {{ old('is_cnam', $patient->is_cnam ?? 0) == 0 ? 'selected' : '' }}>Non</option>
                                    <option value="1" {{ old('is_cnam', $patient->is_cnam ?? 0) == 1 ? 'selected' : '' }}>Oui</option>
                                </select>
                            </div>
                            <div class="cn-field">
                                <label class="cn-label" for="cnam_number">N° CNAM</label>
                                <input type="text" id="cnam_number" name="cnam_number"
                                    class="cn-input {{ $errors->has('cnam_number') ? 'is-invalid' : '' }}"
                                    placeholder="13 chiffres"
                                    maxlength="13"
                                    value="{{ old('cnam_number', $patient->cnam_number ?? '') }}">
                                @error('cnam_number')<span class="cn-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="cn-field">
                                <label class="cn-label" for="cnam_regime">Régime</label>
                                <select id="cnam_regime" name="cnam_regime" class="cn-select-inp">
                                    @foreach(['CNSS','CNRPS','privé','autre'] as $r)
                                    <option value="{{ $r }}" {{ old('cnam_regime', $patient->cnam_regime ?? 'CNSS') === $r ? 'selected' : '' }}>{{ $r }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="cn-form-footer">
                <a href="{{ route('patients.index') }}" class="cn-btn cn-btn-ghost">Cancel</a>
                <button type="submit" id="submit-btn" class="cn-btn cn-btn-primary" disabled>
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ isset($patient) ? 'M5 13l4 4L19 7' : 'M12 4v16m8-8H4' }}"/>
                    </svg>
                    {{ isset($patient) ? 'Save Changes' : 'Add Patient' }}
                </button>
            </div>

        </form>
    </div>

    <script>
    (function () {
        // ── Helpers ──
        const ICON_OK  = `<svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`;
        const ICON_ERR = `<svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>`;

        function setValid(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.remove('is-invalid'); el.classList.add('is-valid');
            const icon = document.getElementById('icon-' + id);
            if (icon) { icon.innerHTML = ICON_OK; icon.className = 'cn-field-icon valid'; }
            document.getElementById('err-' + id).textContent = '';
        }

        function setInvalid(id, msg) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.remove('is-valid'); el.classList.add('is-invalid');
            const icon = document.getElementById('icon-' + id);
            if (icon) { icon.innerHTML = ICON_ERR; icon.className = 'cn-field-icon invalid'; }
            document.getElementById('err-' + id).textContent = msg;
        }

        function clearState(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.remove('is-valid', 'is-invalid');
            const icon = document.getElementById('icon-' + id);
            if (icon) { icon.className = 'cn-field-icon'; icon.innerHTML = ''; }
        }

        // ── Rules ──
        const rules = {
            full_name(v) {
                if (!v.trim()) return 'Full name is required.';
                if (v.trim().length < 3) return 'Minimum 3 characters.';
                if (v.trim().length > 255) return 'Maximum 255 characters.';
                if (!/^[\p{L}\s'-]+$/u.test(v.trim())) return 'Only letters, spaces, hyphens and apostrophes allowed.';
                return null;
            },
            birth_date(v) {
                if (!v) return 'Date of birth is required.';
                const d = new Date(v), today = new Date();
                today.setHours(0, 0, 0, 0);
                if (d >= today) return 'Date must be in the past.';
                const age = Math.floor((today - d) / (365.25 * 24 * 3600 * 1000));
                if (age > 130) return 'Please enter a valid birth date.';
                return null;
            },
            gender(v) {
                if (!v) return 'Please select a gender.';
                return null;
            },
            phone(v) {
                if (!v) return null; // optional
                const clean = v.replace(/\s/g, '');
                if (!/^(\+216)?[0-9]{8}$/.test(clean)) return 'Invalid phone number (e.g. +216 XX XXX XXX).';
                return null;
            },
        };

        // ── Age display ──
        document.getElementById('birth_date').addEventListener('input', function () {
            const v = this.value;
            if (!v) { document.getElementById('age-display').textContent = ''; return; }
            const d = new Date(v), today = new Date();
            const age = Math.floor((today - d) / (365.25 * 24 * 3600 * 1000));
            if (age > 0 && age < 130) {
                document.getElementById('age-display').textContent = `Patient will be ${age} years old.`;
            }
        });

        // ── Address counter ──
        const addressEl = document.getElementById('address');
        addressEl.addEventListener('input', function () {
            document.getElementById('address-count').textContent = `${this.value.length} / 500 characters`;
            if (this.value.length > 500) setInvalid('address', 'Maximum 500 characters.');
            else { clearState('address'); document.getElementById('err-address').textContent = ''; }
        });

        // ── Validate fields on blur ──
        ['full_name', 'birth_date', 'gender', 'phone'].forEach(id => {
            const el = document.getElementById(id);
            el.addEventListener('change', () => validate(id));
            el.addEventListener('blur',   () => { if (el.value) validate(id); });
            el.addEventListener('input',  () => { if (el.classList.contains('is-invalid')) validate(id); updateProgress(); });
        });

        function validate(id) {
            const el = document.getElementById(id);
            if (!el || !rules[id]) return true;
            const err = rules[id](el.value);
            if (err) { setInvalid(id, err); return false; }
            setValid(id); return true;
        }

        // ── Progress ──
        const requiredFields = ['full_name', 'birth_date', 'gender'];
        const optionalFields = ['phone', 'blood_type', 'address'];
        const allFields = [...requiredFields, ...optionalFields];

        function updateProgress() {
            let filled = 0;
            allFields.forEach(id => { if (document.getElementById(id)?.value?.trim()) filled++; });
            const pct = Math.round((filled / allFields.length) * 100);
            document.getElementById('progress-bar').style.width = pct + '%';
            document.getElementById('progress-pct').textContent = pct + '%';
            updateSubmit();
        }

        function updateSubmit() {
            const allRequiredFilled = requiredFields.every(id => document.getElementById(id)?.value?.trim());
            const noErrors = requiredFields.every(id => !document.getElementById(id)?.classList.contains('is-invalid'));
            document.getElementById('submit-btn').disabled = !(allRequiredFilled && noErrors);
        }

        allFields.forEach(id => {
            document.getElementById(id)?.addEventListener('input', updateProgress);
            document.getElementById(id)?.addEventListener('change', updateProgress);
        });

        // ── Final submit validation ──
        document.getElementById('patient-form').addEventListener('submit', function (e) {
            let valid = true;
            ['full_name', 'birth_date', 'gender'].forEach(id => {
                if (!validate(id)) valid = false;
            });
            if (!valid) { e.preventDefault(); return; }
            if (document.getElementById('address').value.length > 500) {
                e.preventDefault();
                setInvalid('address', 'Maximum 500 characters.');
            }
        });

        // ── Init (for edit page) ──
        updateProgress();
        const isEditMode = {{ isset($patient) ? 'true' : 'false' }};
        if (isEditMode) {
            ['full_name', 'birth_date', 'gender', 'phone'].forEach(id => {
                const el = document.getElementById(id);
                if (el && el.value) validate(id);
            });
        }

    })();
    </script>

</x-app-layout>