<x-app-layout>
<x-slot name="title">Actes Médicaux CNAM</x-slot>
<style>
.cn-page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;gap:1rem;flex-wrap:wrap}
.cn-page-title{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:700;color:#fff}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
.cn-btn-danger{background:rgba(255,94,122,.1);border:1px solid rgba(255,94,122,.2);color:var(--cn-error)}
.cn-btn-sm{padding:6px 12px;font-size:.78rem}
.cn-two-col{display:grid;grid-template-columns:340px 1fr;gap:1.5rem}
@media(max-width:900px){.cn-two-col{grid-template-columns:1fr}}
.cn-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:16px;overflow:hidden}
.cn-card-header{padding:1.25rem 1.5rem;border-bottom:1px solid var(--cn-border);font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;color:#fff}
.cn-form-body{padding:1.5rem}
.cn-field{display:flex;flex-direction:column;gap:6px;margin-bottom:1rem}
.cn-label{font-size:.72rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:#7a9ab8}
.cn-req{color:var(--cn-error)}
.cn-input{background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:10px 14px;font-family:'DM Sans',sans-serif;font-size:.875rem;color:var(--cn-text);outline:none;transition:border-color .2s;width:100%}
.cn-input:focus{border-color:var(--cn-teal);box-shadow:0 0 0 3px rgba(0,210,200,.1)}
.cn-grid2{display:grid;grid-template-columns:1fr 1fr;gap:.75rem}
.cn-table{width:100%;border-collapse:collapse}
.cn-table th{padding:.75rem 1rem;font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);text-align:left;border-bottom:1px solid var(--cn-border);font-weight:500}
.cn-table td{padding:.85rem 1rem;font-size:.82rem;color:var(--cn-text);border-bottom:1px solid rgba(0,210,200,.05)}
.cn-table tr:last-child td{border-bottom:none}
.cn-table tbody tr:hover td{background:rgba(0,210,200,.03)}
.cn-flash{padding:12px 16px;border-radius:12px;font-size:.875rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:8px}
.cn-flash.success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);color:#10b981}
.cn-empty{padding:2rem;text-align:center;color:var(--cn-muted)}
</style>

@if(session('success'))
<div class="cn-flash success">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    {{ session('success') }}
</div>
@endif

<div class="cn-page-header">
    <div><div class="cn-page-title">Actes Médicaux CNAM</div></div>
    <a href="{{ route('cnam.index') }}" class="cn-btn cn-btn-ghost cn-btn-sm">← Retour CNAM</a>
</div>

<div class="cn-two-col">
    {{-- Add form --}}
    <div class="cn-card" style="height:fit-content">
        <div class="cn-card-header">Ajouter un acte</div>
        <form method="POST" action="{{ route('cnam.actes.store') }}" class="cn-form-body">
            @csrf
            @if($errors->any())
            <div style="background:rgba(255,94,122,.08);border:1px solid rgba(255,94,122,.25);border-radius:10px;padding:.75rem 1rem;margin-bottom:1rem;color:var(--cn-error);font-size:.8rem">
                @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
            </div>
            @endif
            <div class="cn-field">
                <label class="cn-label">Code CNAM <span class="cn-req">*</span></label>
                <input type="text" name="code" class="cn-input" value="{{ old('code') }}" placeholder="ex: C, CS, CSC..." required>
            </div>
            <div class="cn-field">
                <label class="cn-label">Libellé <span class="cn-req">*</span></label>
                <input type="text" name="libelle" class="cn-input" value="{{ old('libelle') }}" placeholder="ex: Consultation généraliste" required>
            </div>
            <div class="cn-field">
                <label class="cn-label">Catégorie</label>
                <input type="text" name="categorie" class="cn-input" value="{{ old('categorie') }}" placeholder="consultation, acte technique...">
            </div>
            <div class="cn-grid2">
                <div class="cn-field">
                    <label class="cn-label">Tarif Total (DT) <span class="cn-req">*</span></label>
                    <input type="number" step="0.001" name="tarif_total" class="cn-input" value="{{ old('tarif_total') }}" placeholder="0.000" required>
                </div>
                <div class="cn-field">
                    <label class="cn-label">Part CNAM (DT) <span class="cn-req">*</span></label>
                    <input type="number" step="0.001" name="tarif_cnam" class="cn-input" value="{{ old('tarif_cnam') }}" placeholder="0.000" required>
                </div>
                <div class="cn-field">
                    <label class="cn-label">Part Patient (DT)</label>
                    <input type="number" step="0.001" name="tarif_patient" class="cn-input" value="{{ old('tarif_patient') }}" placeholder="0.000">
                </div>
            </div>
            <button type="submit" class="cn-btn cn-btn-primary" style="width:100%;justify-content:center;margin-top:.25rem">Ajouter l'acte</button>
        </form>
    </div>

    {{-- Table --}}
    <div class="cn-card">
        <div class="cn-card-header">Liste des actes ({{ $actes->total() }})</div>
        <table class="cn-table">
            <thead><tr><th>Code</th><th>Libellé</th><th>Catégorie</th><th>Total</th><th>CNAM</th><th>Patient</th><th></th></tr></thead>
            <tbody>
                @forelse($actes as $acte)
                <tr>
                    <td><span style="font-family:monospace;background:rgba(0,210,200,.08);padding:2px 8px;border-radius:6px;color:var(--cn-teal)">{{ $acte->code }}</span></td>
                    <td>{{ $acte->libelle }}</td>
                    <td style="color:var(--cn-muted)">{{ $acte->categorie ?? '—' }}</td>
                    <td style="font-weight:600">{{ number_format($acte->tarif_total,3) }}</td>
                    <td style="color:#10b981">{{ number_format($acte->tarif_cnam,3) }}</td>
                    <td style="color:#f59e0b">{{ number_format($acte->tarif_patient,3) }}</td>
                    <td>
                        <form method="POST" action="{{ route('cnam.actes.destroy', $acte) }}" onsubmit="return confirm('Supprimer?')">
                            @csrf @method('DELETE')
                            <button class="cn-btn cn-btn-danger cn-btn-sm">Suppr.</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="cn-empty">Aucun acte médical enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($actes->hasPages())
        <div style="padding:1rem 1.25rem;border-top:1px solid var(--cn-border)">{{ $actes->links('pagination::simple-bootstrap-4') }}</div>
        @endif
    </div>
</div>
</x-app-layout>