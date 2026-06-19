<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use App\Services\ClinicPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClinicSettingsController extends Controller
{
    public function edit(): View
    {
        $clinic = auth()->user()->clinic;

        return view('admin.clinic-settings.edit', [
            'clinic' => $clinic,
            'plans' => ClinicPlan::plans(),
            'usage' => [
                'users' => ClinicPlan::usage($clinic, 'users'),
                'doctors' => ClinicPlan::usage($clinic, 'doctors'),
                'patients' => ClinicPlan::usage($clinic, 'patients'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $clinic = $request->user()->clinic;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand_name' => ['nullable', 'string', 'max:255'],
            'mail_domain' => ['nullable', 'string', 'max:255', Rule::unique('clinics', 'mail_domain')->ignore($clinic->id)],
            'billing_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'plan' => ['required', Rule::in(array_keys(ClinicPlan::plans()))],
        ]);

        $clinic->update([
            ...$validated,
            'brand_name' => $validated['brand_name'] ?? $validated['name'],
            'mail_domain' => $validated['mail_domain'] ?? $clinic->mail_domain,
            'slug' => $this->uniqueSlug($validated['name'], $clinic->id),
        ]);

        return redirect()->route('admin.clinic.edit')->with('success', 'Clinic settings updated.');
    }

    private function uniqueSlug(string $name, int $clinicId): string
    {
        $base = Str::slug($name) ?: 'clinic';
        $slug = $base;
        $counter = 2;

        while (
            Clinic::query()
                ->where('slug', $slug)
                ->whereKeyNot($clinicId)
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
