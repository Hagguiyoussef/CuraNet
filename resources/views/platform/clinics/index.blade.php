<x-app-layout>
<x-slot name="title">Platform Clinics</x-slot>

<style>
.cn-platform-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1rem;margin-bottom:1.35rem}
@media(max-width:900px){.cn-platform-stats{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.cn-platform-stats{grid-template-columns:1fr}}
.cn-platform-stat{background:var(--cn-white);border:1px solid var(--cn-border);border-radius:14px;padding:1rem 1.15rem}
.cn-platform-stat strong{display:block;font-size:1.45rem;color:var(--cn-text);line-height:1}
.cn-platform-stat span{display:block;margin-top:.35rem;color:var(--cn-muted);font-size:.78rem}
.cn-filters{background:var(--cn-white);border:1px solid var(--cn-border);border-radius:12px;padding:.875rem 1.125rem;margin-bottom:1.25rem;display:flex;gap:.75rem;flex-wrap:wrap;align-items:center}
.cn-search{flex:1;min-width:220px;background:var(--cn-bg);border:1px solid var(--cn-border);border-radius:9px;padding:9px 12px;color:var(--cn-text);outline:none}
.cn-select{background:var(--cn-bg);border:1px solid var(--cn-border);border-radius:9px;padding:9px 12px;color:var(--cn-text);outline:none}
.cn-table-card{background:var(--cn-white);border:1px solid var(--cn-border);border-radius:14px;overflow:hidden}
.cn-pill{display:inline-flex;align-items:center;border-radius:999px;padding:3px 9px;font-size:.72rem;font-weight:600;background:var(--cn-purple-light);color:var(--cn-purple);text-transform:capitalize}
.cn-status{background:rgba(0,200,184,.12);color:var(--cn-teal-dark)}
.cn-status.past_due,.cn-status.cancelled{background:rgba(199,83,83,.1);color:var(--cn-danger)}
</style>

<div class="cn-page-header">
    <div>
        <div class="cn-page-title">Platform Clinics</div>
        <div class="cn-page-sub">SaaS owner view for every tenant in the system.</div>
    </div>
    <a href="{{ route('platform.clinics.create') }}" class="cn-btn cn-btn-primary">Create Clinic Dashboard</a>
</div>

<div class="cn-platform-stats">
    <div class="cn-platform-stat"><strong>{{ $stats['clinics'] }}</strong><span>Total clinics</span></div>
    <div class="cn-platform-stat"><strong>{{ $stats['trialing'] }}</strong><span>Trialing</span></div>
    <div class="cn-platform-stat"><strong>{{ $stats['active'] }}</strong><span>Active</span></div>
    <div class="cn-platform-stat"><strong>{{ $stats['past_due'] }}</strong><span>Past due</span></div>
</div>

<form class="cn-filters" method="GET" action="{{ route('platform.clinics.index') }}">
    <input class="cn-search" name="search" value="{{ request('search') }}" placeholder="Search clinics, slug or billing email">
    <select class="cn-select" name="plan">
        <option value="">All plans</option>
        @foreach($plans as $plan => $limits)
            <option value="{{ $plan }}" @selected(request('plan') === $plan)>{{ ucfirst($plan) }}</option>
        @endforeach
    </select>
    <button class="cn-btn cn-btn-primary" type="submit">Filter</button>
    <a class="cn-btn cn-btn-ghost" href="{{ route('platform.clinics.index') }}">Reset</a>
</form>

<div class="cn-table-card">
    <table class="cn-table">
        <thead>
            <tr>
                <th>Clinic</th>
                <th>Plan</th>
                <th>Status</th>
                <th>Users</th>
                <th>Doctors</th>
                <th>Patients</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clinics as $clinic)
                <tr>
                    <td>
                        <strong>{{ $clinic->name }}</strong>
                        <div style="font-size:.75rem;color:var(--cn-muted)">{{ $clinic->slug }}</div>
                    </td>
                    <td><span class="cn-pill">{{ $clinic->plan }}</span></td>
                    <td><span class="cn-pill cn-status {{ $clinic->billing_status }}">{{ str_replace('_', ' ', $clinic->billing_status) }}</span></td>
                    <td>{{ $clinic->users_count }}</td>
                    <td>{{ $clinic->doctors_count }}</td>
                    <td>{{ $clinic->patients_count }}</td>
                    <td>{{ $clinic->created_at->format('d M Y') }}</td>
                    <td><a class="cn-btn cn-btn-ghost cn-btn-sm" href="{{ route('platform.clinics.show', $clinic) }}">Manage</a></td>
                </tr>
            @empty
                <tr><td class="cn-empty" colspan="8">No clinics found.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($clinics->hasPages())
        <div class="cn-pagination">{{ $clinics->links('pagination::simple-bootstrap-4') }}</div>
    @endif
</div>
</x-app-layout>
