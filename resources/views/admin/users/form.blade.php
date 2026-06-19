<x-app-layout>
@php($profileMode = $profileMode ?? false)
<x-slot name="title">{{ $profileMode ? 'Profile' : (isset($user) ? 'Edit User' : 'Add User') }}</x-slot>
<style>
.cn-form-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:18px;max-width:580px;overflow:hidden}
.cn-form-header{padding:1.5rem 2rem;border-bottom:1px solid var(--cn-border);display:flex;align-items:center;gap:12px}
.cn-form-icon{width:40px;height:40px;border-radius:10px;background:rgba(0,210,200,.1);display:flex;align-items:center;justify-content:center;color:var(--cn-teal)}
.cn-form-title{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:#fff}
.cn-form-sub{font-size:.78rem;color:var(--cn-muted);margin-top:2px}
.cn-body{padding:2rem}
.cn-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem}
@media(max-width:600px){.cn-grid{grid-template-columns:1fr}}
.cn-full{grid-column:1/-1}
.cn-field{display:flex;flex-direction:column;gap:7px}
.cn-label{font-size:.75rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:#7a9ab8}
.cn-req{color:var(--cn-error)}
.cn-input,.cn-sel{background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:11px 14px;font-family:'DM Sans',sans-serif;font-size:.9rem;color:var(--cn-text);outline:none;transition:border-color .2s;width:100%}
.cn-input:focus,.cn-sel:focus{border-color:var(--cn-teal);box-shadow:0 0 0 3px rgba(0,210,200,.1)}
.cn-input.err{border-color:var(--cn-error)}
.cn-err{font-size:.75rem;color:var(--cn-error)}
.cn-footer{padding:1.25rem 2rem;border-top:1px solid var(--cn-border);display:flex;justify-content:flex-end;gap:10px}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff;box-shadow:0 6px 20px rgba(0,210,200,.25)}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
.cn-role-desc{font-size:.75rem;color:var(--cn-muted);margin-top:4px}
</style>

@if($errors->any())
<div style="background:rgba(255,94,122,.08);border:1px solid rgba(255,94,122,.25);border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;color:var(--cn-error);font-size:.85rem">
    <strong>Please fix:</strong>
    <ul style="margin-top:.5rem;padding-left:1.25rem">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

@if(session('status') === 'profile-updated')
<div class="cn-flash success">Profile updated successfully.</div>
@endif

<div class="cn-form-card">
    <div class="cn-form-header">
        <div class="cn-form-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </div>
        <div>
            <div class="cn-form-title">{{ $profileMode ? 'Edit Profile' : (isset($user) ? 'Edit User' : 'Add New User') }}</div>
            <div class="cn-form-sub">{{ $profileMode ? 'Update your account information' : (isset($user) ? 'Update user info and role' : 'Create a new system user') }}</div>
        </div>
    </div>

    <form method="POST" action="{{ $profileMode ? route('profile.update') : (isset($user) ? route('admin.users.update',$user) : route('admin.users.store')) }}">
        @csrf
        @if(isset($user)) @method('PATCH') @endif
        <div class="cn-body">
            <div class="cn-grid">
                <div class="cn-field cn-full">
                    <label class="cn-label">Full Name <span class="cn-req">*</span></label>
                    <input type="text" name="name" class="cn-input {{ $errors->has('name')?'err':'' }}"
                        value="{{ old('name', $user->name ?? '') }}" required>
                    @error('name')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field cn-full">
                    <label class="cn-label">Email <span class="cn-req">*</span></label>
                    <input type="email" name="email" class="cn-input {{ $errors->has('email')?'err':'' }}"
                        value="{{ old('email', $user->email ?? '') }}" required>
                    @error('email')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Password {{ isset($user) ? '' : '*' }}</label>
                    <input type="password" name="password" class="cn-input {{ $errors->has('password')?'err':'' }}"
                        placeholder="{{ isset($user) ? 'Leave blank to keep current' : 'Min. 8 characters' }}"
                        {{ isset($user) ? '' : 'required' }}>
                    @error('password')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="cn-input" placeholder="Repeat password">
                </div>

                @if($profileMode)
                    <div class="cn-field cn-full">
                        <label class="cn-label">Role</label>
                        <input type="text" class="cn-input" value="{{ ucfirst($user->roles->first()?->name ?? 'user') }}" disabled>
                        <div class="cn-role-desc">Roles are managed by an administrator.</div>
                    </div>
                @else
                    <div class="cn-field cn-full">
                        <label class="cn-label">Role <span class="cn-req">*</span></label>
                        <select name="role" class="cn-sel {{ $errors->has('role')?'err':'' }}" required onchange="showRoleDesc(this)">
                            <option value="">Select a role</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role', isset($user) ? $user->roles->first()?->name : '') === $role->name ? 'selected' : '' }}>
                                {{ ucfirst($role->name) }}
                            </option>
                            @endforeach
                        </select>
                        @error('role')<span class="cn-err">{{ $message }}</span>@enderror
                        <div class="cn-role-desc" id="role-desc"></div>
                    </div>
                @endif
            </div>
        </div>
        <div class="cn-footer">
            <a href="{{ $profileMode ? route('dashboard') : route('admin.users.index') }}" class="cn-btn cn-btn-ghost">Cancel</a>
            <button type="submit" class="cn-btn cn-btn-primary">{{ isset($user) ? 'Save Changes' : 'Create User' }}</button>
        </div>
    </form>
</div>

<script>
const roleDesc = {
    admin:        'Full access to all modules and settings.',
    doctor:       'Can view appointments, create medical records and prescriptions.',
    receptionist: 'Can manage patients, appointments and invoices.',
    pharmacist:   'Can manage pharmacy stock and view prescriptions.',
};
function showRoleDesc(sel) {
    const el = document.getElementById('role-desc');
    el.textContent = roleDesc[sel.value] || '';
}
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.querySelector('select[name="role"]');
    if(sel && sel.value) showRoleDesc(sel);
});
</script>
</x-app-layout>
