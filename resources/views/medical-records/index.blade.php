<x-app-layout>
<x-slot name="title">Medical Records</x-slot>
<style>
.cn-page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;gap:1rem;flex-wrap:wrap}
.cn-page-title{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:700;color:#fff}
.cn-page-sub{font-size:.82rem;color:var(--cn-muted);margin-top:2px}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff;box-shadow:0 6px 20px rgba(0,210,200,.25)}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:rgba(0,210,200,.07);border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.12);color:var(--cn-text)}
.cn-btn-danger{background:rgba(255,94,122,.1);border:1px solid rgba(255,94,122,.25);color:var(--cn-error)}
.cn-btn-sm{padding:6px 12px;font-size:.78rem}
.cn-filters{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:14px;padding:1rem 1.25rem;margin-bottom:1.25rem;display:flex;gap:.75rem;flex-wrap:wrap;align-items:center}
.cn-search-wrap{position:relative;flex:1;min-width:200px}
.cn-search-icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--cn-muted);pointer-events:none}
.cn-search{width:100%;background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:9px 12px 9px 36px;font-family:'DM Sans',sans-serif;font-size:.875rem;color:var(--cn-text);outline:none}
.cn-search:focus{border-color:var(--cn-teal)}
.cn-table-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:16px;overflow:hidden}
.cn-table{width:100%;border-collapse:collapse}
.cn-table th{padding:.85rem 1.25rem;font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);text-align:left;border-bottom:1px solid var(--cn-border);font-weight:500}
.cn-table td{padding:1rem 1.25rem;font-size:.875rem;color:var(--cn-text);border-bottom:1px solid rgba(0,210,200,.05);vertical-align:middle}
.cn-table tr:last-child td{border-bottom:none}
.cn-table tbody tr:hover td{background:rgba(0,210,200,.03)}
.cn-actions{display:flex;gap:6px}
.cn-flash{padding:12px 16px;border-radius:12px;font-size:.875rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:8px}
.cn-flash.success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);color:#10b981}
.cn-empty{padding:3rem;text-align:center;color:var(--cn-muted)}
.loading{opacity:.4;pointer-events:none}
</style>

@if(session('success'))
<div class="cn-flash success">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    {{ session('success') }}
</div>
@endif

<div class="cn-page-header">
    <div>
        <div class="cn-page-title">Medical Records</div>
        <div class="cn-page-sub" id="rec-count">{{ $records->total() }} record{{ $records->total() !== 1 ? 's' : '' }}</div>
    </div>
    @hasrole('admin|doctor')
    <a href="{{ route('medical-records.create') }}" class="cn-btn cn-btn-primary">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        New Record
    </a>
    @endhasrole
</div>

<form class="cn-filters" id="rec-filter-form">
    <div class="cn-search-wrap">
        <svg class="cn-search-icon" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
        <input class="cn-search" id="rec-search" type="text" placeholder="Search diagnosis or patient..." autocomplete="off">
    </div>
</form>

<div class="cn-table-card" id="rec-wrap">
    <table class="cn-table">
        <thead><tr><th>Patient</th><th>Doctor</th><th>Diagnosis</th><th>Visit Date</th><th>Prescriptions</th><th>Actions</th></tr></thead>
        <tbody id="rec-tbody">
            @include('medical-records._table', ['records' => $records])
        </tbody>
    </table>
    <div id="rec-pagination">
        @if($records->hasPages())
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-top:1px solid var(--cn-border);font-size:.82rem;color:var(--cn-muted)">
            <span>Showing {{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }}</span>
            {{ $records->links('pagination::simple-bootstrap-4') }}
        </div>
        @endif
    </div>
</div>

<script>
(function(){
    const base='{{ route("medical-records.index") }}';
    const tbody=document.getElementById('rec-tbody');
    const wrap=document.getElementById('rec-wrap');
    const counter=document.getElementById('rec-count');
    let timer;
    function go(){
        const p=new URLSearchParams();
        const s=document.getElementById('rec-search').value.trim();
        if(s) p.set('search',s);
        p.set('ajax','1');
        wrap.classList.add('loading');
        fetch(base+'?'+p.toString(),{headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(r=>r.json())
        .then(d=>{
            tbody.innerHTML=d.html;
            if(counter) counter.textContent=d.total+' record'+(d.total!==1?'s':'');
        })
        .finally(()=>wrap.classList.remove('loading'));
    }
    document.getElementById('rec-search').addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(go,250)});
    document.getElementById('rec-filter-form').addEventListener('submit',e=>e.preventDefault());
})();
</script>
</x-app-layout>