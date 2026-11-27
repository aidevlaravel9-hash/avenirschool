
@extends('layouts.admin')

@section('title', 'Page SEO Setting')

@section('content')

<style>
    /* SEO Pagination - Right Side Only */
    .seo-pagination-style .pagination {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 6px;
        margin: 0;
        padding: 0;
    }

    .seo-pagination-style .page-item {
        margin: 0;
    }

    .seo-pagination-style .page-item .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 6px 12px;
        background: #fff;
        border: 1px solid #eadfe7;
        border-radius: 8px !important;
        color: #6B2E55;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: none;
        transition: all .2s ease;
    }

    .seo-pagination-style .page-item .page-link:hover {
        background: #f5eaf1;
        border-color: #9E477F;
        color: #5C083F;
    }

    .seo-pagination-style .page-item.active .page-link,
    .seo-pagination-style .page-item.active .page-link:hover {
        background: #6B2E55 !important;
        border-color: #6B2E55 !important;
        color: #fff !important;
        box-shadow: inset 0 -3px 0 #E2C57D;
    }

    .seo-pagination-style .page-item.disabled .page-link {
        background: #faf8fa;
        border-color: #eee8ec;
        color: #b8aeb6;
        cursor: not-allowed;
    }

    .seo-pagination-style .page-link:focus-visible {
        outline: 2px solid #CCA352;
        outline-offset: 2px;
    }

    @media (max-width: 767px) {
        .seo-pagination-style .pagination {
            justify-content: center;
        }

        .seo-pagination-style .page-item .page-link {
            min-width: 33px;
            height: 33px;
            padding: 5px 9px;
            font-size: 12px;
        }
    }
</style>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Page SEO Setting</h4>
</div>

<!-- SEO Records Table -->
<div class="card">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Page Name</th>
                    <th>Meta Title</th>
                    <th>Custom Code</th>
                    <th>Last Updated</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($items as $item)

                    <tr>

                        <td>
                            {{ $items->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="fw-medium">
                                {{ ucfirst($item->pagename) }}
                            </div>
                        </td>

                        <td style="min-width: 220px; max-width: 350px;">

                            @if(filled($item->metaTitle))

                                {{ $item->metaTitle }}

                            @else

                                <span class="text-secondary">
                                    Default
                                </span>

                            @endif

                        </td>

                        <td class="text-nowrap">

                            @if(filled($item->head))
                                <span class="badge text-bg-light border">
                                    Head
                                </span>
                            @endif

                            @if(filled($item->body))
                                <span class="badge text-bg-light border">
                                    Body
                                </span>
                            @endif

                            @if(blank($item->head) && blank($item->body))
                                <span class="text-secondary">—</span>
                            @endif

                        </td>

                        <td class="small text-nowrap">

                            {{ $item->updated_at
                                ? \Carbon\Carbon::parse($item->updated_at)->format('d M Y')
                                : '—' }}

                        </td>

                        <td class="text-end">

                            <a
                                href="{{ route('admin.page-seo-setting.edit', $item->id) }}"
                                class="btn btn-sm btn-outline-primary"
                                title="Edit"
                            >
                                <i class="bi bi-pencil"></i>
                                Edit
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="6"
                            class="text-center text-secondary py-5"
                        >
                            No pages found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Existing Pagination: Left Unchanged, Right Styled -->
<div class="seo-pagination-style">
    @include('admin.partials.pagination', ['items' => $items])
</div>

@endsection
