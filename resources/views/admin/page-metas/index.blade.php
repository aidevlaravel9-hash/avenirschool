@extends('layouts.admin')
@section('title', 'Page')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Page</h4>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>#</th><th>Page name</th><th>Meta title</th><th>Last updated</th><th class="text-end">Action</th></tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="fw-medium">{{ $item->page_name }}
                            @if ($item->hasContent())
                                <span class="badge {{ filled($item->description) ? 'text-bg-success' : 'text-bg-warning' }} ms-1">{{ filled($item->description) ? 'Content added' : 'Content empty' }}</span>
                            @endif
                        </div>
                        @if (Route::has($item->page_key))
                            <a href="{{ route($item->page_key) }}" target="_blank" rel="noopener" class="small text-secondary text-decoration-none">{{ parse_url(route($item->page_key), PHP_URL_PATH) ?: '/' }} <i class="bi bi-box-arrow-up-right"></i></a>
                        @endif
                    </td>
                    <td style="min-width:220px">{!! $item->meta_title ? e($item->meta_title) : '<span class="text-secondary">Default</span>' !!}</td>
                    <!--<td>-->
                    <!--    @if ($item->head_code)<span class="badge text-bg-light border">Head</span>@endif-->
                    <!--    @if ($item->body_code)<span class="badge text-bg-light border">Body</span>@endif-->
                    <!--    @if (! $item->head_code && ! $item->body_code)<span class="text-secondary">—</span>@endif-->
                    <!--</td>-->
                    <td class="small text-nowrap">{{ $item->updated_at?->format('d M Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.page-metas.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i> Edit</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-5">No pages found. Run <code>database/sql/v3_update.sql</code> to add the page list.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@include('admin.partials.pagination', ['items' => $items])
@endsection
