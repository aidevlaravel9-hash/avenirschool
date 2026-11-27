@extends('layouts.admin')
@section('title', isset($item) ? 'Edit campus photo' : 'Add campus photo')

@section('content')
<div class="card" style="max-width:760px">
    <div class="card-body p-4">
        <h5 class="mb-4">{{ isset($item) ? 'Edit campus photo' : 'Add campus photo' }}</h5>
        <form method="POST" enctype="multipart/form-data"
              action="{{ isset($item) ? route('admin.campuses.update', $item) : route('admin.campuses.store') }}">
            @csrf
            @isset($item) @method('PUT') @endisset

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input id="title" name="title" class="form-control" required maxlength="200" placeholder="e.g. Library" value="{{ old('title', $item->title ?? '') }}">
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
            @include('admin.partials.status-switch', ['status' => $item->status ?? true])

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary">{{ isset($item) ? 'Save changes' : 'Add photo' }}</button>
                <a href="{{ route('admin.campuses.index') }}" class="btn btn-light border">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
