<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'clinic_name' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $clinic = Clinic::create([
            'name' => $request->clinic_name,
            'brand_name' => $request->clinic_name,
            'mail_domain' => $this->uniqueMailDomain($request->clinic_name),
            'slug' => $this->uniqueClinicSlug($request->clinic_name),
            'plan' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'billing_status' => 'trialing',
        ]);

        $user = User::create([
            'clinic_id' => $clinic->id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        Role::firstOrCreate(['name' => 'admin']);
        $user->assignRole('admin');

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    private function uniqueClinicSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'clinic';
        $slug = $base;
        $counter = 2;

        while (Clinic::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function uniqueMailDomain(string $name): string
    {
        $base = Str::slug($name) ?: 'clinic';
        $domain = "{$base}.hannibal.curanet.com";
        $counter = 2;

        while (Clinic::where('mail_domain', $domain)->exists()) {
            $domain = "{$base}-{$counter}.hannibal.curanet.com";
            $counter++;
        }

        return $domain;
    }
}
