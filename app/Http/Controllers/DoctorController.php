<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use App\Services\ClinicPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('specialty', 'user');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('full_name', 'like', "%{$s}%")
                  ->orWhereHas('specialty', fn($sq) => $sq->where('name', 'like', "%{$s}%"));
            });
        }
        if ($request->filled('specialty')) {
            $query->where('specialty_id', $request->specialty);
        }
        $doctors     = $query->orderBy('full_name')->paginate(10)->withQueryString();
        $specialties = Specialty::orderBy('name')->get();

        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'html'  => view('doctors._cards', compact('doctors'))->render(),
                'total' => $doctors->total(),
            ]);
        }

        return view('doctors.index', compact('doctors', 'specialties'));
    }

    public function create()
    {
        $specialties = Specialty::orderBy('name')->get();
        return view('doctors.form', compact('specialties'));
    }

    public function store(Request $request)
    {
        $clinic = auth()->user()->clinic;
        if (!ClinicPlan::canAdd($clinic, 'users')) {
            return back()->withErrors(['plan' => ClinicPlan::limitMessage($clinic, 'users')])->withInput();
        }
        if (!ClinicPlan::canAdd($clinic, 'doctors')) {
            return back()->withErrors(['plan' => ClinicPlan::limitMessage($clinic, 'doctors')])->withInput();
        }

        $request->validate([
            'full_name'           => 'required|string|max:255',
            'specialty_id'        => 'required|exists:specialties,id',
            'phone'               => 'nullable|string|max:20',
            'bio'                 => 'nullable|string|max:1000',
            'email'               => 'required|email|unique:users,email',
            'password'            => 'required|string|min:8|confirmed',
            'code_conventionnel'  => 'nullable|string|max:20',
            'specialite_cnam'     => 'nullable|string|max:10',
        ]);

        $user = User::create([
            'clinic_id' => auth()->user()->clinic_id,
            'name'     => $request->full_name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $user->assignRole('doctor');

        Doctor::create([
            'user_id'             => $user->id,
            'specialty_id'        => $request->specialty_id,
            'full_name'           => $request->full_name,
            'phone'               => $request->phone,
            'bio'                 => $request->bio,
            'code_conventionnel'  => $request->code_conventionnel,
            'specialite_cnam'     => $request->specialite_cnam,
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor added successfully.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('specialty', 'appointments.patient', 'schedules', 'medicalRecords.patient');
        return view('doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $specialties = Specialty::orderBy('name')->get();
        return view('doctors.form', compact('doctor', 'specialties'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'full_name'           => 'required|string|max:255',
            'specialty_id'        => 'required|exists:specialties,id',
            'phone'               => 'nullable|string|max:20',
            'bio'                 => 'nullable|string|max:1000',
            'code_conventionnel'  => 'nullable|string|max:20',
            'specialite_cnam'     => 'nullable|string|max:10',
        ]);

        $doctor->update($request->only('full_name', 'specialty_id', 'phone', 'bio', 'code_conventionnel', 'specialite_cnam'));
        $doctor->user->update(['name' => $request->full_name]);

        return redirect()->route('doctors.show', $doctor)->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->user->delete();
        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully.');
    }
}
