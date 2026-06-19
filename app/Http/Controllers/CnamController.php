<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Doctor;
use App\Models\ActeMedical;
use App\Models\BordereauCnam;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CnamController extends Controller
{
    // ── Dashboard CNAM ──────────────────────────────────────
    public function index()
    {
        $doctors    = Doctor::whereNotNull('code_conventionnel')->get();
        $bordereaux = BordereauCnam::with('doctor')->orderByDesc('created_at')->paginate(10);
        $stats = [
            'total_declared'   => Invoice::where('cnam_declared', true)->sum('montant_cnam'),
            'pending_count'    => Invoice::where('is_tiers_payant', true)->where('cnam_declared', false)->count(),
            'pending_amount'   => Invoice::where('is_tiers_payant', true)->where('cnam_declared', false)->sum('montant_cnam'),
            'bordereaux_count' => BordereauCnam::count(),
        ];

        return view('cnam.index', compact('doctors', 'bordereaux', 'stats'));
    }

    // ── Generate bordereau preview ──────────────────────────
    public function bordereau(Request $request)
    {
        $request->validate([
            'doctor_id'  => ['required', Rule::exists('doctors', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after_or_equal:date_debut',
        ]);

        $doctor = Doctor::with('specialty')->findOrFail($request->doctor_id);

        $consultations = Invoice::with('patient', 'appointment')
            ->where('is_tiers_payant', true)
            ->where('cnam_declared', false)
            ->whereHas('appointment', fn($q) => $q->where('doctor_id', $doctor->id))
            ->whereBetween('issued_at', [$request->date_debut, $request->date_fin])
            ->get();

        $totals = [
            'nb_actes'        => $consultations->count(),
            'montant_total'   => $consultations->sum('amount'),
            'montant_cnam'    => $consultations->sum('montant_cnam'),
            'montant_patient' => $consultations->sum('montant_patient'),
        ];

        return view('cnam.bordereau', compact('doctor', 'consultations', 'totals', 'request'));
    }

    // ── Generate FREED.TXT file ─────────────────────────────
    public function generateTxt(Request $request)
    {
        $request->validate([
            'doctor_id'  => ['required', Rule::exists('doctors', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date',
        ]);

        $doctor = Doctor::findOrFail($request->doctor_id);

        $consultations = Invoice::with('patient', 'appointment.doctor')
            ->where('is_tiers_payant', true)
            ->where('cnam_declared', false)
            ->whereHas('appointment', fn($q) => $q->where('doctor_id', $doctor->id))
            ->whereBetween('issued_at', [$request->date_debut, $request->date_fin])
            ->get();

        // Build FREED.TXT content — CNAM fixed-width format
        $lines = '';
        foreach ($consultations as $inv) {
            $patient = $inv->patient;
            if (!$patient || !$patient->cnam_number) continue;

            $lines .= str_pad(substr($patient->cnam_number ?? '', 0, 13), 13)
                    . str_pad(mb_strtoupper(substr($patient->full_name ?? '', 0, 30)), 30)
                    . Carbon::parse($patient->birth_date)->format('dmY')
                    . Carbon::parse($inv->issued_at)->format('dmY')
                    . str_pad(substr($inv->code_acte ?? 'C', 0, 6), 6)
                    . str_pad((int)(($inv->amount ?? 0) * 1000), 8, '0', STR_PAD_LEFT)
                    . str_pad((int)(($inv->montant_cnam ?? 0) * 1000), 8, '0', STR_PAD_LEFT)
                    . str_pad((int)(($inv->montant_patient ?? 0) * 1000), 8, '0', STR_PAD_LEFT)
                    . str_pad(substr($doctor->code_conventionnel ?? '', 0, 8), 8)
                    . "\r\n";
        }

        // Save bordereau record
        $bordereau = BordereauCnam::create([
            'doctor_id'      => $doctor->id,
            'periode_debut'  => $request->date_debut,
            'periode_fin'    => $request->date_fin,
            'nb_actes'       => $consultations->count(),
            'montant_total'  => $consultations->sum('amount'),
            'montant_cnam'   => $consultations->sum('montant_cnam'),
            'montant_patient'=> $consultations->sum('montant_patient'),
            'statut'         => 'soumis',
            'date_soumission'=> now(),
        ]);

        // Mark invoices as declared
        Invoice::whereIn('id', $consultations->pluck('id'))->update([
            'cnam_declared'    => true,
            'cnam_declared_at' => now(),
        ]);

        return response($lines ?: "AUCUNE CONSULTATION TIERS PAYANT\r\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="FREED.TXT"');
    }

    // ── Actes médicaux CRUD ─────────────────────────────────
    public function actes()
    {
        $actes = ActeMedical::orderBy('code')->paginate(15);
        return view('cnam.actes', compact('actes'));
    }

    public function storeActe(Request $request)
    {
        $request->validate([
            'code'          => ['required', 'string', 'max:10', Rule::unique('actes_medicaux', 'code')->where('clinic_id', auth()->user()->clinic_id)],
            'libelle'       => 'required|string|max:255',
            'categorie'     => 'nullable|string|max:100',
            'tarif_total'   => 'required|numeric|min:0',
            'tarif_cnam'    => 'required|numeric|min:0',
            'tarif_patient' => 'required|numeric|min:0',
        ]);

        ActeMedical::create($request->all());
        return redirect()->route('cnam.actes')->with('success', 'Acte ajouté.');
    }

    public function destroyActe(ActeMedical $acte)
    {
        $acte->delete();
        return redirect()->route('cnam.actes')->with('success', 'Acte supprimé.');
    }

    // ── API: get acte tarifs ────────────────────────────────
    public function getActe(Request $request)
    {
        $acte = ActeMedical::where('code', $request->code)->first();
        return response()->json($acte);
    }

    // ── Bordereaux history ──────────────────────────────────
    public function historique()
    {
        $bordereaux = BordereauCnam::with('doctor')->orderByDesc('created_at')->paginate(15);
        return view('cnam.historique', compact('bordereaux'));
    }

    public function updateStatut(Request $request, BordereauCnam $bordereau)
    {
        $request->validate(['statut' => 'required|in:brouillon,soumis,accepté,rejeté']);
        $bordereau->update([
            'statut'           => $request->statut,
            'reference_cnam'   => $request->reference_cnam,
        ]);
        return back()->with('success', 'Statut mis à jour.');
    }
}
