<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with('patient', 'doctor');

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->hasRole('doctor')) {
            $query->where('doctor_id', Auth::user()->doctor->id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('patient', fn($q2) => $q2->where('full_name', 'like', "%$s%"))
                  ->orWhereHas('doctor', fn($q2) => $q2->where('full_name', 'like', "%$s%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('scheduled_at', $request->date);
        }

        $appointments = $query->orderByDesc('scheduled_at')->paginate(12)->withQueryString();

        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'html'  => view('appointments._table', compact('appointments'))->render(),
                'total' => $appointments->total(),
            ]);
        }

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::orderBy('full_name')->get();
        $doctors  = Doctor::with('specialty')->orderBy('full_name')->get();
        return view('appointments.form', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'   => ['required', Rule::exists('patients', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'doctor_id'    => ['required', Rule::exists('doctors', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'scheduled_at' => 'required|date|after:now',
            'notes'        => 'nullable|string|max:500',
        ]);

        Appointment::create([
            'patient_id'   => $request->patient_id,
            'doctor_id'    => $request->doctor_id,
            'scheduled_at' => $request->scheduled_at,
            'status'       => 'pending',
            'notes'        => $request->notes,
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment booked successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load('patient', 'doctor.specialty', 'invoice');
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('full_name')->get();
        $doctors  = Doctor::with('specialty')->orderBy('full_name')->get();
        return view('appointments.form', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'patient_id'   => ['required', Rule::exists('patients', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'doctor_id'    => ['required', Rule::exists('doctors', 'id')->where('clinic_id', auth()->user()->clinic_id)],
            'scheduled_at' => 'required|date',
            'status'       => 'required|in:pending,confirmed,completed,cancelled',
            'notes'        => 'nullable|string|max:500',
        ]);

        $appointment->update($request->only('patient_id', 'doctor_id', 'scheduled_at', 'status', 'notes'));

        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,completed,cancelled']);
        $appointment->update(['status' => $request->status]);
        return response()->json(['success' => true, 'status' => $appointment->status]);
    }
}
