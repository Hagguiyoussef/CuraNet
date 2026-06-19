@forelse($records as $r)
<tr>
    <td>{{ $r->patient->full_name ?? '—' }}</td>
    <td>{{ $r->doctor->full_name ?? '—' }}</td>
    <td>{{ Str::limit($r->diagnosis, 50) }}</td>
    <td>{{ \Carbon\Carbon::parse($r->visit_date)->format('d M Y') }}</td>
    <td>
        @if($r->prescriptions_count ?? $r->prescriptions->count())
        <span style="background:rgba(0,210,200,.1);border:1px solid rgba(0,210,200,.2);color:var(--cn-teal);padding:3px 10px;border-radius:20px;font-size:.72rem;">
            {{ $r->prescriptions_count ?? $r->prescriptions->count() }} medicine{{ ($r->prescriptions_count ?? $r->prescriptions->count()) !== 1 ? 's' : '' }}
        </span>
        @else
        <span style="color:var(--cn-muted);font-size:.82rem">None</span>
        @endif
    </td>
    <td>
        <div style="display:flex;gap:6px">
            <a href="{{ route('medical-records.show', $r) }}" class="cn-btn cn-btn-ghost cn-btn-sm">View</a>
            @hasrole('admin|doctor')
            <a href="{{ route('medical-records.edit', $r) }}" class="cn-btn cn-btn-ghost cn-btn-sm">Edit</a>
            <form method="POST" action="{{ route('medical-records.destroy', $r) }}" onsubmit="return confirm('Delete?')">
                @csrf @method('DELETE')
                <button class="cn-btn cn-btn-danger cn-btn-sm">Del</button>
            </form>
            @endhasrole
        </div>
    </td>
</tr>
@empty
<tr><td colspan="6" class="cn-empty">No medical records found.</td></tr>
@endforelse