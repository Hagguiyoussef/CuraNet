<x-app-layout>
<x-slot name="title">Clinic Settings</x-slot>

<style>
.cn-settings-wrap{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(280px,.9fr);gap:1.25rem;align-items:start}
@media(max-width:900px){.cn-settings-wrap{grid-template-columns:1fr}}
.cn-settings-card{background:var(--cn-white);border:1px solid var(--cn-border);border-radius:14px;overflow:hidden}
.cn-settings-head{padding:1.15rem 1.35rem;border-bottom:1px solid var(--cn-border);display:flex;align-items:center;justify-content:space-between;gap:1rem}
.cn-settings-title{font-size:1rem;font-weight:700;color:var(--cn-text)}
.cn-settings-sub{font-size:.78rem;color:var(--cn-muted);margin-top:3px}
.cn-settings-body{padding:1.35rem;display:grid;gap:1rem}
.cn-settings-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
@media(max-width:650px){.cn-settings-grid{grid-template-columns:1fr}}
.cn-full{grid-column:1/-1}
.cn-plan-pill{display:inline-flex;align-items:center;border-radius:999px;background:var(--cn-purple-light);color:var(--cn-purple);padding:5px 10px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em}
.cn-usage-list{display:grid;gap:.85rem}
.cn-usage-row{display:grid;gap:7px}
.cn-usage-top{display:flex;justify-content:space-between;gap:1rem;font-size:.82rem;color:var(--cn-text)}
.cn-meter{height:8px;border-radius:999px;background:var(--cn-bg);overflow:hidden;border:1px solid var(--cn-border)}
.cn-meter-fill{height:100%;background:linear-gradient(90deg,var(--cn-teal),var(--cn-blue));border-radius:999px}
.cn-limit-text{font-size:.74rem;color:var(--cn-muted)}
.cn-plan-table{width:100%;border-collapse:collapse}
.cn-plan-table th,.cn-plan-table td{padding:.75rem;border-bottom:1px solid var(--cn-border);font-size:.78rem;text-align:left;color:var(--cn-text)}
.cn-plan-table th{color:var(--cn-muted);font-weight:600;background:var(--cn-bg)}
.cn-plan-table tr:last-child td{border-bottom:none}
.cn-footer-actions{display:flex;justify-content:flex-end;gap:.65rem;padding:1rem 1.35rem;border-top:1px solid var(--cn-border)}
</style>

@if(session('success'))
    <div class="cn-flash success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="cn-flash error">Please fix the highlighted clinic settings.</div>
@endif

<div class="cn-page-header">
    <div>
        <div class="cn-page-title">Clinic Settings</div>
        <div class="cn-page-sub">Manage tenant identity, billing contact and plan limits.</div>
    </div>
    <span class="cn-plan-pill">{{ $clinic->plan }}</span>
</div>

<div class="cn-settings-wrap">
    <div class="cn-settings-card">
        <div class="cn-settings-head">
            <div>
                <div class="cn-settings-title">Clinic Profile</div>
                <div class="cn-settings-sub">{{ $clinic->slug }}</div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.clinic.update') }}">
            @csrf
            @method('PATCH')

            <div class="cn-settings-body">
                <div class="cn-settings-grid">
                    <div class="cn-field cn-full">
                        <label class="cn-label">Clinic Name</label>
                        <input class="cn-input {{ $errors->has('name') ? 'err' : '' }}" name="name" value="{{ old('name', $clinic->name) }}" required>
                        @error('name')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>

                    <div class="cn-field">
                        <label class="cn-label">Brand Name</label>
                        <input class="cn-input {{ $errors->has('brand_name') ? 'err' : '' }}" name="brand_name" value="{{ old('brand_name', $clinic->brand_name) }}" placeholder="Hannibal">
                        @error('brand_name')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>

                    <div class="cn-field">
                        <label class="cn-label">Mail Domain</label>
                        <input class="cn-input {{ $errors->has('mail_domain') ? 'err' : '' }}" name="mail_domain" value="{{ old('mail_domain', $clinic->mail_domain) }}" placeholder="hannibal.curanet.com">
                        @error('mail_domain')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>

                    <div class="cn-field">
                        <label class="cn-label">Billing Email</label>
                        <input class="cn-input {{ $errors->has('billing_email') ? 'err' : '' }}" type="email" name="billing_email" value="{{ old('billing_email', $clinic->billing_email) }}">
                        @error('billing_email')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>

                    <div class="cn-field">
                        <label class="cn-label">Phone</label>
                        <input class="cn-input {{ $errors->has('phone') ? 'err' : '' }}" name="phone" value="{{ old('phone', $clinic->phone) }}">
                        @error('phone')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>

                    <div class="cn-field cn-full">
                        <label class="cn-label">Address</label>
                        <textarea class="cn-input {{ $errors->has('address') ? 'err' : '' }}" name="address" rows="3">{{ old('address', $clinic->address) }}</textarea>
                        @error('address')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>

                    <div class="cn-field">
                        <label class="cn-label">Plan</label>
                        <select class="cn-sel {{ $errors->has('plan') ? 'err' : '' }}" name="plan" required>
                            @foreach($plans as $plan => $limits)
                                <option value="{{ $plan }}" @selected(old('plan', $clinic->plan) === $plan)>{{ ucfirst($plan) }}</option>
                            @endforeach
                        </select>
                        @error('plan')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>

                    <div class="cn-field">
                        <label class="cn-label">Billing Status</label>
                        <input class="cn-input" value="{{ ucfirst($clinic->billing_status) }}" disabled>
                    </div>
                </div>
            </div>

            <div class="cn-footer-actions">
                <a href="{{ route('dashboard') }}" class="cn-btn cn-btn-ghost">Cancel</a>
                <button class="cn-btn cn-btn-primary" type="submit">Save Settings</button>
            </div>
        </form>
    </div>

    <div class="cn-settings-card">
        <div class="cn-settings-head">
            <div>
                <div class="cn-settings-title">Plan Usage</div>
                <div class="cn-settings-sub">Current tenant limits before billing is added.</div>
            </div>
        </div>
        <div class="cn-settings-body">
            <div class="cn-usage-list">
                @foreach(['users' => 'Users', 'doctors' => 'Doctors', 'patients' => 'Patients'] as $key => $label)
                    @php($limit = \App\Services\ClinicPlan::limit($clinic, $key))
                    @php($percent = $limit ? min(100, round(($usage[$key] / $limit) * 100)) : 100)
                    <div class="cn-usage-row">
                        <div class="cn-usage-top">
                            <strong>{{ $label }}</strong>
                            <span>{{ $usage[$key] }} / {{ $limit ?? 'Unlimited' }}</span>
                        </div>
                        <div class="cn-meter"><div class="cn-meter-fill" style="width:{{ $percent }}%"></div></div>
                        <div class="cn-limit-text">{{ $limit ? ($limit - $usage[$key]) . ' remaining' : 'No limit on this plan' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="cn-settings-card cn-full">
        <div class="cn-settings-head">
            <div>
                <div class="cn-settings-title">Available Plans</div>
                <div class="cn-settings-sub">Temporary local limits until payment integration is connected.</div>
            </div>
        </div>
        <table class="cn-plan-table">
            <thead>
                <tr>
                    <th>Plan</th>
                    <th>Users</th>
                    <th>Doctors</th>
                    <th>Patients</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plans as $plan => $limits)
                    <tr>
                        <td><strong>{{ ucfirst($plan) }}</strong></td>
                        <td>{{ $limits['users'] ?? 'Unlimited' }}</td>
                        <td>{{ $limits['doctors'] ?? 'Unlimited' }}</td>
                        <td>{{ $limits['patients'] ?? 'Unlimited' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>
