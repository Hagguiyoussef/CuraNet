<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Doctor;
use App\Services\ClinicPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles')->where('clinic_id', auth()->user()->clinic_id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', fn($q) => $q->where('name', $request->role));
        }

        $users = $query->orderByDesc('created_at')->paginate(12)->withQueryString();
        $roles = Role::all();

        if ($request->ajax() || $request->has('ajax')) {
            return response()->json([
                'html'  => view('admin.users._table', compact('users'))->render(),
                'total' => $users->total(),
            ]);
        }

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::where('name', '!=', 'super_admin')->get();
        return view('admin.users.form', compact('roles'));
    }

    public function store(Request $request)
    {
        $clinic = auth()->user()->clinic;
        if (!ClinicPlan::canAdd($clinic, 'users')) {
            return back()->withErrors(['plan' => ClinicPlan::limitMessage($clinic, 'users')])->withInput();
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => ['required', Rule::in(Role::where('name', '!=', 'super_admin')->pluck('name')->all())],
        ]);

        $user = User::create([
            'clinic_id' => auth()->user()->clinic_id,
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->role);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $this->authorizeClinicUser($user);

        $roles = Role::where('name', '!=', 'super_admin')->get();
        return view('admin.users.form', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeClinicUser($user);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => ['required', Rule::in(Role::where('name', '!=', 'super_admin')->pluck('name')->all())],
        ]);

        $user->update(['name' => $request->name, 'email' => $request->email]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $user->update(['password' => Hash::make($request->password)]);
        }

        $user->syncRoles([$request->role]);

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        $this->authorizeClinicUser($user);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }

    public function toggleStatus(User $user)
    {
        $this->authorizeClinicUser($user);

        // Simple toggle via email_verified_at as active flag
        $user->update([
            'email_verified_at' => $user->email_verified_at ? null : now(),
        ]);
        return response()->json(['success' => true]);
    }

    private function authorizeClinicUser(User $user): void
    {
        abort_unless($user->clinic_id === auth()->user()->clinic_id, 404);
    }
}
