<x-app-layout>
<x-slot name="title">{{ $clinic->displayName() }}</x-slot>

<style>
.cn-platform-grid{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:1.25rem;align-items:start}
@media(max-width:900px){.cn-platform-grid{grid-template-columns:1fr}}
.cn-platform-card{background:var(--cn-white);border:1px solid var(--cn-border);border-radius:14px;overflow:hidden}
.cn-platform-head{padding:1.1rem 1.25rem;border-bottom:1px solid var(--cn-border);display:flex;justify-content:space-between;gap:1rem;align-items:center}
.cn-platform-title{font-weight:700;color:var(--cn-text);font-size:1rem}
.cn-platform-sub{font-size:.78rem;color:var(--cn-muted);margin-top:3px}
.cn-platform-body{padding:1.25rem;display:grid;gap:1rem}
.cn-kpis{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
@media(max-width:650px){.cn-kpis{grid-template-columns:1fr}}
.cn-kpi{background:var(--cn-bg);border:1px solid var(--cn-border);border-radius:12px;padding:1rem}
.cn-kpi strong{display:block;font-size:1.35rem;color:var(--cn-text);line-height:1}
.cn-kpi span{display:block;margin-top:.35rem;color:var(--cn-muted);font-size:.76rem}
.cn-form-actions{display:flex;justify-content:flex-end;gap:.65rem;padding:1rem 1.25rem;border-top:1px solid var(--cn-border)}
.cn-users-list{display:grid;gap:.65rem}
.cn-user-row-mini{display:flex;justify-content:space-between;gap:1rem;align-items:center;border:1px solid var(--cn-border);border-radius:10px;padding:.75rem}
.cn-role-mini{font-size:.7rem;color:var(--cn-muted)}
</style>

@if(session('success'))
    <div class="cn-flash success">{{ session('success') }}</div>
@endif

<div class="cn-page-header">
    <div>
        <div class="cn-page-title">{{ $clinic->displayName() }}</div>
        <div class="cn-page-sub">{{ $clinic->slug }} - {{ $clinic->billing_email ?: 'No billing email' }}</div>
    </div>
    <a href="{{ route('platform.clinics.index') }}" class="cn-btn cn-btn-ghost">Back</a>
</div>

<div class="cn-platform-grid">
    <div class="cn-platform-card">
        <div class="cn-platform-head">
            <div>
                <div class="cn-platform-title">Tenant Overview</div>
                <div class="cn-platform-sub">Usage across the selected clinic.</div>
            </div>
        </div>
        <div class="cn-platform-body">
            <div class="cn-kpis">
                <div class="cn-kpi"><strong>{{ $clinic->users_count }}</strong><span>Users</span></div>
                <div class="cn-kpi"><strong>{{ $clinic->doctors_count }}</strong><span>Doctors</span></div>
                <div class="cn-kpi"><strong>{{ $clinic->patients_count }}</strong><span>Patients</span></div>
            </div>

            <div class="cn-platform-title">Clinic Users</div>
            <div class="cn-users-list">
                @forelse($clinic->users as $user)
                    <div class="cn-user-row-mini">
                        <div>
                            <strong>{{ $user->name }}</strong>
                            <div class="cn-platform-sub">{{ $user->email }}</div>
                        </div>
                        <div class="cn-role-mini">{{ $user->roles->pluck('name')->map(fn($r) => ucfirst($r))->join(', ') ?: 'No role' }}</div>
                    </div>
                @empty
                    <div class="cn-empty">No users in this clinic.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="cn-platform-card">
        <div class="cn-platform-head">
            <div>
                <div class="cn-platform-title">Subscription</div>
                <div class="cn-platform-sub">Manual controls until Stripe is connected.</div>
            </div>
        </div>
        <form method="POST" action="{{ route('platform.clinics.update', $clinic) }}">
            @csrf
            @method('PATCH')
            <div class="cn-platform-body">
                <div class="cn-field">
                    <label class="cn-label">Clinic Name</label>
                    <input class="cn-input" type="text" name="name" value="{{ old('name', $clinic->name) }}" placeholder="Hannibal Clinic">
                    @error('name')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Brand Name</label>
                    <input class="cn-input" type="text" name="brand_name" value="{{ old('brand_name', $clinic->brand_name) }}" placeholder="Hannibal">
                    @error('brand_name')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Mail Domain</label>
                    <input class="cn-input" type="text" name="mail_domain" value="{{ old('mail_domain', $clinic->mail_domain) }}" placeholder="hannibal.curanet.com">
                    @error('mail_domain')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Plan</label>
                    <select class="cn-sel" name="plan" required>
                        @foreach($plans as $plan => $limits)
                            <option value="{{ $plan }}" @selected(old('plan', $clinic->plan) === $plan)>{{ ucfirst($plan) }}</option>
                        @endforeach
                    </select>
                    @error('plan')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Billing Status</label>
                    <select class="cn-sel" name="billing_status" required>
                        @foreach(['trialing', 'active', 'past_due', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(old('billing_status', $clinic->billing_status) === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                    @error('billing_status')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Trial Ends At</label>
                    <input class="cn-input" type="datetime-local" name="trial_ends_at" value="{{ old('trial_ends_at', optional($clinic->trial_ends_at)->format('Y-m-d\TH:i')) }}">
                    @error('trial_ends_at')<span class="cn-err">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="cn-form-actions">
                <button class="cn-btn cn-btn-primary" type="submit">Update Subscription</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
