@extends('layouts.admin')
@section('title', 'Blogs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Blogs</h4>
    <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add blog</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>#</th><th>Image</th><th>Title</th><th>Date</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    <td>@if ($item->image_url)<img src="{{ $item->image_url }}" class="thumb" alt="">@else<span class="text-secondary">—</span>@endif</td>
                    <td style="min-width:240px">
                        <div class="fw-medium">{{ $item->title }}</div>
                        <div class="small text-secondary">/blog/{{ $item->slug }}</div>
                    </td>
                    <td class="text-nowrap">{{ $item->created_at?->format('d M Y') }}</td>
                    <td>@include('admin.partials.status-badge', ['status' => $item->status])</td>
                    <td class="text-end text-nowrap">
                        @if ($item->status)
                            <a href="{{ route('blog.show', $item->slug) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="View on website"><i class="bi bi-box-arrow-up-right"></i></a>
                        @endif
                        <a href="{{ route('admin.blogs.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        @include('admin.partials.delete-form', ['action' => route('admin.blogs.destroy', $item)])
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-5">No blogs yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@include('admin.partials.pagination', ['items' => $items])
@endsection
