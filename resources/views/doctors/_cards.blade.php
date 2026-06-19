@forelse($doctors as $doctor)
<div class="cn-doctor-card">
    <div class="cn-doctor-top">
        <div class="cn-doctor-avatar">{{ strtoupper(substr($doctor->full_name,0,2)) }}</div>
        <div>
            <div class="cn-doctor-name">{{ $doctor->full_name }}</div>
            <div class="cn-doctor-spec">{{ $doctor->specialty->name ?? '—' }}</div>
            <div class="cn-doctor-phone">{{ $doctor->phone ?? 'No phone' }}</div>
        </div>
    </div>
    @if($doctor->bio)
    <div class="cn-doctor-bio">{{ Str::limit($doctor->bio, 80) }}</div>
    @endif
    <div class="cn-doctor-footer">
        <a href="{{ route('doctors.show', $doctor) }}" class="cn-btn cn-btn-ghost cn-btn-sm">View</a>
        @hasrole('admin')
        <a href="{{ route('doctors.edit', $doctor) }}" class="cn-btn cn-btn-ghost cn-btn-sm">Edit</a>
        <form method="POST" action="{{ route('doctors.destroy', $doctor) }}" onsubmit="return confirm('Delete this doctor?')">
            @csrf @method('DELETE')
            <button class="cn-btn cn-btn-danger cn-btn-sm">Delete</button>
        </form>
        @endhasrole
    </div>
</div>
@empty
<div class="cn-empty" style="grid-column:1/-1">No doctors found.</div>
@endforelse