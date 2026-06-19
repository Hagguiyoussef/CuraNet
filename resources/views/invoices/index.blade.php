<x-app-layout>
<x-slot name="title">Invoices</x-slot>
<style>
.cn-page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;gap:1rem;flex-wrap:wrap}
.cn-page-title{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:700;color:#fff}
.cn-page-sub{font-size:.82rem;color:var(--cn-muted);margin-top:2px}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff;box-shadow:0 6px 20px rgba(0,210,200,.25)}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:rgba(0,210,200,.07);border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.12);color:var(--cn-text)}
.cn-btn-danger{background:rgba(255,94,122,.1);border:1px solid rgba(255,94,122,.25);color:var(--cn-error)}
.cn-btn-sm{padding:6px 12px;font-size:.78rem}
.cn-stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem}
@media(max-width:700px){.cn-stats-row{grid-template-columns:1fr}}
.cn-stat-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:14px;padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1rem}
.cn-stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.cn-stat-icon svg{width:22px;height:22px}
.cn-stat-icon.green{background:rgba(16,185,129,.12);color:#10b981}
.cn-stat-icon.amber{background:rgba(245,158,11,.12);color:#f59e0b}
.cn-stat-icon.teal{background:rgba(0,210,200,.12);color:var(--cn-teal)}
.cn-stat-val{font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:700;color:#fff;line-height:1}
.cn-stat-lbl{font-size:.75rem;color:var(--cn-muted);margin-top:3px}
.cn-filters{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:14px;padding:1rem 1.25rem;margin-bottom:1.25rem;display:flex;gap:.75rem;flex-wrap:wrap;align-items:center}
.cn-search-wrap{position:relative;flex:1;min-width:200px}
.cn-search-icon{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--cn-muted);pointer-events:none}
.cn-search{width:100%;background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:9px 12px 9px 36px;font-family:'DM Sans',sans-serif;font-size:.875rem;color:var(--cn-text);outline:none}
.cn-search:focus{border-color:var(--cn-teal)}
.cn-select{background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:9px 14px;font-family:'DM Sans',sans-serif;font-size:.875rem;color:var(--cn-text);outline:none}
.cn-table-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:16px;overflow:hidden}
.cn-table{width:100%;border-collapse:collapse}
.cn-table th{padding:.85rem 1.25rem;font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);text-align:left;border-bottom:1px solid var(--cn-border);font-weight:500}
.cn-table td{padding:1rem 1.25rem;font-size:.875rem;color:var(--cn-text);border-bottom:1px solid rgba(0,210,200,.05);vertical-align:middle}
.cn-table tr:last-child td{border-bottom:none}
.cn-table tbody tr:hover td{background:rgba(0,210,200,.03)}
.cn-badge{display:inline-flex;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:500}
.cn-badge.paid{background:rgba(16,185,129,.15);color:#10b981}
.cn-badge.unpaid{background:rgba(245,158,11,.15);color:#f59e0b}
.cn-badge.cancelled{background:rgba(255,94,122,.15);color:var(--cn-error)}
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
        <div class="cn-page-title">Invoices</div>
        <div class="cn-page-sub" id="inv-count">{{ $invoices->total() }} invoice{{ $invoices->total() !== 1 ? 's' : '' }}</div>
    </div>
    @hasrole('admin|receptionist')
    <a href="{{ route('invoices.create') }}" class="cn-btn cn-btn-primary">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        New Invoice
    </a>
    @endhasrole
</div>

{{-- Stats --}}
<div class="cn-stats-row">
    <div class="cn-stat-card">
        <div class="cn-stat-icon green">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <div class="cn-stat-val">{{ number_format($stats['total_paid'], 2) }} DT</div>
            <div class="cn-stat-lbl">Total Collected</div>
        </div>
    </div>
    <div class="cn-stat-card">
        <div class="cn-stat-icon amber">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <div class="cn-stat-val">{{ number_format($stats['total_unpaid'], 2) }} DT</div>
            <div class="cn-stat-lbl">Pending Payment</div>
        </div>
    </div>
    <div class="cn-stat-card">
        <div class="cn-stat-icon teal">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 2.5 2 2.5-2 3.5 2z"/></svg>
        </div>
        <div>
            <div class="cn-stat-val">{{ $stats['count_unpaid'] }}</div>
            <div class="cn-stat-lbl">Unpaid Invoices</div>
        </div>
    </div>
</div>

<form class="cn-filters" id="inv-filter-form">
    <div class="cn-search-wrap">
        <svg class="cn-search-icon" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
        <input class="cn-search" id="inv-search" type="text" placeholder="Search by patient name..." autocomplete="off">
    </div>
    <select class="cn-select" id="inv-status">
        <option value="">All statuses</option>
        <option value="paid">Paid</option>
        <option value="unpaid">Unpaid</option>
        <option value="cancelled">Cancelled</option>
    </select>
</form>

<div class="cn-table-card" id="inv-wrap">
    <table class="cn-table">
        <thead><tr><th>#</th><th>Patient</th><th>Doctor</th><th>Amount</th><th>Issued</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody id="inv-tbody">
            @include('invoices._table', ['invoices' => $invoices])
        </tbody>
    </table>
    <div id="inv-pagination">
        @if($invoices->hasPages())
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-top:1px solid var(--cn-border);font-size:.82rem;color:var(--cn-muted)">
            <span>Showing {{ $invoices->firstItem() }}–{{ $invoices->lastItem() }} of {{ $invoices->total() }}</span>
            {{ $invoices->links('pagination::simple-bootstrap-4') }}
        </div>
        @endif
    </div>
</div>

<script>
(function(){
    const base='{{ route("invoices.index") }}';
    const tbody=document.getElementById('inv-tbody');
    const wrap=document.getElementById('inv-wrap');
    const counter=document.getElementById('inv-count');
    let timer;
    function go(){
        const p=new URLSearchParams();
        const s=document.getElementById('inv-search').value.trim();
        const st=document.getElementById('inv-status').value;
        if(s) p.set('search',s);
        if(st) p.set('status',st);
        p.set('ajax','1');
        wrap.classList.add('loading');
        fetch(base+'?'+p.toString(),{headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(r=>r.json())
        .then(d=>{
            tbody.innerHTML=d.html;
            if(counter) counter.textContent=d.total+' invoice'+(d.total!==1?'s':'');
        })
        .finally(()=>wrap.classList.remove('loading'));
    }
    document.getElementById('inv-search').addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(go,250)});
    document.getElementById('inv-status').addEventListener('change',go);
    document.getElementById('inv-filter-form').addEventListener('submit',e=>e.preventDefault());
})();
</script>
</x-app-layout>