<x-app-layout>
<x-slot name="title">Doctors</x-slot>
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
.cn-doctors-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem}
.cn-doctor-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:16px;overflow:hidden;transition:border-color .2s,transform .2s}
.cn-doctor-card:hover{border-color:rgba(0,210,200,.3);transform:translateY(-2px)}
.cn-doctor-top{padding:1.5rem 1.5rem 1rem;display:flex;align-items:flex-start;gap:12px}
.cn-doctor-avatar{width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:#fff;flex-shrink:0}
.cn-doctor-name{font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;color:#fff}
.cn-doctor-spec{font-size:.78rem;color:var(--cn-teal);margin-top:3px}
.cn-doctor-phone{font-size:.78rem;color:var(--cn-muted);margin-top:2px}
.cn-doctor-bio{padding:0 1.5rem .75rem;font-size:.8rem;color:var(--cn-muted);line-height:1.6;border-bottom:1px solid var(--cn-border)}
.cn-doctor-footer{padding:.75rem 1.5rem;display:flex;justify-content:flex-end;gap:6px}
.cn-flash{padding:12px 16px;border-radius:12px;font-size:.875rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:8px}
.cn-flash.success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);color:#10b981}
.cn-empty{padding:3rem;text-align:center;color:var(--cn-muted)}
@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}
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
        <div class="cn-page-title">Doctors</div>
        <div class="cn-page-sub" id="doc-count">{{ $doctors->total() }} doctor{{ $doctors->total() !== 1 ? 's' : '' }}</div>
    </div>
    @hasrole('admin')
    <a href="{{ route('doctors.create') }}" class="cn-btn cn-btn-primary">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Add Doctor
    </a>
    @endhasrole
</div>

<form class="cn-filters" id="doc-filter-form">
    <div class="cn-search-wrap">
        <svg class="cn-search-icon" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
        <input class="cn-search" id="doc-search" type="text" placeholder="Search by name or specialty..." value="{{ request('search') }}" autocomplete="off">
    </div>
    <select class="cn-select" id="doc-specialty">
        <option value="">All specialties</option>
        @foreach($specialties as $s)
            <option value="{{ $s->id }}" {{ request('specialty') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
        @endforeach
    </select>
</form>

<div id="doctors-grid" class="cn-doctors-grid">
    @include('doctors._cards', ['doctors' => $doctors])
</div>

<script>
(function(){
    const base = '{{ route("doctors.index") }}';
    const grid = document.getElementById('doctors-grid');
    const counter = document.getElementById('doc-count');
    let timer;
    function go(){
        const p = new URLSearchParams();
        const s = document.getElementById('doc-search').value.trim();
        const sp = document.getElementById('doc-specialty').value;
        if(s) p.set('search',s);
        if(sp) p.set('specialty',sp);
        p.set('ajax','1');
        grid.classList.add('loading');
        fetch(base+'?'+p.toString(),{headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(r=>r.json())
        .then(d=>{
            grid.innerHTML=d.html;
            if(counter) counter.textContent=d.total+' doctor'+(d.total!==1?'s':'');
        })
        .finally(()=>grid.classList.remove('loading'));
    }
    document.getElementById('doc-search').addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(go,250)});
    document.getElementById('doc-specialty').addEventListener('change',go);
    document.getElementById('doc-filter-form').addEventListener('submit',e=>e.preventDefault());
})();
</script>
</x-app-layout>