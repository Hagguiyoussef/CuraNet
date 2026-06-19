@forelse($patients as $patient)
    <tr>
        <td>
            <div style="display:flex; align-items:center; gap:10px;">
                <div class="cn-patient-avatar {{ $patient->gender }}">
                    {{ strtoupper(substr($patient->full_name, 0, 2)) }}
                </div>
                <div>
                    <div class="cn-patient-name">{{ $patient->full_name }}</div>
                    <div class="cn-patient-id">#{{ str_pad($patient->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>
        </td>
        <td><span class="cn-gender {{ $patient->gender }}">{{ ucfirst($patient->gender) }}</span></td>
        <td>
            {{ \Carbon\Carbon::parse($patient->birth_date)->format('d M Y') }}
            <div style="font-size:0.72rem; color:var(--cn-muted);">{{ \Carbon\Carbon::parse($patient->birth_date)->age }} yrs</div>
        </td>
        <td>{{ $patient->phone ?? '—' }}</td>
        <td>
            @if($patient->blood_type)
                <span class="cn-blood">{{ $patient->blood_type }}</span>
            @else
                <span style="color:var(--cn-muted);">—</span>
            @endif
        </td>
        <td style="color:var(--cn-muted);">{{ $patient->created_at->format('d M Y') }}</td>
        <td>
            <div class="cn-actions">
                <a href="{{ route('patients.show', $patient) }}" class="cn-btn cn-btn-ghost cn-btn-sm">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </a>
                @if(auth()->user()?->hasRole('admin') || auth()->user()?->hasRole('receptionist'))
                <a href="{{ route('patients.edit', $patient) }}" class="cn-btn cn-btn-ghost cn-btn-sm">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
                @endif
                @if(auth()->user()?->hasRole('admin'))
                <form method="POST" action="{{ route('patients.destroy', $patient) }}" onsubmit="return confirm('Delete this patient?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="cn-btn cn-btn-danger cn-btn-sm">
                        <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
                @endif
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7">
            <div class="cn-empty">
                <div class="cn-empty-icon">🏥</div>
                <div class="cn-empty-text">No patients found.</div>
            </div>
        </td>
    </tr>
@endforelse