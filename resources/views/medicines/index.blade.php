<x-app-layout>
<x-slot name="title">Medicines</x-slot>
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
.cn-select{background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:9px 14px;font-family:'DM Sans',sans-serif;font-size:.875rem;color:var(--cn-text);outline:none}
.cn-table-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:16px;overflow:hidden}
.cn-table{width:100%;border-collapse:collapse}
.cn-table th{padding:.85rem 1.25rem;font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:var(--cn-muted);text-align:left;border-bottom:1px solid var(--cn-border);font-weight:500}
.cn-table td{padding:1rem 1.25rem;font-size:.875rem;color:var(--cn-text);border-bottom:1px solid rgba(0,210,200,.05);vertical-align:middle}
.cn-table tr:last-child td{border-bottom:none}
.cn-table tbody tr:hover td{background:rgba(0,210,200,.03)}
.cn-flash{padding:12px 16px;border-radius:12px;font-size:.875rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:8px}
.cn-flash.success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);color:#10b981}
.cn-empty{padding:3rem;text-align:center;color:var(--cn-muted)}
.loading{opacity:.4;pointer-events:none}
.cn-stock-ok{color:#10b981;font-weight:600}
.cn-stock-low{color:#f59e0b;font-weight:600}
.cn-stock-out{color:var(--cn-error);font-weight:600}
.cn-badge{display:inline-flex;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:500}
.cn-badge.ok{background:rgba(16,185,129,.15);color:#10b981}
.cn-badge.low{background:rgba(245,158,11,.15);color:#f59e0b}
.cn-badge.out{background:rgba(255,94,122,.15);color:var(--cn-error)}
/* Restock modal */
.cn-modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:200;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(4px)}
.cn-modal{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:18px;padding:2rem;width:100%;max-width:360px;box-shadow:0 24px 60px rgba(0,0,0,.5)}
.cn-modal-title{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:#fff;margin-bottom:1.25rem}
.cn-modal-field{margin-bottom:1rem}
.cn-modal-label{font-size:.75rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:#7a9ab8;margin-bottom:7px;display:block}
.cn-modal-input{width:100%;background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:11px 14px;font-family:'DM Sans',sans-serif;font-size:.9rem;color:var(--cn-text);outline:none}
.cn-modal-input:focus{border-color:var(--cn-teal)}
.cn-modal-footer{display:flex;justify-content:flex-end;gap:8px;margin-top:1.25rem}
</style>

@if(session('success'))
<div class="cn-flash success">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    {{ session('success') }}
</div>
@endif

<div class="cn-page-header">
    <div>
        <div class="cn-page-title">Medicines</div>
        <div class="cn-page-sub" id="med-count">{{ $medicines->total() }} medicine{{ $medicines->total() !== 1 ? 's' : '' }}</div>
    </div>
    @hasrole('admin|pharmacist')
    <a href="{{ route('medicines.create') }}" class="cn-btn cn-btn-primary">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Add Medicine
    </a>
    @endhasrole
</div>

<form class="cn-filters" id="med-filter-form">
    <div class="cn-search-wrap">
        <svg class="cn-search-icon" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
        <input class="cn-search" id="med-search" type="text" placeholder="Search by name or category..." autocomplete="off">
    </div>
    <select class="cn-select" id="med-stock">
        <option value="">All stock</option>
        <option value="ok">In stock</option>
        <option value="low">Low stock</option>
        <option value="out">Out of stock</option>
    </select>
</form>

<div class="cn-table-card" id="med-wrap">
    <table class="cn-table">
        <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Min Stock</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody id="med-tbody">
            @include('medicines._table', ['medicines' => $medicines])
        </tbody>
    </table>
    <div id="med-pagination">
        @if($medicines->hasPages())
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-top:1px solid var(--cn-border);font-size:.82rem;color:var(--cn-muted)">
            <span>Showing {{ $medicines->firstItem() }}–{{ $medicines->lastItem() }} of {{ $medicines->total() }}</span>
            {{ $medicines->links('pagination::simple-bootstrap-4') }}
        </div>
        @endif
    </div>
</div>

{{-- Restock Modal --}}
<div id="restock-modal" class="cn-modal-bg" style="display:none">
    <div class="cn-modal">
        <div class="cn-modal-title">Restock Medicine</div>
        <div class="cn-modal-field">
            <label class="cn-modal-label">Medicine</label>
            <div id="restock-name" style="color:var(--cn-text);font-weight:500;font-size:.9rem"></div>
        </div>
        <div class="cn-modal-field">
            <label class="cn-modal-label">Quantity to add</label>
            <input type="number" id="restock-qty" class="cn-modal-input" min="1" value="10" placeholder="Enter quantity">
        </div>
        <div class="cn-modal-footer">
            <button onclick="closeRestock()" class="cn-btn cn-btn-ghost cn-btn-sm">Cancel</button>
            <button onclick="submitRestock()" class="cn-btn cn-btn-primary cn-btn-sm">Restock</button>
        </div>
    </div>
</div>

<script>
(function(){
    const base='{{ route("medicines.index") }}';
    const tbody=document.getElementById('med-tbody');
    const wrap=document.getElementById('med-wrap');
    const counter=document.getElementById('med-count');
    let timer;
    function go(){
        const p=new URLSearchParams();
        const s=document.getElementById('med-search').value.trim();
        const st=document.getElementById('med-stock').value;
        if(s) p.set('search',s);
        if(st) p.set('stock',st);
        p.set('ajax','1');
        wrap.classList.add('loading');
        fetch(base+'?'+p.toString(),{headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(r=>r.json())
        .then(d=>{
            tbody.innerHTML=d.html;
            if(counter) counter.textContent=d.total+' medicine'+(d.total!==1?'s':'');
        })
        .finally(()=>wrap.classList.remove('loading'));
    }
    document.getElementById('med-search').addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(go,250)});
    document.getElementById('med-stock').addEventListener('change',go);
    document.getElementById('med-filter-form').addEventListener('submit',e=>e.preventDefault());
})();

let restockId = null;
function openRestock(id, name) {
    restockId = id;
    document.getElementById('restock-name').textContent = name;
    document.getElementById('restock-qty').value = 10;
    document.getElementById('restock-modal').style.display = 'flex';
}
function closeRestock() {
    document.getElementById('restock-modal').style.display = 'none';
}
function submitRestock() {
    const qty = parseInt(document.getElementById('restock-qty').value);
    if (!qty || qty < 1) return;
    fetch(`/medicines/${restockId}/restock`, {
        method: 'PATCH',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body: JSON.stringify({quantity: qty})
    }).then(r=>r.json()).then(d=>{
        if(d.success) {
            closeRestock();
            const qtyEl = document.getElementById('stock-' + restockId);
            if(qtyEl) qtyEl.textContent = d.quantity;
            location.reload();
        }
    });
}
</script>
</x-app-layout>