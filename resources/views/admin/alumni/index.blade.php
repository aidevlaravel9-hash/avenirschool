@extends('layouts.admin')
@section('title', 'Alumni')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Alumni</h4>
    <a href="{{ route('admin.alumni.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add alumni</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>#</th><th>Photo</th><th>Name</th><th>Year of passing</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    <td>@if ($item->photo_url)<img src="{{ $item->photo_url }}" class="thumb" alt="">@else<span class="text-secondary">—</span>@endif</td>
                    <td class="fw-medium">{{ $item->name }}</td>
                    <td>{{ $item->year_of_passing }}</td>
                    <td>{{ $item->sort_order }}</td>
                    <td>@include('admin.partials.status-badge', ['status' => $item->status])</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.alumni.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        @include('admin.partials.delete-form', ['action' => route('admin.alumni.destroy', $item)])
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-5">No alumni yet. Until you add some, the website shows the original alumni stories.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@include('admin.partials.pagination', ['items' => $items])
@endsection
