@extends('layouts.admin')
@section('title', isset($item) ? 'Edit blog' : 'Add blog')

@section('content')
<form method="POST" enctype="multipart/form-data"
      action="{{ isset($item) ? route('admin.blogs.update', $item) : route('admin.blogs.store') }}">
    @csrf
    @isset($item) @method('PUT') @endisset

    <div class="card mb-3" style="max-width:980px">
        <div class="card-body p-4">
            <h5 class="mb-4">{{ isset($item) ? 'Edit blog' : 'Add blog' }}</h5>

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input id="title" name="title" class="form-control" required maxlength="255" value="{{ old('title', $item->title ?? '') }}">
                @isset($item)
                    <div class="form-text">Page address: <code>/blog/{{ $item->slug }}</code> (updated automatically when the title changes)</div>
                @else
                    <div class="form-text">The page address (slug) is created automatically from the title.</div>
                @endisset
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image <span class="text-secondary">(optional)</span></label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-control">
                <div class="form-text">JPG, PNG or WebP, up to 4 MB.</div>
                @if (isset($item) && $item->image)<img src="{{ $item->image_url }}" class="img-preview mt-2" alt="Current image">@endif
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="12" class="form-control rich-editor">{{ old('description', $item->description ?? '') }}</textarea>
            </div>
            @include('admin.partials.status-switch', ['status' => $item->status ?? true])
        </div>
    </div>

    <div class="card mb-3" style="max-width:980px">
        <div class="card-body p-4">
            <h6 class="mb-3"><i class="bi bi-search me-1"></i> SEO</h6>
            <div class="mb-3">
                <label for="meta_title" class="form-label">Meta title</label>
                <input id="meta_title" name="meta_title" class="form-control" maxlength="255" value="{{ old('meta_title', $item->meta_title ?? '') }}">
                <div class="form-text">Empty = blog title is used.</div>
            </div>
            <div class="mb-3">
                <label for="meta_keyword" class="form-label">Meta keyword</label>
                <input id="meta_keyword" name="meta_keyword" class="form-control" maxlength="500" placeholder="keyword one, keyword two" value="{{ old('meta_keyword', $item->meta_keyword ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="meta_description" class="form-label">Meta description</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="1000" class="form-control">{{ old('meta_description', $item->meta_description ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="card mb-3" style="max-width:980px">
        <div class="card-body p-4">
            <h6 class="mb-1"><i class="bi bi-code-slash me-1"></i> Custom code <span class="text-secondary fw-normal">(optional)</span></h6>
            <p class="small text-secondary">Added only on this blog's page - e.g. schema (JSON-LD), tracking or pixel code. Paste full tags like <code>&lt;script&gt;...&lt;/script&gt;</code>.</p>
            <div class="mb-3">
                <label for="head_code" class="form-label">Head <span class="text-secondary">(inside &lt;head&gt;)</span></label>
                <textarea id="head_code" name="head_code" rows="5" class="form-control font-monospace small" spellcheck="false">{{ old('head_code', $item->head_code ?? '') }}</textarea>
            </div>
            <div class="mb-0">
                <label for="body_code" class="form-label">Body <span class="text-secondary">(inside &lt;body&gt;)</span></label>
                <textarea id="body_code" name="body_code" rows="5" class="form-control font-monospace small" spellcheck="false">{{ old('body_code', $item->body_code ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">{{ isset($item) ? 'Save changes' : 'Publish blog' }}</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-light border">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
@include('admin.partials.ckeditor')
@endpush
