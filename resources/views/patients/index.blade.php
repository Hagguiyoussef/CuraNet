<x-app-layout>
    <x-slot name="title">Patients</x-slot>

    <style>
        .cn-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .cn-page-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff;
        }

        .cn-page-sub {
            font-size: 0.82rem;
            color: var(--cn-muted);
            margin-top: 2px;
        }

        .cn-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 18px;
            border-radius: 10px;
            font-family: 'Syne', sans-serif;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s;
            border: none;
        }

        .cn-btn-primary {
            background: linear-gradient(135deg, var(--cn-teal), var(--cn-blue));
            color: #fff;
            box-shadow: 0 6px 20px rgba(0,210,200,0.25);
        }

        .cn-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 10px 28px rgba(0,210,200,0.35); }

        .cn-btn-ghost {
            background: rgba(0,210,200,0.07);
            border: 1px solid var(--cn-border);
            color: var(--cn-muted);
        }

        .cn-btn-ghost:hover { background: rgba(0,210,200,0.12); color: var(--cn-text); }

        .cn-btn-danger {
            background: rgba(255,94,122,0.1);
            border: 1px solid rgba(255,94,122,0.25);
            color: var(--cn-error);
        }

        .cn-btn-danger:hover { background: rgba(255,94,122,0.2); }

        .cn-btn-sm { padding: 6px 12px; font-size: 0.78rem; }

        /* Filters bar */
        .cn-filters {
            background: var(--cn-surface2);
            border: 1px solid var(--cn-border);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .cn-search-wrap {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .cn-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--cn-muted);
            pointer-events: none;
        }

        .cn-search {
            width: 100%;
            background: rgba(5,15,28,0.8);
            border: 1px solid var(--cn-border);
            border-radius: 10px;
            padding: 9px 12px 9px 36px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            color: var(--cn-text);
            outline: none;
            transition: border-color 0.2s;
        }

        .cn-search::placeholder { color: #3a5068; }
        .cn-search:focus { border-color: var(--cn-teal); }

        .cn-select {
            background: rgba(5,15,28,0.8);
            border: 1px solid var(--cn-border);
            border-radius: 10px;
            padding: 9px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.875rem;
            color: var(--cn-text);
            outline: none;
            cursor: pointer;
        }

        .cn-select:focus { border-color: var(--cn-teal); }

        /* Table */
        .cn-table-card {
            background: var(--cn-surface2);
            border: 1px solid var(--cn-border);
            border-radius: 16px;
            overflow: hidden;
        }

        .cn-table { width: 100%; border-collapse: collapse; }

        .cn-table th {
            padding: 0.85rem 1.25rem;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--cn-muted);
            text-align: left;
            border-bottom: 1px solid var(--cn-border);
            font-weight: 500;
            white-space: nowrap;
        }

        .cn-table td {
            padding: 1rem 1.25rem;
            font-size: 0.875rem;
            color: var(--cn-text);
            border-bottom: 1px solid rgba(0,210,200,0.05);
            vertical-align: middle;
        }

        .cn-table tr:last-child td { border-bottom: none; }
        .cn-table tbody tr:hover td { background: rgba(0,210,200,0.03); }

        /* Avatar */
        .cn-patient-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .cn-patient-avatar.male   { background: rgba(26,143,255,0.15); color: var(--cn-blue); }
        .cn-patient-avatar.female { background: rgba(0,210,200,0.15); color: var(--cn-teal); }

        .cn-patient-name { font-weight: 500; color: #fff; }
        .cn-patient-id   { font-size: 0.72rem; color: var(--cn-muted); margin-top: 1px; }

        /* Gender badge */
        .cn-gender {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 500;
        }

        .cn-gender.male   { background: rgba(26,143,255,0.12); color: var(--cn-blue); }
        .cn-gender.female { background: rgba(0,210,200,0.12); color: var(--cn-teal); }

        /* Blood type */
        .cn-blood {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            background: rgba(255,94,122,0.12);
            color: var(--cn-error);
            font-family: 'Syne', sans-serif;
        }

        /* Actions */
        .cn-actions { display: flex; gap: 6px; align-items: center; }

        /* Pagination */
        .cn-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--cn-border);
            font-size: 0.82rem;
            color: var(--cn-muted);
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .cn-pagination a, .cn-pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px; height: 32px;
            border-radius: 8px;
            font-size: 0.82rem;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
            color: var(--cn-muted);
        }

        .cn-pagination a:hover { background: rgba(0,210,200,0.1); color: var(--cn-teal); }
        .cn-pagination span[aria-current] { background: rgba(0,210,200,0.15); color: var(--cn-teal); font-weight: 600; }

        /* Flash message */
        .cn-flash {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cn-flash.success { background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25); color: #10b981; }
        .cn-flash.error   { background: rgba(255,94,122,0.1); border: 1px solid rgba(255,94,122,0.25); color: var(--cn-error); }

        .cn-empty {
            padding: 3rem;
            text-align: center;
            color: var(--cn-muted);
        }

        .cn-empty-icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
        .cn-empty-text { font-size: 0.875rem; }
    </style>

    {{-- Flash --}}
    @if(session('success'))
        <div class="cn-flash success">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Page header --}}
    <div class="cn-page-header">
        <div>
            <div class="cn-page-title">Patients</div>
            <div class="cn-page-sub">{{ $patients->total() }} patient{{ $patients->total() !== 1 ? 's' : '' }} registered</div>
        </div>
        @hasrole('admin|receptionist')
        <a href="{{ route('patients.create') }}" class="cn-btn cn-btn-primary">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Add Patient
        </a>
        @endhasrole
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('patients.index') }}" class="cn-filters" id="filter-form" onsubmit="return false;">
        <div class="cn-search-wrap">
            <svg class="cn-search-icon" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
            <input class="cn-search" type="text" id="search-input" name="search" placeholder="Search by name, phone..." value="{{ request('search') }}" autocomplete="off" onkeydown="if(event.key==='Enter'){event.preventDefault();}">
        </div>
        <select name="gender" id="gender-filter" class="cn-select">
            <option value="">All genders</option>
            <option value="male"   {{ request('gender') === 'male'   ? 'selected' : '' }}>Male</option>
            <option value="female" {{ request('gender') === 'female' ? 'selected' : '' }}>Female</option>
        </select>
        @if(request('search') || request('gender'))
            <a href="{{ route('patients.index') }}" class="cn-btn cn-btn-ghost" style="padding:9px 14px;">Clear</a>
        @endif
    </form>

    <style>
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .cn-table-wrap { transition: opacity 0.15s; }
        .cn-table-wrap.loading { opacity: 0.4; pointer-events: none; }
        #result-count { transition: all 0.2s; }
    </style>

    {{-- Table --}}
    <div class="cn-table-card" id="patients-table-card">
        <table class="cn-table">
            <thead>
                <tr>
                    <th>Patient</th><th>Gender</th><th>Date of Birth</th><th>Phone</th><th>Blood Type</th><th>Registered</th><th>Actions</th>
                </tr>
            </thead>
            <tbody id="patients-tbody">
                @include('patients._table', ['patients' => $patients])
            </tbody>
        </table>
        <div id="pagination-wrap">
            @include('patients._pagination', ['patients' => $patients])
        </div>
    </div>

<style>@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}} #patients-table-card.loading{opacity:.4;pointer-events:none}</style>
<script>
(function(){
    const base='{{ route("patients.index") }}';
    const tbody=document.getElementById('patients-tbody');
    const pgWrap=document.getElementById('pagination-wrap');
    const wrap=document.getElementById('patients-table-card');
    const counter=document.querySelector('.cn-page-sub');
    let timer;
    function go(){
        const p=new URLSearchParams();
        const s=document.getElementById('search-input').value.trim();
        const g=document.getElementById('gender-filter').value;
        if(s) p.set('search',s);
        if(g) p.set('gender',g);
        p.set('ajax','1');
        wrap.classList.add('loading');
        fetch(base+'?'+p.toString(),{headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(r=>r.json())
        .then(d=>{
            tbody.innerHTML=d.html;
            pgWrap.innerHTML=d.pagination;
            if(counter) counter.textContent=d.total+' patient'+(d.total!==1?'s':'')+' registered';
            const np=new URLSearchParams();
            if(s) np.set('search',s);
            if(g) np.set('gender',g);
            history.replaceState({},'',base+(np.toString()?'?'+np.toString():''));
        })
        .finally(()=>wrap.classList.remove('loading'));
    }
    document.getElementById('search-input').addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(go,250)});
    document.getElementById('gender-filter').addEventListener('change',go);
    document.getElementById('filter-form').addEventListener('submit',e=>e.preventDefault());
})();
</script>

</x-app-layout>