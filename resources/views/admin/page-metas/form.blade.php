@extends('layouts.admin')
@section('title', 'Edit page')
@section('content')
<form method="POST" action="{{ route('admin.page-metas.update', $item) }}">
    @csrf
    @method('PUT')

    <div class="card mb-3" style="max-width:980px">
        <div class="card-body p-4">
            <h5 class="mb-1">Page: {{ $item->page_name }}</h5>
            @if (Route::has($item->page_key))
                <p class="small text-secondary mb-4">Page: <a href="{{ route($item->page_key) }}" target="_blank" rel="noopener">{{ route($item->page_key) }}</a></p>
            @endif

            <div class="mb-3">
                <label class="form-label">Page name</label>
                <input class="form-control" value="{{ $item->page_name }}" disabled>
            </div>
            @if ($item->hasContent())
            <div class="mb-4">
                <label for="description" class="form-label">Description <span class="text-secondary">(page content shown on the website)</span></label>
                <textarea id="description" name="description" rows="14" class="form-control rich-editor">{{ old('description', $item->description) }}</textarea>
            </div>
            @endif
            <!--<div class="mb-3">-->
            <!--    <label for="meta_title" class="form-label">Meta title</label>-->
            <!--    <input id="meta_title" name="meta_title" class="form-control" maxlength="255" placeholder="Avenir International School"-->
            <!--           value="{{ old('meta_title', $item->meta_title) }}">-->
            <!--</div>-->
            <!--<div class="mb-3">-->
            <!--    <label for="meta_keyword" class="form-label">Meta keyword</label>-->
            <!--    <input id="meta_keyword" name="meta_keyword" class="form-control" maxlength="500" placeholder="keyword one, keyword two"-->
            <!--           value="{{ old('meta_keyword', $item->meta_keyword) }}">-->
            <!--</div>-->
            <!--<div class="mb-0">-->
            <!--    <label for="meta_description" class="form-label">Meta description</label>-->
            <!--    <textarea id="meta_description" name="meta_description" rows="3" maxlength="1000" class="form-control">{{ old('meta_description', $item->meta_description) }}</textarea>-->
            <!--</div>-->
            
        </div>
    </div>

    <!--<div class="card mb-3" style="max-width:980px">-->
    <!--    <div class="card-body p-4">-->
    <!--        <h6 class="mb-1"><i class="bi bi-code-slash me-1"></i> Custom code <span class="text-secondary fw-normal">(optional)</span></h6>-->
    <!--        <p class="small text-secondary">Added only on this page - e.g. schema (JSON-LD), tracking or pixel code. Paste full tags like <code>&lt;script&gt;...&lt;/script&gt;</code>.</p>-->
    <!--        <div class="mb-3">-->
    <!--            <label for="head_code" class="form-label">Head <span class="text-secondary">(inside &lt;head&gt;)</span></label>-->
    <!--            <textarea id="head_code" name="head_code" rows="5" class="form-control font-monospace small" spellcheck="false">{{ old('head_code', $item->head_code) }}</textarea>-->
    <!--        </div>-->
    <!--        <div class="mb-0">-->
    <!--            <label for="body_code" class="form-label">Body <span class="text-secondary">(inside &lt;body&gt;)</span></label>-->
    <!--            <textarea id="body_code" name="body_code" rows="5" class="form-control font-monospace small" spellcheck="false">{{ old('body_code', $item->body_code) }}</textarea>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <div class="d-flex gap-2">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('admin.page-metas.index') }}" class="btn btn-light border">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
@include('admin.partials.ckeditor')
@endpush
