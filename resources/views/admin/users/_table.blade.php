@forelse($users as $user)
<tr>
    <td>
        <div style="display:flex;align-items:center;gap:10px">
            <div class="cn-avatar">{{ strtoupper(substr($user->name,0,2)) }}</div>
            <div>
                <div style="font-weight:500;color:#fff">{{ $user->name }}</div>
                <div style="font-size:.72rem;color:var(--cn-muted)">#{{ str_pad($user->id,4,'0',STR_PAD_LEFT) }}</div>
            </div>
        </div>
    </td>
    <td style="color:var(--cn-muted);font-size:.82rem">{{ $user->email }}</td>
    <td>
        @foreach($user->roles as $role)
        <span class="cn-role-badge {{ $role->name }}">{{ ucfirst($role->name) }}</span>
        @endforeach
    </td>
    <td>
        <span class="cn-status-dot {{ $user->email_verified_at ? 'active' : 'inactive' }}"></span>
        {{ $user->email_verified_at ? 'Active' : 'Inactive' }}
    </td>
    <td style="color:var(--cn-muted);font-size:.82rem">{{ $user->created_at->format('d M Y') }}</td>
    <td>
        <div style="display:flex;gap:6px">
            <a href="{{ route('admin.users.edit',$user) }}" class="cn-btn cn-btn-ghost cn-btn-sm">Edit</a>
            @if($user->id !== auth()->id())
            <form method="POST" action="{{ route('admin.users.destroy',$user) }}" onsubmit="return confirm('Delete this user?')">
                @csrf @method('DELETE')
                <button class="cn-btn cn-btn-danger cn-btn-sm">Delete</button>
            </form>
            @endif
        </div>
    </td>
</tr>
@empty
<tr><td colspan="6" class="cn-empty">No users found.</td></tr>
@endforelse