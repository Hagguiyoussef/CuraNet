<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Medicine;
use App\Models\MedicalRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $now   = Carbon::now();
        $month = $now->month;
        $year  = $now->year;

        // ── Overview stats ──
        $stats = [
            'total_patients'      => Patient::count(),
            'total_doctors'       => Doctor::count(),
            'total_appointments'  => Appointment::count(),
            'total_revenue'       => Invoice::where('status', 'paid')->sum('amount'),
            'revenue_month'       => Invoice::where('status', 'paid')->whereMonth('issued_at', $month)->whereYear('issued_at', $year)->sum('amount'),
            'appointments_month'  => Appointment::whereMonth('scheduled_at', $month)->whereYear('scheduled_at', $year)->count(),
            'new_patients_month'  => Patient::whereMonth('created_at', $month)->whereYear('created_at', $year)->count(),
            'low_stock_count'     => Medicine::whereColumn('quantity', '<=', 'min_stock')->count(),
        ];

        // ── Revenue last 6 months ──
        $revenueChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $revenueChart[] = [
                'label'  => $date->format('M Y'),
                'amount' => Invoice::where('status', 'paid')
                    ->whereMonth('issued_at', $date->month)
                    ->whereYear('issued_at', $date->year)
                    ->sum('amount'),
            ];
        }

        // ── Appointments last 30 days ──
        $apptChart = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $apptChart[] = [
                'label' => $date->format('d/m'),
                'count' => Appointment::whereDate('scheduled_at', $date)->count(),
            ];
        }

        // ── Appointments by status ──
        $apptByStatus = Appointment::selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        // ── Top doctors by appointments ──
        $topDoctors = Doctor::withCount('appointments')
            ->orderByDesc('appointments_count')->take(5)->get();

        // ── Top diagnoses ──
        $topDiagnoses = MedicalRecord::selectRaw('diagnosis, count(*) as total')
            ->groupBy('diagnosis')->orderByDesc('total')->take(5)->get();

        // ── Invoice status breakdown ──
        $invoiceStats = Invoice::selectRaw('status, count(*) as count, sum(amount) as total')
            ->groupBy('status')->get();

        // ── Gender breakdown ──
        $genderStats = Patient::selectRaw('gender, count(*) as total')
            ->groupBy('gender')->pluck('total', 'gender');

        return view('admin.reports.index', compact(
            'stats', 'revenueChart', 'apptChart',
            'apptByStatus', 'topDoctors', 'topDiagnoses',
            'invoiceStats', 'genderStats'
        ));
    }

    public function export(Request $request)
    {
        $request->validate(['type' => 'required|in:patients,appointments,invoices,medicines']);

        $type = $request->type;
        $data = match($type) {
            'patients'     => Patient::all(),
            'appointments' => Appointment::with('patient', 'doctor')->get(),
            'invoices'     => Invoice::with('patient')->get(),
            'medicines'    => Medicine::all(),
        };

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename={$type}_export.csv",
        ];

        $callback = function () use ($data, $type) {
            $file = fopen('php://output', 'w');
            // Headers
            if ($data->isNotEmpty()) {
                fputcsv($file, array_keys($data->first()->toArray()));
            }
            foreach ($data as $row) {
                fputcsv($file, $row->toArray());
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}