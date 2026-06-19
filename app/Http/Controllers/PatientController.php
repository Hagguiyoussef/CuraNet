<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Services\ClinicPlan;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('full_name', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%")
                  ->orWhere('blood_type', 'like', "%$s%");
            });
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        $patients = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        // AJAX live search — return JSON
        if ($request->ajax() || $request->has('ajax')) {
            $html = view('patients._table', compact('patients'))->render();
            $pagination = view('patients._pagination', compact('patients'))->render();
            return response()->json([
                'html'       => $html,
                'pagination' => $pagination,
                'total'      => $patients->total(),
            ]);
        }

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $clinic = auth()->user()->clinic;
        if (!ClinicPlan::canAdd($clinic, 'patients')) {
            return back()->withErrors(['plan' => ClinicPlan::limitMessage($clinic, 'patients')])->withInput();
        }

        $validated = $request->validate([
            'full_name'    => 'required|string|max:255',
            'birth_date'   => 'required|date|before:today',
            'gender'       => 'required|in:male,female',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:500',
            'blood_type'   => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'is_cnam'      => 'nullable|boolean',
            'cnam_number'  => 'nullable|string|max:13',
            'cnam_regime'  => 'nullable|in:CNSS,CNRPS,privé,autre',
        ]);

        Patient::create($validated);

        return redirect()->route('patients.index')
            ->with('success', 'Patient added successfully.');
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'appointments.doctor',
            'medicalRecords.doctor',
            'medicalRecords.prescriptions.medicine',
            'invoices',
        ]);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'full_name'    => 'required|string|max:255',
            'birth_date'   => 'required|date|before:today',
            'gender'       => 'required|in:male,female',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:500',
            'blood_type'   => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'is_cnam'      => 'nullable|boolean',
            'cnam_number'  => 'nullable|string|max:13',
            'cnam_regime'  => 'nullable|in:CNSS,CNRPS,privé,autre',
        ]);

        $patient->update($validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Patient updated successfully.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Patient deleted successfully.');
    }
}
