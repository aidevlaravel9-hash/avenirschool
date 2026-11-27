{{-- Admin list footer: "Show N entries" + "Showing x to y of z entries" + page links.
     Usage: @include('admin.partials.pagination', ['items' => $paginator]) --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3 list-footer">
    <div class="d-flex flex-wrap align-items-center gap-3 small text-secondary">
        <form method="GET" class="d-flex align-items-center gap-2 mb-0">
            @foreach (request()->except(['per_page', 'page']) as $key => $value)
                @if (is_scalar($value))
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach
            <label for="perPage" class="mb-0">Show</label>
            <select id="perPage" name="per_page" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                @foreach (\App\Support\ListPerPage::OPTIONS as $option)
                    <option value="{{ $option }}" {{ $items->perPage() === $option ? 'selected' : '' }}>{{ $option }}</option>
                @endforeach
            </select>
            <span>entries</span>
            <noscript><button class="btn btn-sm btn-outline-secondary">Go</button></noscript>
        </form>
        <span>
            @if ($items->total())
                Showing {{ $items->firstItem() }} to {{ $items->lastItem() }} of {{ $items->total() }} {{ \Illuminate\Support\Str::plural('entry', $items->total()) }}
            @else
                No entries
            @endif
        </span>
    </div>
    @if ($items->hasPages())
        <div>{{ $items->onEachSide(1)->links('pagination::bootstrap-4') }}</div>
    @endif
</div>
