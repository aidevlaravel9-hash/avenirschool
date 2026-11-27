
@extends('layouts.admin')

@section('title', 'FAQs')

@section('content')

<style>
    :root {
        --avenir-primary: #6B2E55;
        --avenir-primary-dark: #5C083F;
        --avenir-primary-light: #9E477F;
        --avenir-gold: #E2C57D;
        --avenir-gold-dark: #CCA352;
        --avenir-gold-light: #FFE08C;
    }

    /* FAQ Category Tabs */
    .faq-tabs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 8px;
        background: #fff;
        border: 1px solid #eadfe7;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .faq-tabs .nav-item {
        margin: 0;
    }

    .faq-tabs .nav-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 18px;
        border: 1px solid #eadfe7;
        border-radius: 8px;
        background: #faf7f9;
        color: var(--avenir-primary);
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
        text-decoration: none;
        white-space: nowrap;
        transition: all .2s ease;
    }

    .faq-tabs .nav-link:hover {
        background: #f5eaf1;
        border-color: var(--avenir-primary-light);
        color: var(--avenir-primary-dark);
    }

    .faq-tabs .nav-link.active,
    .faq-tabs .nav-link.active:hover {
        background: var(--avenir-primary) !important;
        border-color: var(--avenir-primary) !important;
        color: #fff !important;
        box-shadow: inset 0 -3px 0 var(--avenir-gold);
    }

    .faq-tabs .nav-link i {
        font-size: 15px;
    }

    .faq-tabs .nav-link.active i {
        color: var(--avenir-gold-light);
    }

    /* FAQ Table */
    .faq-table-card {
        border: 1px solid #eadfe7;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }

    .faq-table-card .table {
        margin-bottom: 0;
    }

    .faq-table-card .table thead th {
        background: #faf7f9;
        color: var(--avenir-primary);
        font-size: 13px;
        font-weight: 700;
        border-bottom: 1px solid #eadfe7;
        vertical-align: middle;
    }

    .faq-table-card .table tbody td {
        vertical-align: middle;
        font-size: 13px;
    }

    /* Pagination Layout */
    .avenir-pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 18px;
        padding: 14px 0;
    }

    /* Left Side Pagination */
    .avenir-pagination-left {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 13px;
        color: #64748b;
    }

    .avenir-pagination-left .entries-select {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .avenir-pagination-left .form-select {
        width: auto;
        min-width: 68px;
        height: 34px;
        padding: 5px 30px 5px 10px;
        font-size: 13px;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        background-color: #fff;
        color: #212529;
        box-shadow: none;
    }

    .avenir-pagination-left .form-select:focus {
        border-color: #dee2e6;
        box-shadow: none;
    }

    .avenir-pagination-info {
        font-size: 13px;
        color: #64748b;
    }

    /* Right Side Pagination */
    .avenir-pagination .pagination {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 6px;
        margin: 0;
        padding: 0;
    }

    .avenir-pagination .page-item {
        margin: 0;
    }

    .avenir-pagination .page-item .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 6px 12px;
        background: #fff;
        border: 1px solid #eadfe7;
        border-radius: 8px !important;
        color: var(--avenir-primary);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: none;
        transition: all .2s ease;
    }

    .avenir-pagination .page-item .page-link:hover {
        background: #f5eaf1;
        border-color: var(--avenir-primary-light);
        color: var(--avenir-primary-dark);
    }

    .avenir-pagination .page-item.active .page-link,
    .avenir-pagination .page-item.active .page-link:hover {
        background: var(--avenir-primary) !important;
        border-color: var(--avenir-primary) !important;
        color: #fff !important;
        box-shadow: inset 0 -3px 0 var(--avenir-gold);
    }

    .avenir-pagination .page-item.disabled .page-link {
        background: #faf8fa;
        border-color: #eee8ec;
        color: #b8aeb6;
        cursor: not-allowed;
    }

    .avenir-pagination .page-link:focus-visible {
        outline: 2px solid var(--avenir-gold-dark);
        outline-offset: 2px;
    }

    /* Responsive Design */
    @media (max-width: 767px) {
        .faq-tabs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .faq-tabs .nav-item {
            min-width: 0;
        }

        .faq-tabs .nav-link {
            width: 100%;
            height: 100%;
            padding: 10px 8px;
            white-space: normal;
            text-align: center;
            font-size: 12px;
        }

        .avenir-pagination-wrapper {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .avenir-pagination-left {
            justify-content: center;
        }

        .avenir-pagination .pagination {
            justify-content: center;
        }

        .avenir-pagination .page-item .page-link {
            min-width: 33px;
            height: 33px;
            padding: 5px 9px;
        }
    }

    @media (max-width: 380px) {
        .faq-tabs {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

    <h4 class="mb-0">
        FAQs
    </h4>

    <a
        href="{{ route('admin.faqs.create', $category ? ['category' => $category] : []) }}"
        class="btn btn-primary"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Add FAQ
    </a>

</div>

<!-- FAQ Category Tabs -->
<ul class="nav faq-tabs">

    <!-- All -->
    <li class="nav-item">
        <a
            class="nav-link {{ ! $category ? 'active' : '' }}"
            href="{{ route('admin.faqs.index') }}"
            @if (! $category) aria-current="page" @endif
        >
            <i class="bi bi-grid"></i>
            All
        </a>
    </li>

    <!-- Dynamic Categories -->
    @foreach (\App\Models\Faq::CATEGORIES as $c)

        <li class="nav-item">
            <a
                class="nav-link {{ $category === $c ? 'active' : '' }}"
                href="{{ route('admin.faqs.index', ['category' => $c]) }}"
                @if ($category === $c) aria-current="page" @endif
            >
                <i class="bi bi-question-circle"></i>
                {{ $c }}
            </a>
        </li>

    @endforeach

</ul>

<!-- FAQ Records Table -->
<div class="card faq-table-card">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Category</th>
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($faqs as $faq)

                    <tr>

                        <!-- Number -->
                        <td>
                            {{ $faqs->firstItem() + $loop->index }}
                        </td>

                        <!-- Category -->
                        <td>
                            <span class="badge text-bg-light border">
                                {{ $faq->category }}
                            </span>
                        </td>

                        <!-- Question -->
                        <td
                            class="fw-medium"
                            style="min-width:220px"
                        >
                            {{ $faq->question }}
                        </td>

                        <!-- Answer -->
                        <td class="text-secondary">
                            {{ \Illuminate\Support\Str::limit($faq->answer, 90) }}
                        </td>

                        <!-- Sort Order -->
                        <td>
                            {{ $faq->sort_order }}
                        </td>

                        <!-- Status -->
                        <td>
                            @include(
                                'admin.partials.status-badge',
                                ['status' => $faq->status]
                            )
                        </td>

                        <!-- Actions -->
                        <td class="text-end text-nowrap">

                            <a
                                href="{{ route('admin.faqs.edit', $faq) }}"
                                class="btn btn-sm btn-outline-primary"
                                title="Edit"
                            >
                                <i class="bi bi-pencil"></i>
                            </a>

                            @include(
                                'admin.partials.delete-form',
                                [
                                    'action' => route(
                                        'admin.faqs.destroy',
                                        $faq
                                    )
                                ]
                            )

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="7"
                            class="text-center text-secondary py-5"
                        >
                            No FAQs yet. Add the questions parents ask most often.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<!-- Pagination -->
@php
    $perPageOptions = [10, 25, 50, 100];
    $currentPerPage = (int) $faqs->perPage();

    if (! in_array($currentPerPage, $perPageOptions)) {
        $perPageOptions[] = $currentPerPage;
        sort($perPageOptions);
    }
@endphp

<div class="avenir-pagination-wrapper">

    <!-- Left Side: Entries and Record Count -->
    <div class="avenir-pagination-left">

        <form
            method="GET"
            action="{{ route('admin.faqs.index') }}"
            class="entries-select"
        >

            @foreach (request()->except('per_page', 'page') as $key => $value)
                @if (is_scalar($value))
                    <input
                        type="hidden"
                        name="{{ $key }}"
                        value="{{ $value }}"
                    >
                @endif
            @endforeach

            <span>Show</span>

            <select
                name="per_page"
                class="form-select"
                aria-label="Entries per page"
                onchange="this.form.submit()"
            >
                @foreach ($perPageOptions as $option)
                    <option
                        value="{{ $option }}"
                        {{ $currentPerPage === $option ? 'selected' : '' }}
                    >
                        {{ $option }}
                    </option>
                @endforeach
            </select>

            <span>entries</span>

        </form>

        <div class="avenir-pagination-info">
            Showing
            {{ $faqs->firstItem() ?? 0 }}
            to
            {{ $faqs->lastItem() ?? 0 }}
            of
            {{ $faqs->total() }}
            entries
        </div>

    </div>

    <!-- Right Side: Styled Pagination -->
    @if ($faqs->hasPages())

        <nav
            class="avenir-pagination"
            aria-label="FAQ pagination"
        >

            <ul class="pagination">

                <!-- Previous -->
                @if ($faqs->onFirstPage())

                    <li class="page-item disabled">
                        <span
                            class="page-link"
                            aria-label="Previous page"
                            aria-disabled="true"
                        >
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    </li>

                @else

                    <li class="page-item">
                        <a
                            class="page-link"
                            href="{{ $faqs->previousPageUrl() }}"
                            aria-label="Previous page"
                        >
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>

                @endif

                <!-- Page Numbers -->
                @php
                    $currentPage = $faqs->currentPage();
                    $lastPage = $faqs->lastPage();

                    $startPage = max(1, $currentPage - 2);
                    $endPage = min($lastPage, $currentPage + 2);
                @endphp

                @if ($startPage > 1)

                    <li class="page-item">
                        <a
                            class="page-link"
                            href="{{ $faqs->url(1) }}"
                        >
                            1
                        </a>
                    </li>

                    @if ($startPage > 2)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif

                @endif

                @foreach ($faqs->getUrlRange($startPage, $endPage) as $page => $url)

                    <li class="page-item {{ $page == $currentPage ? 'active' : '' }}">

                        <a
                            class="page-link"
                            href="{{ $url }}"
                            @if ($page == $currentPage)
                                aria-current="page"
                            @endif
                        >
                            {{ $page }}
                        </a>

                    </li>

                @endforeach

                @if ($endPage < $lastPage)

                    @if ($endPage < $lastPage - 1)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif

                    <li class="page-item">
                        <a
                            class="page-link"
                            href="{{ $faqs->url($lastPage) }}"
                        >
                            {{ $lastPage }}
                        </a>
                    </li>

                @endif

                <!-- Next -->
                @if ($faqs->hasMorePages())

                    <li class="page-item">
                        <a
                            class="page-link"
                            href="{{ $faqs->nextPageUrl() }}"
                            aria-label="Next page"
                        >
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>

                @else

                    <li class="page-item disabled">
                        <span
                            class="page-link"
                            aria-label="Next page"
                            aria-disabled="true"
                        >
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </li>

                @endif

            </ul>

        </nav>

    @endif

</div>

@endsection
