<x-app-layout>
<x-slot name="title">{{ isset($medicine) ? 'Edit Medicine' : 'Add Medicine' }}</x-slot>
<style>
.cn-form-card{background:var(--cn-surface2);border:1px solid var(--cn-border);border-radius:18px;max-width:580px;overflow:hidden}
.cn-form-header{padding:1.5rem 2rem;border-bottom:1px solid var(--cn-border);display:flex;align-items:center;gap:12px}
.cn-form-icon{width:40px;height:40px;border-radius:10px;background:rgba(0,210,200,.1);display:flex;align-items:center;justify-content:center;color:var(--cn-teal)}
.cn-form-title{font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;color:#fff}
.cn-form-sub{font-size:.78rem;color:var(--cn-muted);margin-top:2px}
.cn-body{padding:2rem}
.cn-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem}
@media(max-width:600px){.cn-grid{grid-template-columns:1fr}}
.cn-full{grid-column:1/-1}
.cn-field{display:flex;flex-direction:column;gap:7px}
.cn-label{font-size:.75rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:#7a9ab8}
.cn-req{color:var(--cn-error)}
.cn-input{background:rgba(5,15,28,.8);border:1px solid var(--cn-border);border-radius:10px;padding:11px 14px;font-family:'DM Sans',sans-serif;font-size:.9rem;color:var(--cn-text);outline:none;transition:border-color .2s;width:100%}
.cn-input:focus{border-color:var(--cn-teal);box-shadow:0 0 0 3px rgba(0,210,200,.1)}
.cn-input.err{border-color:var(--cn-error)}
.cn-err{font-size:.75rem;color:var(--cn-error)}
.cn-footer{padding:1.25rem 2rem;border-top:1px solid var(--cn-border);display:flex;justify-content:flex-end;gap:10px}
.cn-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;border-radius:10px;font-family:'Syne',sans-serif;font-size:.875rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .18s;border:none}
.cn-btn-primary{background:linear-gradient(135deg,var(--cn-teal),var(--cn-blue));color:#fff;box-shadow:0 6px 20px rgba(0,210,200,.25)}
.cn-btn-primary:hover{transform:translateY(-1px)}
.cn-btn-ghost{background:transparent;border:1px solid var(--cn-border);color:var(--cn-muted)}
.cn-btn-ghost:hover{background:rgba(0,210,200,.07);color:var(--cn-text)}
</style>

@if($errors->any())
<div style="background:rgba(255,94,122,.08);border:1px solid rgba(255,94,122,.25);border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;color:var(--cn-error);font-size:.85rem">
    <strong>Please fix:</strong>
    <ul style="margin-top:.5rem;padding-left:1.25rem">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div class="cn-form-card">
    <div class="cn-form-header">
        <div class="cn-form-icon">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
        </div>
        <div>
            <div class="cn-form-title">{{ isset($medicine) ? 'Edit Medicine' : 'Add New Medicine' }}</div>
            <div class="cn-form-sub">{{ isset($medicine) ? 'Update medicine details' : 'Add a new medicine to pharmacy stock' }}</div>
        </div>
    </div>

    <form method="POST" action="{{ isset($medicine) ? route('medicines.update', $medicine) : route('medicines.store') }}">
        @csrf
        @if(isset($medicine)) @method('PATCH') @endif
        <div class="cn-body">
            <div class="cn-grid">
                <div class="cn-field cn-full">
                    <label class="cn-label">Name <span class="cn-req">*</span></label>
                    <input type="text" name="name" class="cn-input {{ $errors->has('name')?'err':'' }}"
                        value="{{ old('name', $medicine->name ?? '') }}" placeholder="e.g. Paracetamol 500mg" required>
                    @error('name')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field cn-full">
                    <label class="cn-label">Category</label>
                    <input type="text" name="category" class="cn-input"
                        value="{{ old('category', $medicine->category ?? '') }}" placeholder="e.g. Analgesic, Antibiotic...">
                </div>

                <div class="cn-field">
                    <label class="cn-label">Current Stock <span class="cn-req">*</span></label>
                    <input type="number" name="quantity" class="cn-input {{ $errors->has('quantity')?'err':'' }}"
                        value="{{ old('quantity', $medicine->quantity ?? 0) }}" min="0" required>
                    @error('quantity')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Min Stock Alert <span class="cn-req">*</span></label>
                    <input type="number" name="min_stock" class="cn-input {{ $errors->has('min_stock')?'err':'' }}"
                        value="{{ old('min_stock', $medicine->min_stock ?? 10) }}" min="0" required>
                    @error('min_stock')<span class="cn-err">{{ $message }}</span>@enderror
                </div>

                <div class="cn-field">
                    <label class="cn-label">Price (DT) <span class="cn-req">*</span></label>
                    <input type="number" name="price" class="cn-input {{ $errors->has('price')?'err':'' }}"
                        value="{{ old('price', $medicine->price ?? '') }}" min="0" step="0.01" placeholder="0.00" required>
                    @error('price')<span class="cn-err">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
        <div class="cn-footer">
            <a href="{{ route('medicines.index') }}" class="cn-btn cn-btn-ghost">Cancel</a>
            <button type="submit" class="cn-btn cn-btn-primary">
                {{ isset($medicine) ? 'Save Changes' : 'Add Medicine' }}
            </button>
        </div>
    </form>
</div>
</x-app-layout>