<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = MedicalRecord::with('patient', 'doctor');

        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->hasRole('doctor') && $user->doctor) {
            $query->where('doctor_id', $user->doctor->id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('diagnosis', 'like', "%$s%")
                  ->orWhereHas('patient', fn($q2) => $q2->where('full_name', 'like', "%$s%"));
            });
        }

        $records = $query->orderByDesc('visit_date')->paginate(12)->withQueryString();

        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'html'  => view('medical-records._table', compact('records'))->render(),
                'total' => $records->total(),
            ]);
        }

        return view('medical-records.index', compact('records'));
    }

    public function create(Request $request)
    {
        $patients     = Patient::orderBy('full_name')->get();
        $doctors      = Doctor::orderBy('full_name')->get();
        $medicines    = Medicine::orderBy('name')->get();
        $appointment  = $request->filled('appointment_id')
            ? Appointment::find($request->appointment_id)
            : null;
        return view('medical-records.form', compact('patients', 'doctors', 'medicines', 'appointment'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'      => ['required', Rule::exists('patients', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'doctor_id'       => ['required', Rule::exists('doctors', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'diagnosis'       => 'required|string|max:500',
            'notes'           => 'nullable|string|max:1000',
            'visit_date'      => 'required|date',
            'medicines'       => 'nullable|array',
            'medicines.*.id'       => ['required', Rule::exists('medicines', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'medicines.*.dosage'   => 'required|string|max:100',
            'medicines.*.duration' => 'required|string|max:100',
        ]);

        DB::transaction(function () use ($request) {
            $record = MedicalRecord::create([
                'patient_id' => $request->patient_id,
                'doctor_id'  => $request->doctor_id,
                'diagnosis'  => $request->diagnosis,
                'notes'      => $request->notes,
                'visit_date' => $request->visit_date,
            ]);

            if ($request->filled('medicines')) {
                foreach ($request->medicines as $med) {
                    Prescription::create([
                        'record_id'   => $record->id,
                        'medicine_id' => $med['id'],
                        'dosage'      => $med['dosage'],
                        'duration'    => $med['duration'],
                    ]);
                    // Decrease stock
                    Medicine::where('id', $med['id'])->decrement('quantity');
                }
            }
        });

        return redirect()->route('medical-records.index')->with('success', 'Medical record created.');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load('patient', 'doctor.specialty', 'prescriptions.medicine');
        return view('medical-records.show', compact('medicalRecord'));
    }

    public function edit(MedicalRecord $medicalRecord)
    {
        $patients  = Patient::orderBy('full_name')->get();
        $doctors   = Doctor::orderBy('full_name')->get();
        $medicines = Medicine::orderBy('name')->get();
        return view('medical-records.form', compact('medicalRecord', 'patients', 'doctors', 'medicines'));
    }

    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $request->validate([
            'patient_id' => ['required', Rule::exists('patients', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'doctor_id'  => ['required', Rule::exists('doctors', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'diagnosis'  => 'required|string|max:500',
            'notes'      => 'nullable|string|max:1000',
            'visit_date' => 'required|date',
        ]);

        $medicalRecord->update($request->only('patient_id', 'doctor_id', 'diagnosis', 'notes', 'visit_date'));

        return redirect()->route('medical-records.show', $medicalRecord)->with('success', 'Record updated.');
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();
        return redirect()->route('medical-records.index')->with('success', 'Record deleted.');
    }
}
