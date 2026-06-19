@forelse($medicines as $m)
@php
    $status = $m->quantity == 0 ? 'out' : ($m->quantity <= $m->min_stock ? 'low' : 'ok');
    $statusLabel = $m->quantity == 0 ? 'Out of stock' : ($m->quantity <= $m->min_stock ? 'Low stock' : 'In stock');
@endphp
<tr>
    <td style="font-weight:500;color:#fff">{{ $m->name }}</td>
    <td style="color:var(--cn-muted)">{{ $m->category ?? '—' }}</td>
    <td style="font-family:'Syne',sans-serif;color:var(--cn-teal)">{{ number_format($m->price,2) }} DT</td>
    <td id="stock-{{ $m->id }}" class="cn-stock-{{ $status }}">{{ $m->quantity }}</td>
    <td style="color:var(--cn-muted)">{{ $m->min_stock }}</td>
    <td><span class="cn-badge {{ $status }}">{{ $statusLabel }}</span></td>
    <td>
        <div style="display:flex;gap:6px;flex-wrap:wrap">
            @hasrole('admin|pharmacist')
            <button onclick="openRestock({{ $m->id }}, '{{ addslashes($m->name) }}')" class="cn-btn cn-btn-ghost cn-btn-sm">Restock</button>
            <a href="{{ route('medicines.edit', $m) }}" class="cn-btn cn-btn-ghost cn-btn-sm">Edit</a>
            <form method="POST" action="{{ route('medicines.destroy', $m) }}" onsubmit="return confirm('Delete?')">
                @csrf @method('DELETE')
                <button class="cn-btn cn-btn-danger cn-btn-sm">Del</button>
            </form>
            @endhasrole
        </div>
    </td>
</tr>
@empty
<tr><td colspan="7" class="cn-empty">No medicines found.</td></tr>
@endforelse