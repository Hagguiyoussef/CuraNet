<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('patient', 'appointment.doctor');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('patient', fn($q) => $q->where('full_name', 'like', "%$s%"));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->orderByDesc('issued_at')->paginate(12)->withQueryString();
        $stats = [
            'total_paid'   => Invoice::where('status', 'paid')->sum('amount'),
            'total_unpaid' => Invoice::where('status', 'unpaid')->sum('amount'),
            'count_unpaid' => Invoice::where('status', 'unpaid')->count(),
        ];

        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'html'  => view('invoices._table', compact('invoices'))->render(),
                'total' => $invoices->total(),
            ]);
        }

        return view('invoices.index', compact('invoices', 'stats'));
    }

    public function create(Request $request)
    {
        $appointments = Appointment::with('patient', 'doctor')
            ->where('status', 'completed')
            ->whereDoesntHave('invoice')
            ->orderByDesc('scheduled_at')
            ->get();
        $patients = Patient::orderBy('full_name')->get();
        $selected = $request->filled('appointment_id')
            ? Appointment::with('patient', 'doctor')->find($request->appointment_id)
            : null;
        return view('invoices.form', compact('appointments', 'patients', 'selected'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'      => ['required', Rule::exists('patients', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'appointment_id'  => ['required', Rule::exists('appointments', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'amount'          => 'required|numeric|min:0',
            'issued_at'       => 'required|date',
            'status'          => 'required|in:unpaid,paid,cancelled',
            'is_tiers_payant' => 'nullable|boolean',
            'code_acte'       => 'nullable|string|max:10',
            'montant_cnam'    => 'nullable|numeric|min:0',
            'montant_patient' => 'nullable|numeric|min:0',
            'timbre_fiscal'   => 'nullable|numeric|min:0',
            'retenue_source'  => 'nullable|numeric|min:0',
        ]);

        Invoice::create([
            'patient_id'      => $request->patient_id,
            'appointment_id'  => $request->appointment_id,
            'user_id'         => Auth::id(),
            'amount'          => $request->amount,
            'issued_at'       => $request->issued_at,
            'status'          => $request->status,
            'is_tiers_payant' => $request->is_tiers_payant ?? false,
            'code_acte'       => $request->code_acte,
            'montant_cnam'    => $request->montant_cnam ?? 0,
            'montant_patient' => $request->montant_patient ?? 0,
            'timbre_fiscal'   => $request->timbre_fiscal ?? 1.000,
            'retenue_source'  => $request->retenue_source ?? 0,
        ]);

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('patient', 'appointment.doctor.specialty', 'user');
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $appointments = Appointment::with('patient', 'doctor')
            ->where(fn($q) => $q->where('id', $invoice->appointment_id)
                ->orWhere(fn($q2) => $q2->where('status', 'completed')->whereDoesntHave('invoice')))
            ->get();
        $patients = Patient::orderBy('full_name')->get();
        return view('invoices.form', compact('invoice', 'appointments', 'patients'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount'    => 'required|numeric|min:0',
            'issued_at' => 'required|date',
            'status'    => 'required|in:unpaid,paid,cancelled',
        ]);

        $invoice->update($request->only('amount', 'issued_at', 'status'));

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }

    public function markPaid(Invoice $invoice)
    {
        $invoice->update(['status' => 'paid']);
        return response()->json(['success' => true]);
    }
}
