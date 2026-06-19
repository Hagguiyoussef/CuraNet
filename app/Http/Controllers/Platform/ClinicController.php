<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use App\Models\User;
use App\Services\ClinicPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class ClinicController extends Controller
{
    public function index(Request $request): View
    {
        $query = Clinic::withCount(['users', 'doctors', 'patients']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('billing_email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('plan')) {
            $query->where('plan', $request->plan);
        }

        $clinics = $query->orderByDesc('created_at')->paginate(12)->withQueryString();

        return view('platform.clinics.index', [
            'clinics' => $clinics,
            'plans' => ClinicPlan::plans(),
            'stats' => [
                'clinics' => Clinic::count(),
                'trialing' => Clinic::where('billing_status', 'trialing')->count(),
                'active' => Clinic::where('billing_status', 'active')->count(),
                'past_due' => Clinic::where('billing_status', 'past_due')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('platform.clinics.create', [
            'plans' => ClinicPlan::plans(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand_name' => ['nullable', 'string', 'max:255'],
            'mail_domain' => ['nullable', 'string', 'max:255', 'unique:clinics,mail_domain'],
            'billing_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'plan' => ['required', Rule::in(array_keys(ClinicPlan::plans()))],
            'billing_status' => ['required', Rule::in(['trialing', 'active', 'past_due', 'cancelled'])],
            'trial_ends_at' => ['nullable', 'date'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'admin_password' => ['required', 'string', 'min:8'],
        ]);

        $base = Str::slug($validated['name']) ?: 'clinic';
        $slug = $base;
        $counter = 2;

        while (Clinic::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        $clinic = Clinic::create([
            'name' => $validated['name'],
            'brand_name' => $validated['brand_name'] ?: $validated['name'],
            'mail_domain' => $validated['mail_domain'] ?: "{$base}.hannibal.curanet.com",
            'slug' => $slug,
            'plan' => $validated['plan'],
            'trial_ends_at' => $validated['trial_ends_at'] ?? now()->addDays(14),
            'billing_status' => $validated['billing_status'],
            'billing_email' => $validated['billing_email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        $user = User::create([
            'clinic_id' => $clinic->id,
            'name' => $validated['admin_name'],
            'email' => $validated['admin_email'],
            'password' => Hash::make($validated['admin_password']),
        ]);

        Role::firstOrCreate(['name' => 'admin']);
        $user->assignRole('admin');

        return redirect()->route('platform.clinics.show', $clinic)->with('success', 'Clinic dashboard created.');
    }

    public function show(Clinic $clinic): View
    {
        $clinic->loadCount(['users', 'doctors', 'patients']);
        $clinic->load(['users.roles']);

        return view('platform.clinics.show', [
            'clinic' => $clinic,
            'plans' => ClinicPlan::plans(),
        ]);
    }

    public function update(Request $request, Clinic $clinic): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'brand_name' => ['nullable', 'string', 'max:255'],
            'mail_domain' => ['nullable', 'string', 'max:255', Rule::unique('clinics', 'mail_domain')->ignore($clinic->id)],
            'plan' => ['required', Rule::in(array_keys(ClinicPlan::plans()))],
            'billing_status' => ['required', Rule::in(['trialing', 'active', 'past_due', 'cancelled'])],
            'trial_ends_at' => ['nullable', 'date'],
        ]);

        $clinic->update([
            ...$validated,
            'name' => $validated['name'] ?? $clinic->name,
            'brand_name' => $validated['brand_name'] ?? ($validated['name'] ?? $clinic->brand_name ?? $clinic->name),
            'mail_domain' => $validated['mail_domain'] ?? $clinic->mail_domain,
        ]);

        return redirect()->route('platform.clinics.show', $clinic)->with('success', 'Clinic subscription updated.');
    }
}
