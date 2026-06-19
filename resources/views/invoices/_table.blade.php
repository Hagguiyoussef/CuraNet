@forelse($invoices as $inv)
<tr>
    <td style="color:var(--cn-muted);font-size:.78rem">#{{ str_pad($inv->id,4,'0',STR_PAD_LEFT) }}</td>
    <td>{{ $inv->patient->full_name ?? '—' }}</td>
    <td style="color:var(--cn-muted)">{{ $inv->appointment->doctor->full_name ?? '—' }}</td>
    <td style="font-family:'Syne',sans-serif;font-weight:700;color:var(--cn-teal)">{{ number_format($inv->amount,2) }} DT</td>
    <td style="color:var(--cn-muted)">{{ \Carbon\Carbon::parse($inv->issued_at)->format('d M Y') }}</td>
    <td><span class="cn-badge {{ $inv->status }}">{{ ucfirst($inv->status) }}</span></td>
    <td>
        <div style="display:flex;gap:6px">
            <a href="{{ route('invoices.show',$inv) }}" class="cn-btn cn-btn-ghost cn-btn-sm">View</a>
            @hasrole('admin|receptionist')
            @if($inv->status === 'unpaid')
            <button onclick="markPaid({{ $inv->id }},this)" class="cn-btn cn-btn-primary cn-btn-sm">Mark Paid</button>
            @endif
            <a href="{{ route('invoices.edit',$inv) }}" class="cn-btn cn-btn-ghost cn-btn-sm">Edit</a>
            <form method="POST" action="{{ route('invoices.destroy',$inv) }}" onsubmit="return confirm('Delete?')">
                @csrf @method('DELETE')
                <button class="cn-btn cn-btn-danger cn-btn-sm">Del</button>
            </form>
            @endhasrole
        </div>
    </td>
</tr>
@empty
<tr><td colspan="7" class="cn-empty">No invoices found.</td></tr>
@endforelse
<script>
function markPaid(id, btn) {
    fetch(`/invoices/${id}/paid`, {
        method:'PATCH',
        headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json'}
    }).then(r=>r.json()).then(d=>{
        if(d.success) location.reload();
    });
}
</script>