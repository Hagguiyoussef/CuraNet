@forelse($appointments as $a)
<tr>
    <td>{{ $a->patient->full_name ?? '—' }}</td>
    <td>{{ $a->doctor->full_name ?? '—' }}</td>
    <td>{{ \Carbon\Carbon::parse($a->scheduled_at)->format('d M Y, H:i') }}</td>
    <td>
        @hasrole('admin|receptionist|doctor')
        <select class="cn-status-select cn-badge {{ $a->status }}" onchange="updateStatus({{ $a->id }},this)">
            @foreach(['pending','confirmed','completed','cancelled'] as $s)
            <option value="{{ $s }}" {{ $a->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @else
        <span class="cn-badge {{ $a->status }}">{{ ucfirst($a->status) }}</span>
        @endhasrole
    </td>
    <td style="color:var(--cn-muted);font-size:.82rem">{{ Str::limit($a->notes,40) ?? '—' }}</td>
    <td>
        <div class="cn-actions">
            <a href="{{ route('appointments.show',$a) }}" class="cn-btn cn-btn-ghost cn-btn-sm">View</a>
            @hasrole('admin|receptionist')
            <a href="{{ route('appointments.edit',$a) }}" class="cn-btn cn-btn-ghost cn-btn-sm">Edit</a>
            <form method="POST" action="{{ route('appointments.destroy',$a) }}" onsubmit="return confirm('Delete?')">
                @csrf @method('DELETE')
                <button class="cn-btn cn-btn-danger cn-btn-sm">Del</button>
            </form>
            @endhasrole
        </div>
    </td>
</tr>
@empty
<tr><td colspan="6" class="cn-empty">No appointments found.</td></tr>
@endforelse
<script>
function updateStatus(id,sel){
    fetch(`/appointments/${id}/status`,{
        method:'PATCH',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body:JSON.stringify({status:sel.value})
    }).then(r=>r.json()).then(d=>{
        sel.className='cn-status-select cn-badge '+d.status;
    });
}
</script>