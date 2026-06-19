<x-app-layout>
<x-slot name="title">Aperçu Bordereau CNAM</x-slot>
<style>
.cn-back{display:inline-flex;align-items:center;gap:6px;color:var(--cn-muted);font-size:.85rem;text-decoration:none;margin-bottom:1.5rem;transition:color .15s}
.cn-back:hover{color:var(--cn-teal)}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff;box-shadow:0 6px 20px rgba(0,210,200,.25)}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
.cn-summary{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem}
@media(max-width:700px){.cn-summary{grid-template-columns:repeat(2,1fr)}}
.cn-sum-box{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:14px;padding:1.25rem;text-align:center}
.cn-sum-val{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:700;color:var(--cn-teal)}
.cn-sum-lbl{font-size:.72rem;color:var(--cn-muted);margin-top:4px;text-transform:uppercase;letter-spacing:.08em}
.cn-doctor-info{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:14px;padding:1.25rem 1.5rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap}
.cn-doctor-name{font-family:'Syne',sans-serif;font-size:1rem;font-weight:700;color:#fff}
.cn-doctor-detail{font-size:.82rem;color:var(--cn-muted);margin-top:3px}
.cn-code{background:rgba(0,210,200,.08);border:1px solid rgba(0,210,200,.2);border-radius:8px;padding:4px 12px;font-family:'Syne',sans-serif;font-size:.85rem;color:var(--cn-teal)}
.cn-table-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:16px;overflow:hidden;margin-bottom:1.5rem}
.cn-table{width:100%;border-collapse:collapse}
.cn-table th{padding:.75rem 1rem;font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);text-align:left;border-bottom:1px solid var(--cn-border);font-weight:500}
.cn-table td{padding:.85rem 1rem;font-size:.82rem;color:var(--cn-text);border-bottom:1px solid rgba(0,210,200,.05)}
.cn-table tr:last-child td{border-bottom:none}
.cn-table tbody tr:hover td{background:rgba(0,210,200,.03)}
.cn-warn{background:rgba(255,94,122,.08);border:1px solid rgba(255,94,122,.2);border-radius:10px;padding:.75rem 1rem;font-size:.8rem;color:var(--cn-error);margin-bottom:1rem}
.cn-actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
</style>

<a href="{{ route('cnam.index') }}" class="cn-back">
    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    Retour CNAM
</a>

{{-- Doctor info --}}
<div class="cn-doctor-info">
    <div>
        <div class="cn-doctor-name">{{ $doctor->full_name }}</div>
        <div class="cn-doctor-detail">{{ $doctor->specialty->name ?? '' }} · {{ $doctor->phone ?? '' }}</div>
    </div>
    <div><span class="cn-code">Code: {{ $doctor->code_conventionnel }}</span></div>
    <div style="margin-left:auto;font-size:.82rem;color:var(--cn-muted)">
        Période: <strong style="color:#fff">{{ \Carbon\Carbon::parse($request->date_debut)->format('d/m/Y') }} → {{ \Carbon\Carbon::parse($request->date_fin)->format('d/m/Y') }}</strong>
    </div>
</div>

{{-- Summary --}}
<div class="cn-summary">
    <div class="cn-sum-box">
        <div class="cn-sum-val">{{ $totals['nb_actes'] }}</div>
        <div class="cn-sum-lbl">Actes</div>
    </div>
    <div class="cn-sum-box">
        <div class="cn-sum-val">{{ number_format($totals['montant_total'], 3) }}</div>
        <div class="cn-sum-lbl">Total DT</div>
    </div>
    <div class="cn-sum-box">
        <div class="cn-sum-val" style="color:#10b981">{{ number_format($totals['montant_cnam'], 3) }}</div>
        <div class="cn-sum-lbl">Part CNAM</div>
    </div>
    <div class="cn-sum-box">
        <div class="cn-sum-val" style="color:#f59e0b">{{ number_format($totals['montant_patient'], 3) }}</div>
        <div class="cn-sum-lbl">Part Patient</div>
    </div>
</div>

@if($consultations->where(fn($c) => !$c->patient?->cnam_number)->count())
<div class="cn-warn">
    ⚠ {{ $consultations->where(fn($c) => !$c->patient?->cnam_number)->count() }} patient(s) sans numéro CNAM — ces lignes seront ignorées dans le fichier TXT.
    <a href="{{ route('patients.index') }}" style="color:var(--cn-error);margin-left:6px">Mettre à jour →</a>
</div>
@endif

{{-- Table --}}
<div class="cn-table-card">
    <table class="cn-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Patient</th>
                <th>N° CNAM</th>
                <th>Date Acte</th>
                <th>Code Acte</th>
                <th>Total</th>
                <th>Part CNAM</th>
                <th>Part Patient</th>
            </tr>
        </thead>
        <tbody>
            @forelse($consultations as $i => $inv)
            <tr>
                <td style="color:var(--cn-muted)">{{ $i + 1 }}</td>
                <td>{{ $inv->patient->full_name ?? '—' }}</td>
                <td>
                    @if($inv->patient?->cnam_number)
                        <span style="font-family:monospace;color:var(--cn-teal)">{{ $inv->patient->cnam_number }}</span>
                    @else
                        <span style="color:var(--cn-error)">⚠ Manquant</span>
                    @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($inv->issued_at)->format('d/m/Y') }}</td>
                <td><span style="font-family:monospace;background:rgba(0,210,200,.08);padding:2px 8px;border-radius:6px;color:var(--cn-teal)">{{ $inv->code_acte ?? 'C' }}</span></td>
                <td style="font-weight:600">{{ number_format($inv->amount, 3) }} DT</td>
                <td style="color:#10b981">{{ number_format($inv->montant_cnam, 3) }} DT</td>
                <td style="color:#f59e0b">{{ number_format($inv->montant_patient, 3) }} DT</td>
            </tr>
            @empty
            <tr><td colspan="8" style="padding:2.5rem;text-align:center;color:var(--cn-muted)">Aucune consultation tiers payant non déclarée pour cette période.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Actions --}}
@if($consultations->count() > 0)
<div class="cn-actions">
    <form method="POST" action="{{ route('cnam.generate') }}">
        @csrf
        <input type="hidden" name="doctor_id"  value="{{ $request->doctor_id }}">
        <input type="hidden" name="date_debut" value="{{ $request->date_debut }}">
        <input type="hidden" name="date_fin"   value="{{ $request->date_fin }}">
        <button type="submit" class="cn-btn cn-btn-primary">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Télécharger FREED.TXT
        </button>
    </form>
    <button onclick="window.print()" class="cn-btn cn-btn-ghost">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
        Imprimer le bordereau
    </button>
    <span style="font-size:.78rem;color:var(--cn-muted)">⚠ Cette action marquera les {{ $consultations->count() }} consultations comme déclarées.</span>
</div>
@endif
</x-app-layout>