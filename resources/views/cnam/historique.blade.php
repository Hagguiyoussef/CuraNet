<x-app-layout>
<x-slot name="title">Historique Bordereaux</x-slot>
<style>
.cn-page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;gap:1rem}
.cn-page-title{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:700;color:#fff}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
.cn-btn-sm{padding:6px 12px;font-size:.78rem}
.cn-table-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:16px;overflow:hidden}
.cn-table{width:100%;border-collapse:collapse}
.cn-table th{padding:.85rem 1.25rem;font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);text-align:left;border-bottom:1px solid var(--cn-border);font-weight:500}
.cn-table td{padding:.9rem 1.25rem;font-size:.85rem;color:var(--cn-text);border-bottom:1px solid rgba(0,210,200,.05);vertical-align:middle}
.cn-table tr:last-child td{border-bottom:none}
.cn-table tbody tr:hover td{background:rgba(0,210,200,.03)}
.cn-badge{display:inline-flex;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:500}
.cn-badge.brouillon{background:rgba(100,100,100,.15);color:#aaa}
.cn-badge.soumis{background:rgba(26,143,255,.15);color:var(--cn-blue)}
.cn-badge.accepté{background:rgba(16,185,129,.15);color:#10b981}
.cn-badge.rejeté{background:rgba(255,94,122,.15);color:var(--cn-error)}
.cn-empty{padding:3rem;text-align:center;color:var(--cn-muted)}
.cn-flash{padding:12px 16px;border-radius:12px;font-size:.875rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:8px}
.cn-flash.success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);color:#10b981}
</style>

@if(session('success'))
<div class="cn-flash success">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    {{ session('success') }}
</div>
@endif

<div class="cn-page-header">
    <div><div class="cn-page-title">Historique des Bordereaux</div></div>
    <a href="{{ route('cnam.index') }}" class="cn-btn cn-btn-ghost cn-btn-sm">← Retour CNAM</a>
</div>

<div class="cn-table-card">
    <table class="cn-table">
        <thead>
            <tr><th>#</th><th>Médecin</th><th>Période</th><th>Actes</th><th>Part CNAM</th><th>Soumis le</th><th>Réf. CNAM</th><th>Statut</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse($bordereaux as $b)
            <tr>
                <td style="color:var(--cn-muted)">#{{ str_pad($b->id,4,'0',STR_PAD_LEFT) }}</td>
                <td style="font-weight:500">{{ $b->doctor->full_name ?? '—' }}</td>
                <td style="font-size:.78rem;color:var(--cn-muted)">
                    {{ \Carbon\Carbon::parse($b->periode_debut)->format('d/m/Y') }}<br>
                    → {{ \Carbon\Carbon::parse($b->periode_fin)->format('d/m/Y') }}
                </td>
                <td style="text-align:center">{{ $b->nb_actes }}</td>
                <td style="font-family:'Syne',sans-serif;color:var(--cn-teal)">{{ number_format($b->montant_cnam,3) }} DT</td>
                <td style="color:var(--cn-muted);font-size:.78rem">{{ $b->date_soumission ? \Carbon\Carbon::parse($b->date_soumission)->format('d/m/Y') : '—' }}</td>
                <td style="font-family:monospace;font-size:.8rem">{{ $b->reference_cnam ?? '—' }}</td>
                <td><span class="cn-badge {{ $b->statut }}">{{ ucfirst($b->statut) }}</span></td>
                <td>
                    <form method="POST" action="{{ route('cnam.bordereaux.statut', $b) }}" style="display:flex;gap:6px;align-items:center">
                        @csrf @method('PATCH')
                        <select name="statut" class="cn-sel" style="background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:8px;padding:5px 8px;font-size:.75rem;color:var(--cn-text);outline:none">
                            @foreach(['brouillon','soumis','accepté','rejeté'] as $s)
                            <option value="{{ $s }}" {{ $b->statut === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="reference_cnam" value="{{ $b->reference_cnam }}" placeholder="Réf." style="background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:8px;padding:5px 8px;font-size:.75rem;color:var(--cn-text);outline:none;width:80px">
                        <button type="submit" class="cn-btn cn-btn-ghost cn-btn-sm">✓</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="cn-empty">Aucun bordereau dans l'historique.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($bordereaux->hasPages())
    <div style="padding:1rem 1.25rem;border-top:1px solid var(--cn-border)">{{ $bordereaux->links('pagination::simple-bootstrap-4') }}</div>
    @endif
</div>
</x-app-layout>