@extends('layouts.admin')
@section('title', 'Our Signature Programs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Our Signature Programs</h4>
    <a href="{{ route('admin.signature-programs.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add program</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>#</th><th>Image</th><th>Title</th><th>Home page</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    <td>@if ($item->image_url)<img src="{{ $item->image_url }}" class="thumb" alt="">@else<span class="text-secondary">—</span>@endif</td>
                    <td style="min-width:220px">
                        <div class="fw-medium">{{ $item->title }}</div>
                        @if ($item->subtitle)<div class="small text-secondary">{{ \Illuminate\Support\Str::limit($item->subtitle, 80) }}</div>@endif
                    </td>
                    <td>@if ($item->show_home)<span class="badge text-bg-success">Yes</span>@else<span class="badge text-bg-light border">No</span>@endif</td>
                    <td>{{ $item->sort_order }}</td>
                    <td>@include('admin.partials.status-badge', ['status' => $item->status])</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.signature-programs.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        @include('admin.partials.delete-form', ['action' => route('admin.signature-programs.destroy', $item)])
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-5">No programs yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@include('admin.partials.pagination', ['items' => $items])
@endsection
