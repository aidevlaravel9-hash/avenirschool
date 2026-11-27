@extends('layouts.admin')
@section('title', isset($item) ? 'Edit program' : 'Add program')

@section('content')
<div class="card" style="max-width:900px">
    <div class="card-body p-4">
        <h5 class="mb-4">{{ isset($item) ? 'Edit program' : 'Add program' }}</h5>
        <form method="POST" enctype="multipart/form-data"
              action="{{ isset($item) ? route('admin.signature-programs.update', $item) : route('admin.signature-programs.store') }}">
            @csrf
            @isset($item) @method('PUT') @endisset

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input id="title" name="title" class="form-control" required maxlength="200" value="{{ old('title', $item->title ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="subtitle" class="form-label">Subtitle <span class="text-secondary">(optional)</span></label>
                <input id="subtitle" name="subtitle" class="form-control" maxlength="255" placeholder="e.g. Space and Astronomy Programme | Grades 1 to 10"
                       value="{{ old('subtitle', $item->subtitle ?? '') }}">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="8" class="form-control rich-editor">{{ old('description', $item->description ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image{{ isset($item) ? '' : ' *' }}</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-control" {{ isset($item) ? '' : 'required' }}>
                <div class="form-text">JPG, PNG or WebP, up to 4 MB.</div>
                @if (isset($item) && $item->image)<img src="{{ $item->image_url }}" class="img-preview mt-2" alt="Current image">@endif
            </div>
            <div class="mb-3" style="max-width:200px">
                <label for="sort_order" class="form-label">Display order</label>
                <input type="number" min="0" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                <div class="form-text">Smaller numbers show first.</div>
            </div>

            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" role="switch" name="show_home" id="show_home" value="1"
                       {{ (old() ? old('show_home') : ($item->show_home ?? false)) ? 'checked' : '' }}>
                <label class="form-check-label" for="show_home">Show on home page</label>
            </div>
            @include('admin.partials.status-switch', ['status' => $item->status ?? true])

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">{{ isset($item) ? 'Save changes' : 'Add program' }}</button>
                <a href="{{ route('admin.signature-programs.index') }}" class="btn btn-light border">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@include('admin.partials.ckeditor')
@endpush
