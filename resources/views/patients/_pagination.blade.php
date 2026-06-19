@if($patients->hasPages())
<div class="cn-pagination">
    <span>Showing {{ $patients->firstItem() }}–{{ $patients->lastItem() }} of {{ $patients->total() }}</span>
    <div style="display:flex;gap:4px;">{{ $patients->links('pagination::simple-bootstrap-4') }}</div>
</div>
@endif