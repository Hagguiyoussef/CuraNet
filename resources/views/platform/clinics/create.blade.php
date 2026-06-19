<x-app-layout>
<x-slot name="title">Create Clinic</x-slot>

<style>
.cn-create-grid{display:grid;grid-template-columns:minmax(0,1fr) 360px;gap:1.25rem;align-items:start}
@media(max-width:900px){.cn-create-grid{grid-template-columns:1fr}}
.cn-create-card{background:var(--cn-white);border:1px solid var(--cn-border);border-radius:14px;overflow:hidden}
.cn-create-head{padding:1.1rem 1.25rem;border-bottom:1px solid var(--cn-border)}
.cn-create-title{font-weight:700;color:var(--cn-text);font-size:1rem}
.cn-create-sub{font-size:.78rem;color:var(--cn-muted);margin-top:3px}
.cn-create-body{padding:1.25rem;display:grid;gap:1rem}
.cn-create-actions{display:flex;justify-content:flex-end;gap:.65rem;padding:1rem 1.25rem;border-top:1px solid var(--cn-border)}
</style>

<div class="cn-page-header">
    <div>
        <div class="cn-page-title">Create Clinic Dashboard</div>
        <div class="cn-page-sub">Provision a new clinic tenant with its own brand and admin account.</div>
    </div>
    <a href="{{ route('platform.clinics.index') }}" class="cn-btn cn-btn-ghost">Back</a>
</div>

<div class="cn-create-grid">
    <div class="cn-create-card">
        <div class="cn-create-head">
            <div class="cn-create-title">Clinic Setup</div>
            <div class="cn-create-sub">This creates the clinic record and the first admin user.</div>
        </div>

        <form method="POST" action="{{ route('platform.clinics.store') }}">
            @csrf
            <div class="cn-create-body">
                <div class="cn-field">
                    <label class="cn-label">Clinic Name</label>
                    <input class="cn-input {{ $errors->has('name') ? 'err' : '' }}" type="text" name="name" value="{{ old('name') }}" placeholder="Hannibal Clinic" required>
                    @error('name')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Brand Name</label>
                    <input class="cn-input {{ $errors->has('brand_name') ? 'err' : '' }}" type="text" name="brand_name" value="{{ old('brand_name') }}" placeholder="Hannibal">
                    @error('brand_name')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Mail Domain</label>
                    <input class="cn-input {{ $errors->has('mail_domain') ? 'err' : '' }}" type="text" name="mail_domain" value="{{ old('mail_domain') }}" placeholder="clinic.hannibal.curanet.com">
                    @error('mail_domain')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-two-col">
                    <div class="cn-field">
                        <label class="cn-label">Plan</label>
                        <select class="cn-sel {{ $errors->has('plan') ? 'err' : '' }}" name="plan" required>
                            @foreach($plans as $plan => $limits)
                                <option value="{{ $plan }}" @selected(old('plan', 'trial') === $plan)>{{ ucfirst($plan) }}</option>
                            @endforeach
                        </select>
                        @error('plan')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>
                    <div class="cn-field">
                        <label class="cn-label">Billing Status</label>
                        <select class="cn-sel {{ $errors->has('billing_status') ? 'err' : '' }}" name="billing_status" required>
                            @foreach(['trialing', 'active', 'past_due', 'cancelled'] as $status)
                                <option value="{{ $status }}" @selected(old('billing_status', 'trialing') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                            @endforeach
                        </select>
                        @error('billing_status')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="cn-field">
                    <label class="cn-label">Trial Ends At</label>
                    <input class="cn-input {{ $errors->has('trial_ends_at') ? 'err' : '' }}" type="datetime-local" name="trial_ends_at" value="{{ old('trial_ends_at') }}">
                    @error('trial_ends_at')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Billing Email</label>
                    <input class="cn-input {{ $errors->has('billing_email') ? 'err' : '' }}" type="email" name="billing_email" value="{{ old('billing_email') }}" placeholder="billing@clinic.hannibal.curanet.com">
                    @error('billing_email')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-two-col">
                    <div class="cn-field">
                        <label class="cn-label">Phone</label>
                        <input class="cn-input {{ $errors->has('phone') ? 'err' : '' }}" type="text" name="phone" value="{{ old('phone') }}" placeholder="+216 70 000 000">
                        @error('phone')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>
                    <div class="cn-field">
                        <label class="cn-label">Address</label>
                        <input class="cn-input {{ $errors->has('address') ? 'err' : '' }}" type="text" name="address" value="{{ old('address') }}" placeholder="Tunis">
                        @error('address')<span class="cn-err">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            <div class="cn-create-head">
                <div class="cn-create-title">First Admin Account</div>
                <div class="cn-create-sub">This user can sign in immediately after the clinic is created.</div>
            </div>
            <div class="cn-create-body">
                <div class="cn-field">
                    <label class="cn-label">Admin Name</label>
                    <input class="cn-input {{ $errors->has('admin_name') ? 'err' : '' }}" type="text" name="admin_name" value="{{ old('admin_name') }}" placeholder="Clinic Owner" required>
                    @error('admin_name')<span class="cn-err">{{ $message }}</span>@enderror
                </div>
                <div class="cn-field">
                    <label class="cn-label">Admin Email</label>
                    <input class="cn-input {{ $errors->has('admin_email') ? 'err' : '' }}" type="email" name="admin_email" value="{{ old('admin_email') }}" placeholder="owner@clinic.hannibal.curanet.com" required>
                    @error('admin_email')<span class="cn-err">{{ $message }}</span>@enderror
                </div>
                <div class="cn-field">
                    <label class="cn-label">Admin Password</label>
                    <input class="cn-input {{ $errors->has('admin_password') ? 'err' : '' }}" type="password" name="admin_password" placeholder="Min. 8 characters" required>
                    @error('admin_password')<span class="cn-err">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="cn-create-actions">
                <a href="{{ route('platform.clinics.index') }}" class="cn-btn cn-btn-ghost">Cancel</a>
                <button type="submit" class="cn-btn cn-btn-primary">Create Clinic</button>
            </div>
        </form>
    </div>

    <div class="cn-create-card">
        <div class="cn-create-head">
            <div class="cn-create-title">What gets created</div>
            <div class="cn-create-sub">A complete tenant with its own dashboard identity.</div>
        </div>
        <div class="cn-create-body">
            <div class="cn-empty" style="padding:0;text-align:left;">
                <p>1. A new clinic record with its own slug and plan.</p>
                <p style="margin-top:.6rem;">2. A brand name and mail domain for clinic-specific emails.</p>
                <p style="margin-top:.6rem;">3. An admin user assigned to the clinic automatically.</p>
                <p style="margin-top:.6rem;">4. The clinic will appear in the owner dashboard and platform list immediately.</p>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
