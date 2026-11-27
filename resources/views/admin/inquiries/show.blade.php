@extends('layouts.admin')
@section('title', $title)

@section('content')
<div class="mb-3"><a href="{{ route('admin.inquiries.index', $type) }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Back to {{ strtolower($title) }}</a></div>

<div class="card" style="max-width:820px">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
            <h5 class="mb-0">{{ \Illuminate\Support\Str::singular($title) }} #{{ $item->id }}</h5>
            <span class="text-secondary small">{{ $item->created_at?->format('d M Y, h:i A') }}</span>
        </div>
        <table class="table table-bordered mb-3">
            <tbody>
            @foreach ($fields as $col => $label)
                <tr>
                    <th style="width:35%" class="bg-light">{{ $label }}</th>
                    <td>
                        @if ($col === 'cv')
                            @if ($item->cv)
                                <a href="{{ route('admin.career.cv', $item->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download me-1"></i> Download CV</a>
                                <span class="small text-secondary ms-1">{{ $item->cv_original_name }}</span>
                            @else
                                —
                            @endif
                        @elseif ($col === 'email')
                            <a href="mailto:{{ $item->$col }}">{{ $item->$col }}</a>
                        @elseif (
    str_contains($col, 'phone') ||
    str_contains($col, 'mobile') ||
    str_contains($col, 'secondary_contact')
)
                            <a href="tel:{{ $item->$col }}">{{ $item->$col }}</a>
                        @else
                            {!! nl2br(e($item->$col ?? '—')) !!}
                        @endif
                    </td>
                </tr>
            @endforeach
            @if (isset($item->mail_sent))
                <tr><th class="bg-light">E-mail sent to school</th><td>{!! $item->mail_sent ? '<span class="badge text-bg-success">Yes</span>' : '<span class="badge text-bg-secondary">No</span>' !!}</td></tr>
            @endif
            </tbody>
        </table>
        @include('admin.partials.delete-form', ['action' => route('admin.inquiries.destroy', [$type, $item->id])])
    </div>
</div>
@endsection
