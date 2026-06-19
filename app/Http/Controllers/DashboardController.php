<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Clinic;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\Invoice;
use App\Models\MedicalRecord;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = $user->roles->first()?->name ?? 'admin';
        $clinic = $user->clinic;

        $data = match($role) {
            'super_admin' => $this->superAdminStats(),
            'admin'        => $this->adminStats(),
            'doctor'       => $this->doctorStats($user),
            'receptionist' => $this->receptionistStats(),
            'pharmacist'   => $this->pharmacistStats(),
            default        => [],
        };

        return view('dashboard', array_merge($data, [
            'role' => $role,
            'clinic' => $clinic,
        ]));
    }

    private function superAdminStats(): array
    {
        return [
            'platform_clinics' => Clinic::withCount(['users', 'doctors', 'patients'])
                ->orderByDesc('created_at')
                ->take(5)
                ->get(),
            'platform_summary' => [
                'clinics' => Clinic::count(),
                'trialing' => Clinic::where('billing_status', 'trialing')->count(),
                'active' => Clinic::where('billing_status', 'active')->count(),
                'past_due' => Clinic::where('billing_status', 'past_due')->count(),
            ],
        ];
    }

    private function adminStats(): array
    {
        $today = Carbon::today();

        return [
            'total_patients'       => Patient::count(),
            'total_doctors'        => Doctor::count(),
            'appointments_today'   => Appointment::whereDate('scheduled_at', $today)->count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'revenue_today'        => Invoice::whereDate('issued_at', $today)->where('status', 'paid')->sum('amount'),
            'revenue_month'        => Invoice::whereMonth('issued_at', $today->month)->where('status', 'paid')->sum('amount'),
            'unpaid_invoices'      => Invoice::where('status', 'unpaid')->count(),
            'low_stock_medicines'  => Medicine::whereColumn('quantity', '<=', 'min_stock')->count(),
            'low_stock_list'       => Medicine::whereColumn('quantity', '<=', 'min_stock')->get(),
            'recent_appointments'  => Appointment::with(['patient', 'doctor'])
                                        ->orderByDesc('scheduled_at')
                                        ->take(6)
                                        ->get(),
            'appointments_week'    => $this->appointmentsPerDay(),
        ];
    }

    private function doctorStats(\App\Models\User $user): array
    {
        $today  = Carbon::today();
        $doctor = $user->doctor;

        if (!$doctor) {
            return ['no_doctor_profile' => true];
        }

        return [
            'doctor'                   => $doctor,
            'appointments_today'       => Appointment::where('doctor_id', $doctor->id)
                                            ->whereDate('scheduled_at', $today)
                                            ->with('patient')
                                            ->orderBy('scheduled_at')
                                            ->get(),
            'appointments_today_count' => Appointment::where('doctor_id', $doctor->id)
                                            ->whereDate('scheduled_at', $today)
                                            ->count(),
            'total_patients'           => Appointment::where('doctor_id', $doctor->id)
                                            ->distinct('patient_id')
                                            ->count('patient_id'),
            'pending_count'            => Appointment::where('doctor_id', $doctor->id)
                                            ->where('status', 'pending')
                                            ->count(),
            'recent_records'           => MedicalRecord::where('doctor_id', $doctor->id)
                                            ->with('patient')
                                            ->orderByDesc('visit_date')
                                            ->take(5)
                                            ->get(),
        ];
    }

    private function receptionistStats(): array
    {
        $today = Carbon::today();

        return [
            'appointments_today'   => Appointment::whereDate('scheduled_at', $today)
                                        ->with(['patient', 'doctor'])
                                        ->orderBy('scheduled_at')
                                        ->get(),
            'appointments_count'   => Appointment::whereDate('scheduled_at', $today)->count(),
            'pending_count'        => Appointment::where('status', 'pending')->count(),
            'total_patients'       => Patient::count(),
            'new_patients_today'   => Patient::whereDate('created_at', $today)->count(),
            'unpaid_invoices'      => Invoice::where('status', 'unpaid')->with('patient')->take(5)->get(),
            'unpaid_count'         => Invoice::where('status', 'unpaid')->count(),
        ];
    }

    private function pharmacistStats(): array
    {
        return [
            'total_medicines'     => Medicine::count(),
            'low_stock'           => Medicine::whereColumn('quantity', '<=', 'min_stock')->orderBy('quantity')->get(),
            'low_stock_count'     => Medicine::whereColumn('quantity', '<=', 'min_stock')->count(),
            'out_of_stock'        => Medicine::where('quantity', 0)->count(),
            'recent_prescriptions'=> \App\Models\Prescription::with(['medicine', 'record.patient'])
                                        ->orderByDesc('created_at')
                                        ->take(8)
                                        ->get(),
        ];
    }

    private function appointmentsPerDay(): array
    {
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date   = Carbon::today()->subDays($i);
            $days[] = [
                'label' => $date->format('D'),
                'count' => Appointment::whereDate('scheduled_at', $date)->count(),
            ];
        }
        return $days;
    }
}
