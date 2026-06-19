<x-app-layout>
<x-slot name="title">Module CNAM</x-slot>
<style>
.cn-page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;gap:1rem;flex-wrap:wrap}
.cn-page-title{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:700;color:#fff}
.cn-page-sub{font-size:.82rem;color:var(--cn-muted);margin-top:2px}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff;box-shadow:0 6px 20px rgba(0,210,200,.25)}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:rgba(0,210,200,.07);border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.12);color:var(--cn-text)}
.cn-btn-sm{padding:6px 14px;font-size:.78rem}
.cn-stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.75rem}
@media(max-width:900px){.cn-stats-row{grid-template-columns:repeat(2,1fr)}}
@media(max-width:500px){.cn-stats-row{grid-template-columns:1fr}}
.cn-stat{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:14px;padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1rem}
.cn-stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.cn-stat-icon svg{width:22px;height:22px}
.cn-stat-icon.teal{background:rgba(0,210,200,.12);color:var(--cn-teal)}
.cn-stat-icon.green{background:rgba(16,185,129,.12);color:#10b981}
.cn-stat-icon.amber{background:rgba(245,158,11,.12);color:#f59e0b}
.cn-stat-icon.blue{background:rgba(26,143,255,.12);color:var(--cn-blue)}
.cn-stat-val{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:700;color:#fff;line-height:1}
.cn-stat-lbl{font-size:.72rem;color:var(--cn-muted);margin-top:3px}
.cn-two-col{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem}
@media(max-width:800px){.cn-two-col{grid-template-columns:1fr}}
.cn-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:16px;overflow:hidden}
.cn-card-header{padding:1.25rem 1.5rem;border-bottom:1px solid var(--cn-border);font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:space-between}
.cn-form-body{padding:1.5rem}
.cn-field{display:flex;flex-direction:column;gap:7px;margin-bottom:1rem}
.cn-label{font-size:.75rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:#7a9ab8}
.cn-req{color:var(--cn-error)}
.cn-input,.cn-sel{background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:11px 14px;font-family:'DM Sans',sans-serif;font-size:.875rem;color:var(--cn-text);outline:none;transition:border-color .2s;width:100%}
.cn-input:focus,.cn-sel:focus{border-color:var(--cn-teal);box-shadow:0 0 0 3px rgba(0,210,200,.1)}
.cn-table{width:100%;border-collapse:collapse}
.cn-table th{padding:.75rem 1.25rem;font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);text-align:left;border-bottom:1px solid var(--cn-border);font-weight:500}
.cn-table td{padding:.9rem 1.25rem;font-size:.85rem;color:var(--cn-text);border-bottom:1px solid rgba(0,210,200,.05)}
.cn-table tr:last-child td{border-bottom:none}
.cn-table tbody tr:hover td{background:rgba(0,210,200,.03)}
.cn-badge{display:inline-flex;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:500}
.cn-badge.brouillon{background:rgba(100,100,100,.15);color:#aaa}
.cn-badge.soumis{background:rgba(26,143,255,.15);color:var(--cn-blue)}
.cn-badge.accepté{background:rgba(16,185,129,.15);color:#10b981}
.cn-badge.rejeté{background:rgba(255,94,122,.15);color:var(--cn-error)}
.cn-flash{padding:12px 16px;border-radius:12px;font-size:.875rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:8px}
.cn-flash.success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);color:#10b981}
.cn-empty{padding:2rem;text-align:center;color:var(--cn-muted);font-size:.85rem}
.cn-alert{background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.25);border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;font-size:.875rem;color:#f59e0b;display:flex;align-items:center;gap:8px}
</style>

@if(session('success'))
<div class="cn-flash success">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    {{ session('success') }}
</div>
@endif

@if($stats['pending_count'] > 0)
<div class="cn-alert">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
    {{ $stats['pending_count'] }} consultation(s) tiers payant non déclarée(s) — {{ number_format($stats['pending_amount'], 3) }} DT à récupérer de la CNAM.
</div>
@endif

<div class="cn-page-header">
    <div>
        <div class="cn-page-title">Module CNAM</div>
        <div class="cn-page-sub">Gestion des bordereaux et déclarations CNAM</div>
    </div>
    <div style="display:flex;gap:8px">
        <a href="{{ route('cnam.actes') }}" class="cn-btn cn-btn-ghost cn-btn-sm">Actes médicaux</a>
        <a href="{{ route('cnam.historique') }}" class="cn-btn cn-btn-ghost cn-btn-sm">Historique</a>
    </div>
</div>

{{-- Stats --}}
<div class="cn-stats-row">
    <div class="cn-stat">
        <div class="cn-stat-icon green">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <div class="cn-stat-val">{{ number_format($stats['total_declared'], 3) }}</div>
            <div class="cn-stat-lbl">DT déclarés CNAM</div>
        </div>
    </div>
    <div class="cn-stat">
        <div class="cn-stat-icon amber">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <div class="cn-stat-val">{{ $stats['pending_count'] }}</div>
            <div class="cn-stat-lbl">Consultations en attente</div>
        </div>
    </div>
    <div class="cn-stat">
        <div class="cn-stat-icon teal">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 2.5 2 2.5-2 3.5 2z"/></svg>
        </div>
        <div>
            <div class="cn-stat-val">{{ number_format($stats['pending_amount'], 3) }}</div>
            <div class="cn-stat-lbl">DT en attente CNAM</div>
        </div>
    </div>
    <div class="cn-stat">
        <div class="cn-stat-icon blue">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <div>
            <div class="cn-stat-val">{{ $stats['bordereaux_count'] }}</div>
            <div class="cn-stat-lbl">Bordereaux générés</div>
        </div>
    </div>
</div>

<div class="cn-two-col">

    {{-- Generate bordereau form --}}
    <div class="cn-card">
        <div class="cn-card-header">Générer un Bordereau FREED.TXT</div>
        <div class="cn-form-body">
            <form method="POST" action="{{ route('cnam.bordereau') }}">
                @csrf
                <div class="cn-field">
                    <label class="cn-label">Médecin <span class="cn-req">*</span></label>
                    <select name="doctor_id" class="cn-sel" required>
                        <option value="">Sélectionner un médecin</option>
                        @foreach($doctors as $d)
                        <option value="{{ $d->id }}">{{ $d->full_name }} — {{ $d->code_conventionnel }}</option>
                        @endforeach
                    </select>
                    @if($doctors->isEmpty())
                    <span style="font-size:.75rem;color:var(--cn-error)">⚠ Aucun médecin avec code conventionnel. Mettez à jour les profils médecins.</span>
                    @endif
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
                    <div class="cn-field">
                        <label class="cn-label">Du <span class="cn-req">*</span></label>
                        <input type="date" name="date_debut" class="cn-input" value="{{ now()->startOfMonth()->format('Y-m-d') }}" required>
                    </div>
                    <div class="cn-field">
                        <label class="cn-label">Au <span class="cn-req">*</span></label>
                        <input type="date" name="date_fin" class="cn-input" value="{{ now()->endOfMonth()->format('Y-m-d') }}" required>
                    </div>
                </div>
                <button type="submit" class="cn-btn cn-btn-primary" style="width:100%;justify-content:center;margin-top:.5rem">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Aperçu du Bordereau
                </button>
            </form>
        </div>
    </div>

    {{-- Recent bordereaux --}}
    <div class="cn-card">
        <div class="cn-card-header">
            Derniers Bordereaux
            <a href="{{ route('cnam.historique') }}" style="font-size:.78rem;color:var(--cn-teal);text-decoration:none">Voir tout</a>
        </div>
        <table class="cn-table">
            <thead><tr><th>Médecin</th><th>Période</th><th>Montant</th><th>Statut</th></tr></thead>
            <tbody>
                @forelse($bordereaux as $b)
                <tr>
                    <td style="font-size:.82rem">{{ $b->doctor->full_name ?? '—' }}</td>
                    <td style="font-size:.75rem;color:var(--cn-muted)">
                        {{ \Carbon\Carbon::parse($b->periode_debut)->format('d/m/Y') }}<br>
                        {{ \Carbon\Carbon::parse($b->periode_fin)->format('d/m/Y') }}
                    </td>
                    <td style="font-family:'Syne',sans-serif;color:var(--cn-teal);font-size:.85rem">{{ number_format($b->montant_cnam,3) }} DT</td>
                    <td><span class="cn-badge {{ $b->statut }}">{{ ucfirst($b->statut) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" class="cn-empty">Aucun bordereau.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>