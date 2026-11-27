@extends('layouts.admin')
@section('title', 'Campus')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Campus</h4>
    <a href="{{ route('admin.campuses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add campus photo</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>#</th><th>Image</th><th>Title</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    <td><img src="{{ $item->image_url }}" class="thumb" alt=""></td>
                    <td class="fw-medium">{{ $item->title }}</td>
                    <td>{{ $item->sort_order }}</td>
                    <td>@include('admin.partials.status-badge', ['status' => $item->status])</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.campuses.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        @include('admin.partials.delete-form', ['action' => route('admin.campuses.destroy', $item)])
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-5">No campus photos yet. They are shown on the website Campus page.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@include('admin.partials.pagination', ['items' => $items])
@endsection
