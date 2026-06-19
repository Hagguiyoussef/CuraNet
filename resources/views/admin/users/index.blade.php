<x-app-layout>
<x-slot name="title">Users & Roles</x-slot>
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
.cn-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:.78rem;font-weight:700;color:#fff;flex-shrink:0}
.cn-role-badge{display:inline-flex;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:500}
.cn-role-badge.admin{background:rgba(255,94,122,.15);color:var(--cn-error)}
.cn-role-badge.doctor{background:rgba(26,143,255,.15);color:var(--cn-blue)}
.cn-role-badge.receptionist{background:rgba(0,210,200,.15);color:var(--cn-teal)}
.cn-role-badge.pharmacist{background:rgba(245,158,11,.15);color:#f59e0b}
.cn-flash{padding:12px 16px;border-radius:12px;font-size:.875rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:8px}
.cn-flash.success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);color:#10b981}
.cn-flash.error{background:rgba(255,94,122,.1);border:1px solid rgba(255,94,122,.25);color:var(--cn-error)}
.cn-empty{padding:3rem;text-align:center;color:var(--cn-muted)}
.loading{opacity:.4;pointer-events:none}
.cn-status-dot{width:8px;height:8px;border-radius:50%;display:inline-block;margin-right:6px}
.cn-status-dot.active{background:#10b981;box-shadow:0 0 6px #10b981}
.cn-status-dot.inactive{background:var(--cn-muted)}
</style>

@if(session('success'))
<div class="cn-flash success"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="cn-flash error">{{ session('error') }}</div>
@endif

<div class="cn-page-header">
    <div>
        <div class="cn-page-title">Users & Roles</div>
        <div class="cn-page-sub" id="user-count">{{ $users->total() }} user{{ $users->total() !== 1 ? 's' : '' }}</div>
    </div>
    <a href="{{ route('admin.users.create') }}" class="cn-btn cn-btn-primary">
        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Add User
    </a>
</div>

<form class="cn-filters" id="user-filter-form">
    <div class="cn-search-wrap">
        <svg class="cn-search-icon" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
        <input class="cn-search" id="user-search" type="text" placeholder="Search by name or email..." autocomplete="off">
    </div>
    <select class="cn-select" id="user-role">
        <option value="">All roles</option>
        @foreach($roles as $role)
        <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
        @endforeach
    </select>
</form>

<div class="cn-table-card" id="user-wrap">
    <table class="cn-table">
        <thead><tr><th>User</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody id="user-tbody">
            @include('admin.users._table', ['users' => $users])
        </tbody>
    </table>
    <div id="user-pagination">
        @if($users->hasPages())
        <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-top:1px solid var(--cn-border);font-size:.82rem;color:var(--cn-muted)">
            <span>Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}</span>
            {{ $users->links('pagination::simple-bootstrap-4') }}
        </div>
        @endif
    </div>
</div>

<script>
(function(){
    const base='{{ route("admin.users.index") }}';
    const tbody=document.getElementById('user-tbody');
    const wrap=document.getElementById('user-wrap');
    const counter=document.getElementById('user-count');
    let timer;
    function go(){
        const p=new URLSearchParams();
        const s=document.getElementById('user-search').value.trim();
        const r=document.getElementById('user-role').value;
        if(s) p.set('search',s);
        if(r) p.set('role',r);
        p.set('ajax','1');
        wrap.classList.add('loading');
        fetch(base+'?'+p.toString(),{headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(r=>r.json())
        .then(d=>{
            tbody.innerHTML=d.html;
            if(counter) counter.textContent=d.total+' user'+(d.total!==1?'s':'');
        })
        .finally(()=>wrap.classList.remove('loading'));
    }
    document.getElementById('user-search').addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(go,250)});
    document.getElementById('user-role').addEventListener('change',go);
    document.getElementById('user-filter-form').addEventListener('submit',e=>e.preventDefault());
})();
</script>
</x-app-layout>