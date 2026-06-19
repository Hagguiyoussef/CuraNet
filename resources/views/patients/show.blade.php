<x-app-layout>
    <x-slot name="title">{{ $patient->full_name }}</x-slot>

    <style>
        .cn-back { display: inline-flex; align-items: center; gap: 6px; color: var(--cn-muted); font-size: 0.85rem; text-decoration: none; margin-bottom: 1.5rem; transition: color 0.15s; }
        .cn-back:hover { color: var(--cn-teal); }

        .cn-profile-grid { display: grid; grid-template-columns: 300px 1fr; gap: 1.5rem; }
        @media (max-width: 900px) { .cn-profile-grid { grid-template-columns: 1fr; } }

        .cn-profile-card {
            background: var(--cn-surface2);
            border: 1px solid var(--cn-border);
            border-radius: 18px;
            overflow: hidden;
            height: fit-content;
        }

        .cn-profile-hero {
            background: linear-gradient(135deg, rgba(0,210,200,0.12), rgba(26,143,255,0.08));
            padding: 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid var(--cn-border);
        }

        .cn-profile-avatar {
            width: 72px; height: 72px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 1rem;
            box-shadow: 0 0 0 4px rgba(0,210,200,0.15);
        }

        .cn-profile-avatar.male   { background: rgba(26,143,255,0.2); color: var(--cn-blue); }
        .cn-profile-avatar.female { background: rgba(0,210,200,0.2); color: var(--cn-teal); }

        .cn-profile-name { font-family: 'Syne', sans-serif; font-size: 1.1rem; font-weight: 700; color: #fff; }
        .cn-profile-id   { font-size: 0.75rem; color: var(--cn-muted); margin-top: 3px; }

        .cn-profile-info { padding: 1.25rem 1.5rem; }

        .cn-info-row {
            display: flex; align-items: flex-start; justify-content: space-between;
            padding: 0.65rem 0;
            border-bottom: 1px solid rgba(0,210,200,0.05);
            font-size: 0.85rem;
        }

        .cn-info-row:last-child { border-bottom: none; }
        .cn-info-label { color: var(--cn-muted); }
        .cn-info-val   { color: var(--cn-text); font-weight: 500; text-align: right; max-width: 60%; }

        .cn-blood {
            display: inline-block; padding: 2px 8px; border-radius: 6px;
            font-size: 0.75rem; font-weight: 700;
            background: rgba(255,94,122,0.12); color: var(--cn-error);
            font-family: 'Syne', sans-serif;
        }

        .cn-gender { display: inline-flex; align-items: center; gap: 5px; padding: 2px 9px; border-radius: 20px; font-size: 0.72rem; font-weight: 500; }
        .cn-gender.male   { background: rgba(26,143,255,0.12); color: var(--cn-blue); }
        .cn-gender.female { background: rgba(0,210,200,0.12); color: var(--cn-teal); }

        .cn-profile-actions { padding: 1rem 1.5rem; border-top: 1px solid var(--cn-border); display: flex; flex-direction: column; gap: 8px; }

        .cn-btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 16px; border-radius: 10px; font-family: 'Syne', sans-serif; font-size: 0.85rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: all 0.18s; border: none; justify-content: center; }
        .cn-btn-primary { background: linear-gradient(135deg, var(--cn-teal), var(--cn-blue)); color: #fff; box-shadow: 0 4px 16px rgba(0,210,200,0.2); }
        .cn-btn-primary:hover { transform: translateY(-1px); }
        .cn-btn-ghost { background: transparent; border: 1px solid var(--cn-border); color: var(--cn-muted); }
        .cn-btn-ghost:hover { background: rgba(0,210,200,0.07); color: var(--cn-text); }
        .cn-btn-danger { background: rgba(255,94,122,0.1); border: 1px solid rgba(255,94,122,0.2); color: var(--cn-error); }
        .cn-btn-danger:hover { background: rgba(255,94,122,0.2); }

        /* Right column */
        .cn-tabs { display: flex; gap: 4px; margin-bottom: 1.25rem; background: var(--cn-surface2); border: 1px solid var(--cn-border); border-radius: 12px; padding: 4px; width: fit-content; }
        .cn-tab { padding: 7px 16px; border-radius: 9px; font-size: 0.82rem; font-weight: 500; color: var(--cn-muted); cursor: pointer; transition: all 0.15s; border: none; background: none; }
        .cn-tab.active { background: rgba(0,210,200,0.12); color: var(--cn-teal); }

        .cn-section-title { font-family: 'Syne', sans-serif; font-size: 0.95rem; font-weight: 700; color: #fff; margin-bottom: 1rem; }

        .cn-table-card { background: var(--cn-surface2); border: 1px solid var(--cn-border); border-radius: 14px; overflow: hidden; margin-bottom: 1.25rem; }
        .cn-table { width: 100%; border-collapse: collapse; }
        .cn-table th { padding: 0.75rem 1.25rem; font-size: 0.68rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--cn-muted); text-align: left; border-bottom: 1px solid var(--cn-border); font-weight: 500; }
        .cn-table td { padding: 0.85rem 1.25rem; font-size: 0.85rem; color: var(--cn-text); border-bottom: 1px solid rgba(0,210,200,0.05); vertical-align: top; }
        .cn-table tr:last-child td { border-bottom: none; }
        .cn-table tbody tr:hover td { background: rgba(0,210,200,0.03); }

        .cn-badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 20px; font-size: 0.72rem; font-weight: 500; }
        .cn-badge.pending   { background: rgba(245,158,11,0.15); color: #f59e0b; }
        .cn-badge.confirmed { background: rgba(26,143,255,0.15); color: var(--cn-blue); }
        .cn-badge.completed { background: rgba(16,185,129,0.15); color: #10b981; }
        .cn-badge.cancelled { background: rgba(255,94,122,0.15); color: var(--cn-error); }
        .cn-badge.paid      { background: rgba(16,185,129,0.15); color: #10b981; }
        .cn-badge.unpaid    { background: rgba(245,158,11,0.15); color: #f59e0b; }

        .cn-empty { padding: 2.5rem; text-align: center; color: var(--cn-muted); font-size: 0.85rem; }

        .cn-record-card {
            background: rgba(5,15,28,0.6);
            border: 1px solid var(--cn-border);
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 0.75rem;
        }

        .cn-record-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem; flex-wrap: wrap; gap: 0.5rem; }
        .cn-record-diagnosis { font-weight: 600; color: #fff; font-size: 0.9rem; }
        .cn-record-date { font-size: 0.75rem; color: var(--cn-muted); }
        .cn-record-doctor { font-size: 0.78rem; color: var(--cn-teal); margin-bottom: 0.5rem; }
        .cn-record-notes { font-size: 0.82rem; color: var(--cn-muted); line-height: 1.6; }

        .cn-presc-list { margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--cn-border); display: flex; flex-wrap: wrap; gap: 6px; }
        .cn-presc-pill { background: rgba(0,210,200,0.08); border: 1px solid rgba(0,210,200,0.15); border-radius: 20px; padding: 3px 10px; font-size: 0.75rem; color: var(--cn-teal); }
    </style>

    <a href="{{ route('patients.index') }}" class="cn-back">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Back to Patients
    </a>

    <div class="cn-profile-grid">

        {{-- Left: Profile card --}}
        <div>
            <div class="cn-profile-card">
                <div class="cn-profile-hero">
                    <div class="cn-profile-avatar {{ $patient->gender }}">
                        {{ strtoupper(substr($patient->full_name, 0, 2)) }}
                    </div>
                    <div class="cn-profile-name">{{ $patient->full_name }}</div>
                    <div class="cn-profile-id">#{{ str_pad($patient->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>

                <div class="cn-profile-info">
                    <div class="cn-info-row">
                        <span class="cn-info-label">Gender</span>
                        <span class="cn-info-val"><span class="cn-gender {{ $patient->gender }}">{{ ucfirst($patient->gender) }}</span></span>
                    </div>
                    <div class="cn-info-row">
                        <span class="cn-info-label">Date of Birth</span>
                        <span class="cn-info-val">{{ \Carbon\Carbon::parse($patient->birth_date)->format('d M Y') }}</span>
                    </div>
                    <div class="cn-info-row">
                        <span class="cn-info-label">Age</span>
                        <span class="cn-info-val">{{ \Carbon\Carbon::parse($patient->birth_date)->age }} years</span>
                    </div>
                    <div class="cn-info-row">
                        <span class="cn-info-label">Blood Type</span>
                        <span class="cn-info-val">
                            @if($patient->blood_type)
                                <span class="cn-blood">{{ $patient->blood_type }}</span>
                            @else — @endif
                        </span>
                    </div>
                    <div class="cn-info-row">
                        <span class="cn-info-label">Phone</span>
                        <span class="cn-info-val">{{ $patient->phone ?? '—' }}</span>
                    </div>
                    <div class="cn-info-row">
                        <span class="cn-info-label">Address</span>
                        <span class="cn-info-val">{{ $patient->address ?? '—' }}</span>
                    </div>
                    <div class="cn-info-row">
                        <span class="cn-info-label">Registered</span>
                        <span class="cn-info-val">{{ $patient->created_at->format('d M Y') }}</span>
                    </div>
                </div>

                @hasrole('admin|receptionist')
                <div class="cn-profile-actions">
                    <a href="{{ route('patients.edit', $patient) }}" class="cn-btn cn-btn-primary">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Patient
                    </a>
                    @hasrole('admin')
                    <form method="POST" action="{{ route('patients.destroy', $patient) }}" onsubmit="return confirm('Delete this patient? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="cn-btn cn-btn-danger" style="width:100%;">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete Patient
                        </button>
                    </form>
                    @endhasrole
                </div>
                @endhasrole
            </div>
        </div>

        {{-- Right: History tabs --}}
        <div>

            {{-- Appointments --}}
            <div class="cn-section-title">
                Appointments
                <span style="font-size:0.75rem; color:var(--cn-muted); font-family:'DM Sans',sans-serif; font-weight:400; margin-left:8px;">{{ $patient->appointments->count() }} total</span>
            </div>
            <div class="cn-table-card">
                <table class="cn-table">
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($patient->appointments->sortByDesc('scheduled_at') as $appt)
                            <tr>
                                <td>{{ $appt->doctor->full_name ?? '—' }}</td>
                                <td>{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('d M Y, H:i') }}</td>
                                <td><span class="cn-badge {{ $appt->status }}">{{ ucfirst($appt->status) }}</span></td>
                                <td style="color:var(--cn-muted);">{{ $appt->notes ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="cn-empty">No appointments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Medical Records --}}
            <div class="cn-section-title" style="margin-top:1.5rem;">
                Medical Records
                <span style="font-size:0.75rem; color:var(--cn-muted); font-family:'DM Sans',sans-serif; font-weight:400; margin-left:8px;">{{ $patient->medicalRecords->count() }} total</span>
            </div>

            @forelse($patient->medicalRecords->sortByDesc('visit_date') as $record)
                <div class="cn-record-card">
                    <div class="cn-record-top">
                        <div class="cn-record-diagnosis">{{ $record->diagnosis }}</div>
                        <div class="cn-record-date">{{ \Carbon\Carbon::parse($record->visit_date)->format('d M Y') }}</div>
                    </div>
                    <div class="cn-record-doctor">Dr. {{ $record->doctor->full_name ?? '—' }}</div>
                    @if($record->notes)
                        <div class="cn-record-notes">{{ $record->notes }}</div>
                    @endif
                    @if($record->prescriptions->count())
                        <div class="cn-presc-list">
                            @foreach($record->prescriptions as $presc)
                                <span class="cn-presc-pill">💊 {{ $presc->medicine->name ?? '?' }} — {{ $presc->dosage }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="cn-table-card"><div class="cn-empty">No medical records yet.</div></div>
            @endforelse

            {{-- Invoices --}}
            <div class="cn-section-title" style="margin-top:1.5rem;">
                Invoices
                <span style="font-size:0.75rem; color:var(--cn-muted); font-family:'DM Sans',sans-serif; font-weight:400; margin-left:8px;">{{ $patient->invoices->count() }} total</span>
            </div>
            <div class="cn-table-card">
                <table class="cn-table">
                    <thead>
                        <tr>
                            <th>Invoice Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($patient->invoices->sortByDesc('issued_at') as $inv)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($inv->issued_at)->format('d M Y') }}</td>
                                <td style="font-family:'Syne',sans-serif; font-weight:600; color:var(--cn-teal);">{{ number_format($inv->amount, 2) }} DT</td>
                                <td><span class="cn-badge {{ $inv->status }}">{{ ucfirst($inv->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="cn-empty">No invoices yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</x-app-layout>