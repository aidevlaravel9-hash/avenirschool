@extends('layouts.admin')
@section('title', isset($item) ? 'Edit alumni' : 'Add alumni')

@section('content')
<div class="card" style="max-width:900px">
    <div class="card-body p-4">
        <h5 class="mb-4">{{ isset($item) ? 'Edit alumni' : 'Add alumni' }}</h5>
        <form method="POST" enctype="multipart/form-data"
              action="{{ isset($item) ? route('admin.alumni.update', $item) : route('admin.alumni.store') }}">
            @csrf
            @isset($item) @method('PUT') @endisset

            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" name="name" class="form-control" required maxlength="150" value="{{ old('name', $item->name ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label for="year_of_passing" class="form-label">Year of passing</label>
                    <input id="year_of_passing" name="year_of_passing" class="form-control" required inputmode="numeric" maxlength="4" placeholder="2022"
                           value="{{ old('year_of_passing', $item->year_of_passing ?? '') }}">
                </div>
            </div>
            <div class="mb-3">
                <label for="photo" class="form-label">Photo <span class="text-secondary">(optional)</span></label>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="form-control">
                <div class="form-text">JPG, PNG or WebP, up to 4 MB. Portrait photos look best.</div>
                @if (isset($item) && $item->photo)<img src="{{ $item->photo_url }}" class="img-preview mt-2" alt="Current photo">@endif
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="8" class="form-control rich-editor">{{ old('description', $item->description ?? '') }}</textarea>
            </div>
            <div class="mb-3" style="max-width:200px">
                <label for="sort_order" class="form-label">Display order</label>
                <input type="number" min="0" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                <div class="form-text">Smaller numbers show first.</div>
            </div>
            @include('admin.partials.status-switch', ['status' => $item->status ?? true])

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">{{ isset($item) ? 'Save changes' : 'Add alumni' }}</button>
                <a href="{{ route('admin.alumni.index') }}" class="btn btn-light border">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@include('admin.partials.ckeditor')
@endpush
