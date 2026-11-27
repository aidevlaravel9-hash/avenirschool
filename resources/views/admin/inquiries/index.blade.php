@extends('layouts.admin')
@section('title', $title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">{{ $title }} <span class="badge text-bg-light border fw-normal">{{ $items->total() }}</span></h4>
    <form method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search..." style="min-width:220px">
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        @if ($search !== '')<a href="{{ route('admin.inquiries.index', $type) }}" class="btn btn-light border">Clear</a>@endif
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>#</th>
                @foreach ($columns as $label)<th>{{ $label }}</th>@endforeach
                <th>Received</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    @foreach ($columns as $col => $label)
                        <td>{{ $item->$col }}</td>
                    @endforeach
                    <td class="text-nowrap small">{{ $item->created_at?->format('d M Y, h:i A') }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.inquiries.show', [$type, $item->id]) }}" class="btn btn-sm btn-outline-primary" title="View"><i class="bi bi-eye"></i></a>
                        @if (! empty($item->cv))
                            <a href="{{ route('admin.career.cv', $item->id) }}" class="btn btn-sm btn-outline-secondary" title="Download CV"><i class="bi bi-download"></i></a>
                        @endif
                        @include('admin.partials.delete-form', ['action' => route('admin.inquiries.destroy', [$type, $item->id])])
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + 3 }}" class="text-center text-secondary py-5">No entries yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@include('admin.partials.pagination', ['items' => $items])
@endsection
